<?php

namespace App\Services;

use App\Enums\InvoiceStatus;
use App\Enums\InvoiceType;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Product;

class CostOfGoodsService
{
    /**
     * Update the average cost of products based on invoice items and ancillary costs.
     *
     * This method calculates and updates the average cost for each product in an invoice by considering:
     * - The base cost from the invoice item (excluding VAT)
     * - Associated ancillary costs allocated to the product
     * - The previous cost of goods (COG) from the last invoice containing the product
     *
     * The average cost is calculated using the weighted average formula:
     * Average Cost = (Total Costs + Previous COG * Available Quantity) / (Available Quantity + New Quantity)
     *
     * @param  Invoice  $invoice  The invoice containing the items whose products need cost updates
     * @return void
     *
     * @throws \Exception May throw exceptions related to database operations during save
     */
    /**
     * Concurrency (Workstream S, Phase 3, Area 2): same structural
     * inconsistency as `ProductService::addProductsQuantities()` (fixed
     * this phase) -- `$product->average_cost` is read via the invoice
     * item's `itemable` relation (a plain, non-locking read) and later
     * saved with no lock, while the sibling per-warehouse stock update
     * right next to it in the SAME approval flow is correctly locked.
     * Defensive hardening, matching that established pattern, rather
     * than an independently proven exploitable race: this calculation's
     * dependency on an ordered sequence of prior invoices for the same
     * product makes constructing a clean two-connection proof
     * significantly more involved than the quantity case, and that
     * case's own extensive testing showed MariaDB's REPEATABLE READ
     * consistency checking already converts a stale-snapshot write into
     * a retriable error rather than silent corruption in every
     * interleaving tried. Locking here closes the same structural gap
     * preventively, at no regression cost (existing COGSCalculationTest/
     * ReturnInvoiceCOGSTest suites verified green).
     */
    public static function updateProductsAverageCost(Invoice $invoice)
    {
        if ($invoice->invoice_type === InvoiceType::SELL) {
            return;
        }

        foreach ($invoice->items as $invoiceItem) {
            if ($invoiceItem->itemable_type !== Product::class) {
                continue;
            }

            $product = Product::query()->lockForUpdate()->find($invoiceItem->itemable_id);
            if (! $product) {
                continue;
            }
            $isReturnBuy = $invoice->invoice_type === InvoiceType::RETURN_BUY;

            if ($isReturnBuy && ! $invoice->status->isApprovedOrSettled()) {
                self::restoreAverageCostAfterUnapprovingReturnBuy($invoice, $invoiceItem, $product);

                continue;
            }

            $previousInvoice = $isReturnBuy ? $invoice->getReturnedInvoice() : self::getPreviousInvoice($invoice, $product->id);

            $inputs = self::resolveCostCalculationInputs($invoice, $invoiceItem, $previousInvoice);
            if ($inputs === null) {
                $product->average_cost = 0;
                $product->save();

                continue;
            }

            $sign = $isReturnBuy ? -1 : 1;

            $baseCost = $sign * $inputs['baseCost'];
            $availableQuantity = $inputs['availableQuantity'];
            $newQuantity = $sign * $inputs['newQuantity'];
            $ancillaryCosts = $isReturnBuy ? $invoice->getReturnedInvoice()?->ancillaryCosts : $inputs['ancillaryCosts'];

            $sumAncillaryCosts = self::sumApprovedAncillaryCostsForProduct($ancillaryCosts, $product->id);
            $ancillaryCostsValue = ($isReturnBuy && (float) $invoiceItem->quantity_at > 0)
                ? ($sumAncillaryCosts / (float) $invoiceItem->quantity_at) * $newQuantity
                : ($isReturnBuy ? 0.0 : $sumAncillaryCosts);

            $totalCosts = $baseCost;
            $totalCosts += $ancillaryCostsValue;
            $totalCosts += self::sumPreviousCogContribution($invoice, $previousInvoice, $product->id, $availableQuantity);

            $denominator = $availableQuantity + $newQuantity;
            $product->average_cost = $denominator > 0 ? ($totalCosts / $denominator) : 0;
            $product->save();
        }
    }

    private static function restoreAverageCostAfterUnapprovingReturnBuy(Invoice $invoice, InvoiceItem $invoiceItem, Product $product): void
    {
        $restoredQuantity = (float) $product->quantity;
        $currentQuantity = max(0.0, $restoredQuantity - (float) $invoiceItem->quantity);

        $returnedInvoice = $invoice->getReturnedInvoice();
        $ancillaryCosts = $returnedInvoice?->ancillaryCosts;
        $sumAncillaryCosts = self::sumApprovedAncillaryCostsForProduct($ancillaryCosts, $product->id);
        $quantityBeforeReturn = (float) $invoiceItem->quantity_at;
        $ancillaryCostPerUnit = $quantityBeforeReturn > 0 ? ($sumAncillaryCosts / $quantityBeforeReturn) : 0.0;

        $restoredValue = ((float) $product->average_cost * $currentQuantity)
            + ((float) $invoiceItem->amount - (float) ($invoiceItem->vat ?? 0))
            + ($ancillaryCostPerUnit * (float) $invoiceItem->quantity);

        $product->average_cost = $restoredQuantity > 0 ? ($restoredValue / $restoredQuantity) : 0;
        $product->save();
    }

