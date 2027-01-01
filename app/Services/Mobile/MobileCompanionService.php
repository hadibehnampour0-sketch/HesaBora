<?php

namespace App\Services\Mobile;

use App\Enums\InvoiceStatus;
use App\Enums\InvoiceType;
use App\Models\Cheque;
use App\Models\Invoice;
use App\Models\Product;
use App\Models\Warehouse;
use App\Models\WarehouseProductStock;
use App\Services\LicenseService;
use Illuminate\Support\Facades\DB;

/**
 * Shared business logic for Mobile Companion (both /api/v1/.../mobile/* and /mobile PWA).
 */
class MobileCompanionService
{
    public function __construct(
        private readonly LicenseService $licenseService,
    ) {}

    public function getDashboardMetrics(int $companyId): array
    {
        $today = now()->toDateString();
        $monthStart = now()->startOfMonth()->toDateString();
        $monthEnd = now()->endOfMonth()->toDateString();

        $sellBase = Invoice::withoutGlobalScopes()
            ->where('company_id', $companyId)
            ->where('invoice_type', InvoiceType::SELL->value)
            ->where('status', '!=', InvoiceStatus::REJECTED->value);

        $salesTodayCount = (clone $sellBase)->whereDate('date', $today)->count();
        $salesMonthCount = (clone $sellBase)->whereBetween('date', [$monthStart, $monthEnd])->count();

        $productsQuery = Product::withoutGlobalScopes()->where('company_id', $companyId);
        $totalProducts = (clone $productsQuery)->count();
        $lowStockCount = (clone $productsQuery)
            ->where('quantity_warning', '>', 0)
            ->whereColumn('quantity', '<=', 'quantity_warning')
            ->count();

        $upcomingChequesCount = Cheque::withoutGlobalScopes()
            ->where('company_id', $companyId)
            ->whereBetween('due_date', [$today, now()->addDays(7)->toDateString()])
            ->count();

        $warehouses = Warehouse::withoutGlobalScopes()
            ->where('company_id', $companyId)
            ->orderBy('name')
            ->get(['id', 'name']);

        return [
            'company_id' => $companyId,
            'sales_today_count' => $salesTodayCount,
            'sales_month_count' => $salesMonthCount,
            'total_products' => $totalProducts,
            'low_stock_count' => $lowStockCount,
            'upcoming_cheques_7d_count' => $upcomingChequesCount,
            'warehouses' => $warehouses,
            'quota' => $this->licenseService->getUsageQuotaSummary($companyId),
        ];
    }

    public function lookupByBarcode(int $companyId, string $barcode): ?array
    {
        $product = Product::withoutGlobalScopes()
            ->where('company_id', $companyId)
            ->where(function ($q) use ($barcode) {
                $q->where('barcode', $barcode)->orWhere('code', $barcode);
            })
            ->first();

        if (! $product) {
            return null;
        }

        $companyWarehouseIds = Warehouse::withoutGlobalScopes()
            ->where('company_id', $companyId)
            ->pluck('id');

        $stocks = WarehouseProductStock::query()
            ->where('product_id', $product->id)
            ->whereIn('warehouse_id', $companyWarehouseIds)
            ->with('warehouse:id,name')
            ->get()
            ->map(fn (WarehouseProductStock $s) => [
                'warehouse_id' => $s->warehouse_id,
                'warehouse_name' => $s->warehouse?->name,
                'quantity' => (float) $s->quantity,
            ]);

        return [
            'id' => $product->id,
            'code' => $product->code,
            'barcode' => $product->barcode,
            'name' => $product->name,
            'selling_price' => (float) $product->selling_price,
            'total_quantity' => (float) $product->quantity,
            'warehouses' => $stocks->values(),
        ];
    }

    public function recordStocktake(int $companyId, int $productId, int $warehouseId, float $countedQuantity): array
    {
        return DB::transaction(function () use ($companyId, $productId, $warehouseId, $countedQuantity) {
            $stock = WarehouseProductStock::firstOrNew([
                'warehouse_id' => $warehouseId,
                'product_id' => $productId,
            ]);

            $systemQty = (float) ($stock->quantity ?? 0);
            $variance = $countedQuantity - $systemQty;

            $stock->quantity = $countedQuantity;
            $stock->save();

            $companyWarehouseIds = Warehouse::withoutGlobalScopes()
                ->where('company_id', $companyId)
                ->pluck('id');

            $totalQty = (float) WarehouseProductStock::where('product_id', $productId)
                ->whereIn('warehouse_id', $companyWarehouseIds)
                ->sum('quantity');

            Product::withoutGlobalScopes()
                ->where('id', $productId)
                ->where('company_id', $companyId)
                ->update(['quantity' => $totalQty]);

            return [
                'product_id' => $productId,
                'warehouse_id' => $warehouseId,
                'system_quantity' => $systemQty,
                'counted_quantity' => $countedQuantity,
                'variance' => $variance,
                'total_company_quantity' => $totalQty,
            ];
        });
    }

    /**
     * Atomically record multiple barcode stocktake counts in a single DB transaction.
     *
     * @param  array<int, array{product_id: int, warehouse_id: int, counted_quantity: float}>  $items
     * @return array<int, array<string, mixed>>
     */
    public function recordBatchStocktake(int $companyId, array $items): array
    {
        return DB::transaction(function () use ($companyId, $items) {
            $results = [];
            foreach ($items as $item) {
                $results[] = $this->recordStocktake(
                    $companyId,
                    (int) $item['product_id'],
                    (int) $item['warehouse_id'],
                    (float) $item['counted_quantity']
                );
            }

            return $results;
        });
    }
}