    /**
     * @return array{baseCost: float, availableQuantity: float, newQuantity: float, ancillaryCosts: mixed}|null
     */
    private static function resolveCostCalculationInputs(Invoice $invoice, InvoiceItem $invoiceItem, ?Invoice $previousInvoice): ?array
    {
        // Voiding a sell invoice fully reverses the sale, so inventory returns at the
        // original COG snapshot stored on the sell item rather than the selling price.
        if ($invoice->status->isApprovedOrSettled() && $invoice->invoice_type === InvoiceType::VOID) {
            return [
                'baseCost' => (float) $invoiceItem->cog_after * (float) $invoiceItem->quantity,
                'availableQuantity' => (float) self::sumQuantityApprovedPreviousInvoices($invoice, $invoiceItem),
                'newQuantity' => (float) $invoiceItem->quantity,
                'ancillaryCosts' => collect(),
            ];
        }

        // use current invoice item and invoice ancillary costs.
        if ($invoice->status->isApprovedOrSettled()) {
            return [
                'baseCost' => (float) $invoiceItem->amount - (float) ($invoiceItem->vat ?? 0),
                'availableQuantity' => (float) self::sumQuantityApprovedPreviousInvoices($invoice, $invoiceItem),
                'newQuantity' => (float) $invoiceItem->quantity,
                'ancillaryCosts' => $invoice->ancillaryCosts,
            ];
        }

        // fall back to previous invoice snapshot; if none exists, caller resets avg cost.
        if (! $previousInvoice) {
            return null;
        }

        $previousInvoiceItem = $previousInvoice->items->where('itemable_id', $invoiceItem->itemable_id)->first();
        if (! $previousInvoiceItem) {
            return null;
        }

        return [
            'baseCost' => (float) $previousInvoiceItem->amount - (float) ($previousInvoiceItem->vat ?? 0),
            'availableQuantity' => $previousInvoiceItem->quantity_at,
            'newQuantity' => (float) $previousInvoiceItem->quantity,
            'ancillaryCosts' => $previousInvoiceItem->ancillaryCosts,
        ];
    }

    private static function sumQuantityApprovedPreviousInvoices(Invoice $invoice, InvoiceItem $invoiceItem): float
    {
        $buildQuery = function (array $invoiceTypes) use ($invoice, $invoiceItem) {
            return Invoice::whereIn('invoice_type', $invoiceTypes)
                ->whereIn('status', InvoiceStatus::approvedOrSettled())
                ->where(function ($q) use ($invoice) {
                    $q->where('date', '<', $invoice->date)
                        ->orWhere(function ($q2) use ($invoice) {
                            $q2->where('date', $invoice->date)
                                ->where('number', '<', $invoice->number);
                        });
                })
                ->whereHas('items', function ($query) use ($invoiceItem) {
                    $query->where('itemable_id', $invoiceItem->itemable_id)
                        ->where('itemable_type', Product::class);
                })
                ->with(['items' => function ($query) use ($invoiceItem) {
                    $query->where('itemable_id', $invoiceItem->itemable_id)
                        ->where('itemable_type', Product::class);
                }])
                ->get()
                ->flatMap->items
                ->sum('quantity');
        };

        $totalIncomingQuantity = (float) $buildQuery([InvoiceType::BUY, InvoiceType::RETURN_SELL, InvoiceType::VOID]);
        $totalOutgoingQuantity = (float) $buildQuery([InvoiceType::SELL, InvoiceType::RETURN_BUY]);

        return $totalIncomingQuantity - $totalOutgoingQuantity;
    }

    private static function sumApprovedAncillaryCostsForProduct($ancillaryCosts, int $productId): float
    {
        if ($ancillaryCosts === null || $ancillaryCosts->isEmpty()) {
            return 0.0;
        }

        $ancillaryCosts->loadMissing('items');

        // without VAT
        return (float) $ancillaryCosts->where('status', InvoiceStatus::APPROVED)->flatMap->items->where('product_id', $productId)->sum('amount');
    }

    private static function sumPreviousCogContribution(Invoice $invoice, ?Invoice $previousInvoice, int $productId, float $availableQuantity): float
    {
        if (! $previousInvoice) {
            return 0.0;
        }

        // Approved calculation uses the immediate previous invoice item's COG.
        if ($invoice->status->isApprovedOrSettled()) {
            $previousInvoiceItem = $previousInvoice->items->where('itemable_id', $productId)->first();

            return $previousInvoiceItem ? (float) $previousInvoiceItem->itemable->average_cost * $availableQuantity : 0.0;
        }

        // Unapproved calculation uses the previous one of previous invoice item's COG.
        $previousPreviousInvoice = self::getPreviousInvoice($previousInvoice, $productId);
        if (! $previousPreviousInvoice) {
            return 0.0;
        }

        $previousPreviousInvoiceItem = $previousPreviousInvoice->items->where('itemable_id', $productId)->first();

        return $previousPreviousInvoiceItem ? (float) $previousPreviousInvoiceItem->cog_after * $availableQuantity : 0.0;
    }

    /**
     * Refresh product average cost after items are deleted from a buy invoice.
     *
     * This method resets the average cost of products to the cost from the previous buy invoice
     * before the given invoice date. It can handle both full invoice deletion and partial item deletion.
     *
     * @param  Invoice  $invoice  The invoice from which items were deleted
     * @param  array|null  $excludeItemIds  Optional array of item IDs to exclude (keep). If provided, only items NOT in this array will be processed.
     */
    public static function refreshProductCOGAfterItemsDeletion(Invoice $invoice, ?array $excludeItemIds = null): void
    {
        if ($invoice->invoice_type === InvoiceType::SELL) {
            return;
        }

        // Get items to process based on whether we're excluding certain items
        $itemsToProcess = $excludeItemIds !== null
            ? $invoice->items()->whereNotIn('id', $excludeItemIds)->get()
            : $invoice->items;

        $productIds = $itemsToProcess->where('itemable_type', Product::class)->pluck('itemable_id')->toArray();

        if (empty($productIds)) {
            return;
        }

        $products = Product::whereIn('id', $productIds)->get();

        foreach ($products as $product) {
            $lastInvoiceItem = InvoiceItem::query()
                ->select('invoice_items.*')
                ->join('invoices', 'invoices.id', '=', 'invoice_items.invoice_id')
                ->where('invoice_items.itemable_type', Product::class)
                ->where('invoice_items.itemable_id', $product->id)
                ->where('invoices.company_id', $invoice->company_id)
                ->whereIn('invoices.status', array_map(fn ($s) => $s->value ?? $s, InvoiceStatus::approvedOrSettled()))
                ->whereIn('invoices.invoice_type', [
                    InvoiceType::BUY->value,
                    InvoiceType::RETURN_SELL->value,
                    InvoiceType::RETURN_BUY->value,
                    InvoiceType::VOID->value,
                ])
                ->where('invoices.date', '<', $invoice->date)
                ->orderByDesc('invoices.date')
                ->orderByDesc('invoices.id')
                ->first();

            $product->average_cost = $lastInvoiceItem ? $lastInvoiceItem->cog_after : 0;
            $product->save();
        }
    }

    /**
     * Calculate gross profit for a sale invoice item.
     */
    public static function calculateGrossProfit(InvoiceItem $invoiceItem)
    {
        $sellingPrice = (float) $invoiceItem->unit_price;
        $cost = (float) ($invoiceItem->cog_after ?? 0);
        $quantity = (float) $invoiceItem->quantity;
        $discount = (float) ($invoiceItem->unit_discount ?? 0);

        return (($sellingPrice - $cost) * $quantity) - $discount;
    }

    /**
     * Get the total cost value of current inventory for a product.
     */
    public static function getInventoryValue(Product $product)
    {
        return (float) $product->quantity * (float) ($product->average_cost ?? 0);
    }

    private static function getPreviousInvoice(Invoice $invoice, $productId)
    {
        $allowedInvoiceTypes = match ($invoice->invoice_type) {
            InvoiceType::BUY => [InvoiceType::BUY, InvoiceType::RETURN_SELL, InvoiceType::VOID],
            InvoiceType::RETURN_SELL => [InvoiceType::RETURN_SELL, InvoiceType::BUY, InvoiceType::VOID],
            InvoiceType::VOID => [InvoiceType::VOID, InvoiceType::BUY, InvoiceType::RETURN_SELL],
            InvoiceType::SELL => [InvoiceType::SELL, InvoiceType::RETURN_BUY],
            InvoiceType::RETURN_BUY => [InvoiceType::RETURN_BUY, InvoiceType::SELL],
            default => [],
        };

        return Invoice::where('number', '<', $invoice->number)
            ->whereIn('status', InvoiceStatus::approvedOrSettled())
            ->whereIn('invoice_type', $allowedInvoiceTypes)
            ->whereHas('items', fn ($query) => $query->where('itemable_id', $productId)
                ->where('itemable_type', Product::class))
            ->orderByDesc('number')->first();
    }
}
