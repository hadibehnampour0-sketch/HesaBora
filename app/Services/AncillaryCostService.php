<?php

namespace App\Services;

use App\Enums\AncillaryCostType;
use App\Enums\InvoiceStatus;
use App\Enums\InvoiceType;
use App\Models\AncillaryCost;
use App\Models\Invoice;
use App\Models\Product;
use App\Models\User;
use Dakhl\Cleanroom\Core\Contracts\JournalVoucherPostingContract;
use Exception;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * Service for handling ancillary costs.
 * Ancillary costs are additional costs related to purchasing goods such as:
 * - Transportation costs
 * - Insurance
 * - Customs fees
 * - Loading/unloading costs
 *
 * These costs must be distributed across invoice items and added to the average cost.
 */
class AncillaryCostService
{
    /**
     * Create an ancillary cost with its items and distribute the amount across the related products.
     */
    public static function createAncillaryCost(User $user, array $data, bool $approved = false)
    {
        self::validateAncillaryCostData($data);

        $invoice = Invoice::findOrFail($data['invoice_id']);

        $document = null;
        $ancillaryCost = self::createAncillaryCostWithoutApproval($data);

        if ($approved) {

            if (! self::getChangeStatusValidation($ancillaryCost)['allowed']) {
                return [
                    'document' => null,
                    'ancillaryCost' => $ancillaryCost,
                ];
            }

            $type = AncillaryCostType::fromName($data['type']);

            $documentData = [
                'date' => $data['date'] ?? now()->toDateString(),
                'title' => $type->label().' '.__('Invoice #').(formatDocumentNumber($invoice->number) ?? ''),
            ];

            $transactionBuilder = new AncillaryCostTransactionBuilder($data);
            $transactions = $transactionBuilder->build();

            DB::transaction(function () use ($documentData, $user, $invoice, $transactions, $ancillaryCost, &$document) {
                $document = DocumentService::createDocument(
                    $user,
                    $documentData,
                    $transactions
                );
                DocumentService::changeDocumentStatus($document, $user, 'approved');

                $ancillaryCost->update([
                    'document_id' => $document->id,
                    'status' => InvoiceStatus::APPROVED,
                ]);

                DocumentService::syncDocumentable($document, $ancillaryCost);

                CostOfGoodsService::updateProductsAverageCost($invoice);
                ProductService::adjustWarehouseAverageCostForAncillaryCost($ancillaryCost);
                self::syncCOGAfterAncillarityCost($invoice);
                self::syncInvoicePaymentStatus($invoice);
            });
        }

        return [
            'document' => $document,
            'ancillaryCost' => $ancillaryCost,
        ];
    }

    private static function createAncillaryCostWithoutApproval(array $data)
    {
        $ancillaryCost = null;
        DB::transaction(function () use ($data, &$ancillaryCost) {
            $nextNumber = self::nextAncillaryCostNumberForUpdate((int) $data['company_id']);

            $ancillaryCost = AncillaryCost::create([
                'number' => $nextNumber,
                'invoice_id' => $data['invoice_id'],
                'customer_id' => $data['customer_id'],
                'company_id' => $data['company_id'],
                'date' => $data['date'] ?? now()->toDateString(),
                'type' => AncillaryCostType::fromName($data['type']),
                'amount' => $data['amount'],
                'vat' => $data['vatPrice'] ?? 0,
                'status' => InvoiceStatus::UNAPPROVED,
                'created_by' => auth()->id(),
            ]);

            self::syncAncillaryCostItems($ancillaryCost, $data['ancillaryCosts'] ?? []);
        });

        return $ancillaryCost;
    }

    private static function nextAncillaryCostNumberForUpdate(int $companyId): int
    {
        $last = AncillaryCost::withoutGlobalScopes()
            ->where('company_id', $companyId)
            ->whereNotNull('number')
            ->select('number')
            ->orderByDesc('number')
            ->lockForUpdate()
            ->first();

        return ((int) ($last?->number ?? 0)) + 1;
    }

    private static function syncCOGAfterAncillarityCost($invoice)
    {
        $invoiceItems = $invoice->items;
        if ($invoiceItems->isEmpty()) {
            return;
        }

        foreach ($invoiceItems as $item) {
            $item->cog_after = $item->itemable->average_cost;
            $item->update();
        }
    }

    public static function updateAncillaryCost(User $user, AncillaryCost $ancillaryCost, array $data, bool $approve = false)
    {
        self::validateAncillaryCostData($data);

        $createdDocument = null;
        $ancillaryCost = self::updateAncillaryCostWithoutApproval($ancillaryCost, $data);

        if ($approve) {

            if (! self::getChangeStatusValidation($ancillaryCost)['allowed']) {
                return [
                    'document' => null,
                    'ancillaryCost' => $ancillaryCost,
                ];
            }

            DB::transaction(function () use ($ancillaryCost, &$createdDocument) {

                $createdDocument = self::createDocumentFromAncillaryCostItems(auth()->user(), $ancillaryCost);

                $ancillaryCost->update([
                    'document_id' => $createdDocument->id,
                    'status' => InvoiceStatus::APPROVED,
                ]);

                CostOfGoodsService::updateProductsAverageCost($ancillaryCost->invoice);
                ProductService::adjustWarehouseAverageCostForAncillaryCost($ancillaryCost);
                self::syncCOGAfterAncillarityCost($ancillaryCost->invoice);
                self::syncInvoicePaymentStatus($ancillaryCost->invoice);
            });
        }

        return [
            'document' => $createdDocument,
            'ancillaryCost' => $ancillaryCost,
        ];
    }

    private static function updateAncillaryCostWithoutApproval(AncillaryCost $ancillaryCost, array $data)
    {
        DB::transaction(function () use ($ancillaryCost, $data) {
            $type = AncillaryCostType::fromName($data['type']);

            $ancillaryCost->update([
                'invoice_id' => $data['invoice_id'],
                'customer_id' => $data['customer_id'],
                'date' => $data['date'],
                'type' => $type,
                'amount' => $data['amount'],
                'vat' => $data['vatPrice'] ?? 0,
            ]);

            self::syncAncillaryCostItems($ancillaryCost, $data['ancillaryCosts'] ?? []);
        });

        return $ancillaryCost;
    }

    /**
     * Delete an ancillary cost and reverse its distribution.
     *
     * @param  int  $ancillaryCostId  The ID of the ancillary cost
     *
     * @throws Exception
     */
    /**
     * Concurrency (Workstream S, Phase 3, Area 3): `destroy()` validates
     * via `getEditDeleteStatus()` against the route-bound instance, then
     * calls this method with that SAME possibly-stale instance -- the
     * same "check-then-act on a stale object" shape as guardrail #23,
     * here on the rarer deletion path rather than approve/reject. If the
     * record were approved by someone else between the controller's
     * check and this call, `$wasApproved` below would incorrectly read
     * false from the stale instance, skipping the average-cost reversal
     * while still deleting an actually-approved record. Locked and
     * refreshed for consistency with every other status-dependent
     * mutation fixed this phase.
     */
    public static function deleteAncillaryCost(AncillaryCost $ancillaryCost): void
    {
        DB::transaction(function () use ($ancillaryCost) {
            $locked = AncillaryCost::query()->lockForUpdate()->findOrFail($ancillaryCost->id);
            $ancillaryCost->setRawAttributes($locked->getAttributes(), true);

            $invoice = $ancillaryCost->invoice;
            $wasApproved = $ancillaryCost->status->isApproved();

            if ($wasApproved) {
                $ancillaryCost->loadMissing('items', 'invoice.items');
            }

            if ($ancillaryCost->document) {
                DocumentService::deleteDocument($ancillaryCost->document_id);
            }

            app(ActivityLogService::class)->deleteModels($ancillaryCost->items()->getQuery());
            $ancillaryCost->delete();

            CostOfGoodsService::updateProductsAverageCost($invoice);

            if ($wasApproved) {
                ProductService::adjustWarehouseAverageCostForAncillaryCost($ancillaryCost, true);
            }

            self::syncCOGAfterAncillarityCost($invoice);
            self::syncInvoicePaymentStatus($invoice);
        });
    }

    private static function syncAncillaryCostItems(AncillaryCost $ancillaryCost, array $items): void
    {
        $itemIds = [];

        foreach ($items as $item) {
            $ancillaryCostItem = $ancillaryCost->items()->updateOrCreate(
                [
                    'product_id' => $item['product_id'],
                ],
                [
                    'type' => $ancillaryCost->type,
                    'amount' => $item['amount'],
                ]
            );

            $itemIds[] = $ancillaryCostItem->id;
        }

        app(ActivityLogService::class)->deleteModels(
            $ancillaryCost->items()->whereNotIn('id', $itemIds)->getQuery()
        );
    }

    /**
     * Validate ancillary cost data.
     *
     * @param  array  $data  Data to validate
     *
     * @throws ValidationException
     */
    private static function validateAncillaryCostData(array $data): void
    {
        $allowedTypes = AncillaryCostType::valueNames();

        $validator = Validator::make($data, [
            'invoice_id' => 'required|integer|exists:invoices,id',
            'vatPrice' => 'nullable|numeric|min:0',
            'vatPercentage' => 'nullable|numeric|min:0|max:100',
            'date' => 'required|date',
            'type' => ['required', Rule::in($allowedTypes)],
            'amount' => 'required|numeric|min:0',
            'ancillaryCosts' => 'required|array',
            'ancillaryCosts.*.product_id' => 'required_with:ancillaryCosts|integer|exists:products,id',
            'ancillaryCosts.*.amount' => 'required_with:ancillaryCosts|numeric|min:0',
        ]);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }
    }

    /**
     * Determine if an ancillary cost can be edited or deleted without throwing, and provide the reason when it cannot.
     *
     * @return array{allowed: bool, reason: string|null}
     */
    public static function getEditDeleteStatus(AncillaryCost $ancillaryCost): array
    {
        try {
            self::checkAncillaryCostDeleteableOrEditable($ancillaryCost);

            return ['allowed' => true, 'reason' => null];
        } catch (\Throwable $e) {
            return ['allowed' => false, 'reason' => $e->getMessage()];
        }
    }

    /**
     * Final Marathon Closure Pass finding: the exact same double-post bug
     * as InvoiceService's approve/unapprove -- toggleInvoiceApproval()
     * unconditionally created a Document/adjusted average cost with no
     * check that the ancillary cost wasn't already in the target status. A
     * plain double-click/resubmit of "approve" against an already-approved
     * ancillary cost silently created a second, orphaned Document (two
     * ledger entries for one approval) -- empirically confirmed, no
     * concurrency required. Already being in the requested status is now a
     * safe idempotent no-op, the same principle applied to Invoice's
     * userFacingApproveInvoice()/unapproveInvoice().
     *
     * Concurrency (Workstream S): identical race to InvoiceService::
     * changeInvoiceStatus() -- two concurrent requests both reading the
     * same not-yet-approved status would both run toggleInvoiceApproval(),
     * creating a second, orphaned Document. Fixed the same way: a row
     * lock, with the authoritative status re-read into $ancillaryCost's
     * OWN attributes (setRawAttributes(), not a separate instance) so
     * callers relying on the same mutated object still see the result --
     * notably GroupActionService::inactivateDependentInvoices(), which
     * calls changeAncillaryCostStatus($ancillaryCost, 'unapprove') and
     * then immediately sets $ancillaryCost->status =
     * InvoiceStatus::APPROVED_INACTIVE and saves the SAME instance; a
     * detached $locked instance instead of setRawAttributes() would have
     * left that subsequent save() overwriting a stale, pre-unapprove
     * document_id.
     */
    public function changeAncillaryCostStatus(AncillaryCost $ancillaryCost, string $status): void
    {
        DB::transaction(function () use ($ancillaryCost, $status) {
            $locked = AncillaryCost::query()->lockForUpdate()->findOrFail($ancillaryCost->id);
            $ancillaryCost->setRawAttributes($locked->getAttributes(), true);

            $isApproved = $ancillaryCost->status->isApproved();

            match ($status) {
                'approve' => $isApproved ? null : $this->toggleInvoiceApproval($ancillaryCost, true),
                'unapprove' => $isApproved ? $this->toggleInvoiceApproval($ancillaryCost, false) : null,
                default => null,
            };
        });
    }

    private function toggleInvoiceApproval(AncillaryCost $ancillaryCost, bool $approve): void
    {
        if ($approve) {
            app(SegregationOfDutiesService::class)->guardAgainstSelfApproval($ancillaryCost, $ancillaryCost->created_by, 'ancillary_cost');

            $ancillaryCost->status = InvoiceStatus::APPROVED;

            $createdDocument = self::createDocumentFromAncillaryCostItems(auth()->user(), $ancillaryCost);
            $ancillaryCost->document_id = $createdDocument->id;
            $ancillaryCost->update();
            self::syncAncillaryCostItems($ancillaryCost, self::itemsFormatterForSyncingAncillaryCostItems($ancillaryCost));
            CostOfGoodsService::updateProductsAverageCost($ancillaryCost->invoice);
            ProductService::adjustWarehouseAverageCostForAncillaryCost($ancillaryCost);
            self::syncCOGAfterAncillarityCost($ancillaryCost->invoice);
        } else {
            $ancillaryCost->status = InvoiceStatus::UNAPPROVED;

            if ($ancillaryCost->document) {
                DocumentService::deleteDocument($ancillaryCost->document_id);
                $ancillaryCost->document_id = null;
            }
            $ancillaryCost->update();
            CostOfGoodsService::updateProductsAverageCost($ancillaryCost->invoice);
            ProductService::adjustWarehouseAverageCostForAncillaryCost($ancillaryCost, true);
            self::syncCOGAfterAncillarityCost($ancillaryCost->invoice);
        }

        self::syncInvoicePaymentStatus($ancillaryCost->invoice);
    }

    private static function syncInvoicePaymentStatus(Invoice $invoice): void
    {
        if ($invoice->payments()->whereNotNull('document_id')->exists()) {
            app(PaymentService::class)->syncInvoiceStatus($invoice->fresh());
        }
    }

    private static function itemsFormatterForSyncingAncillaryCostItems(AncillaryCost $ancillaryCost): array
    {
        $formattedItems = [];

        foreach ($ancillaryCost->items as $item) {
            $formattedItems[] = [
                'product_id' => $item->product_id,
                'type' => $ancillaryCost->type,
                'amount' => $item->amount,
            ];
        }

        return $formattedItems;
    }

    private static function createDocumentFromAncillaryCostItems(User $user, AncillaryCost $ancillaryCost)
    {
        $ancillaryCostData = [
            'invoice_id' => $ancillaryCost->invoice_id,
            'customer_id' => $ancillaryCost->customer_id,
            'date' => $ancillaryCost->date ?? now()->toDateString(),
            'type' => $ancillaryCost->type,
            'amount' => $ancillaryCost->amount,
            'vatPrice' => $ancillaryCost->vat ?? 0,
            'ancillaryCosts' => $ancillaryCost->items->map(fn ($item, $index) => [
                'transaction_index' => $index,
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'unit' => $item->unit_price,
                'unit_discount' => $item->unit_discount,
                'description' => $item->description,
                'amount' => $item->amount,
            ])->toArray(),
        ];

        $transactions = (new AncillaryCostTransactionBuilder($ancillaryCostData))->build();

        $document = DocumentService::createDocument($user, [
            'date' => $ancillaryCostData['date'],
            'title' => $ancillaryCost->title ?? (__('Ancillary Cost #').($ancillaryCost->number ?? '')),
            'approved_at' => now(),
            'approver_id' => $user->id,
        ], $transactions);

        DocumentService::changeDocumentStatus($document, $user, 'approved');
        DocumentService::syncDocumentable($document, $ancillaryCost);

        $driver = config('accounting.drivers.ancillary_costs', config('accounting.driver', 'legacy'));
        if ($driver === 'cleanroom' || $driver === 'shadow') {
            try {
                $postingService = app(JournalVoucherPostingContract::class);
                $lines = [];
                $totalDebit = 0;
                $totalCredit = 0;
                foreach ($transactions as $t) {
                    $val = (float) ($t['value'] ?? 0);
                    if (abs($val) < 0.0001) {
                        continue;
                    }
                    $subjectId = (int) ($t['subject_id'] ?? 1);
                    if ($subjectId <= 0) {
                        $subjectId = 1;
                    }
                    $desc = (string) ($t['desc'] ?? 'هزینه خدمات و ملحقات');
                    if ($val < 0) {
                        $debit = (int) round(abs($val));
                        $credit = 0;
                        $totalDebit += $debit;
                    } else {
                        $debit = 0;
                        $credit = (int) round($val);
                        $totalCredit += $credit;
                    }
                    $lines[] = [
                        'account_id' => $subjectId,
                        'debit_amount' => $debit,
                        'credit_amount' => $credit,
                        'description' => $desc,
                    ];
                }
                if (! empty($lines) && $totalDebit !== $totalCredit) {
                    $diff = $totalDebit - $totalCredit;
                    foreach ($lines as &$l) {
                        if ($diff > 0 && $l['credit_amount'] > 0) {
                            $l['credit_amount'] += $diff;
                            break;
                        } elseif ($diff < 0 && $l['debit_amount'] > 0) {
                            $l['debit_amount'] += abs($diff);
                            break;
                        }
                    }
                    unset($l);
                }
                if (! empty($lines)) {
                    $voucherId = $postingService->createDraft(
                        companyId: (int) ($ancillaryCost->company_id ?? 1),
                        fiscalYearId: (int) (session('fiscal_year_id') ?? 1405),
                        voucherDate: $ancillaryCostData['date'],
                        description: 'سند حسابداری خودکار هزینه ملحقات شماره '.($ancillaryCost->number ?? $ancillaryCost->id),
                        lines: $lines,
                        userId: $user->id
                    );
                    $postingService->postVoucher($voucherId, $user->id);
                }
            } catch (\Throwable $e) {
                Log::info("Cleanroom dual-post note on ancillary cost {$ancillaryCost->id}: ".$e->getMessage());
            }
        }

        return $document;
    }

    public static function getChangeStatusValidation(AncillaryCost $ancillaryCost): array
    {
        // When unapproving, skip the sync check — the user must be able to unapprove
        // so they can then edit and re-sync the items.
        if ($ancillaryCost->status->isApproved()) {
            return self::getUnapproveValidation($ancillaryCost);
        }

        return self::getApproveValidation($ancillaryCost);
    }

    private static function getApproveValidation(AncillaryCost $ancillaryCost): array
    {
        try {
            $productIds = self::getProductIdsFromAncillaryCost($ancillaryCost);

            self::validateAncillaryCostInvoiceApproval($ancillaryCost);
            self::validateAncillaryCostItemsSyncedWithInvoice($ancillaryCost, $productIds);
            self::validateRelatedAncillaryCostStatus($ancillaryCost, $productIds);
            self::validateNoApprovedInvoicesAfterAncillaryCostWithSameProducts($ancillaryCost, $productIds);

            return ['allowed' => true, 'reason' => null];
        } catch (\Throwable $e) {
            return ['allowed' => false, 'reason' => $e->getMessage()];
        }
    }

    private static function getUnapproveValidation(AncillaryCost $ancillaryCost): array
    {
        try {
            $productIds = self::getProductIdsFromAncillaryCost($ancillaryCost);

            // Skip sync check on unapprove — items may be out of sync with the invoice
            // (e.g. invoice was edited after approval), and that is exactly the reason
            // the user needs to unapprove: so they can edit and re-sync.
            self::validateRelatedAncillaryCostStatus($ancillaryCost, $productIds);
            self::validateNoApprovedInvoicesAfterAncillaryCostWithSameProducts($ancillaryCost, $productIds);

            return ['allowed' => true, 'reason' => null];
        } catch (\Throwable $e) {
            return ['allowed' => false, 'reason' => $e->getMessage()];
        }
    }

    private static function getProductIdsFromAncillaryCost(AncillaryCost $ancillaryCost): array
    {
        $productIds = $ancillaryCost->items->pluck('product_id')->toArray();

        if (empty($productIds)) {
            throw new Exception(__('No products associated with this ancillary cost.'), 400);
        }

        return $productIds;
    }

    private static function validateAncillaryCostItemsSyncedWithInvoice(AncillaryCost $ancillaryCost, array $productIds): void
    {
        $invoice = $ancillaryCost->invoice;

        if ($invoice->invoice_type !== InvoiceType::BUY) {
            return;
        }

        $invoiceProductIds = $invoice->items()->where('itemable_type', Product::class)->pluck('itemable_id')->values()->toArray();

        if (empty($invoiceProductIds)) {
            throw new Exception(__('Ancillary cost items are not synchronized with invoice items. Please edit the ancillary cost to synchronize with the invoice items.'), 400);
        }

        $ancillaryProductIds = collect($productIds)->unique()->values()->toArray();

        sort($invoiceProductIds);
        sort($ancillaryProductIds);

        if ($invoiceProductIds !== $ancillaryProductIds) {
            throw new Exception(__('Ancillary cost items are not synchronized with invoice items. Please edit the ancillary cost to synchronize with the invoice items.'), 400);
        }
    }

    private static function validateNoApprovedInvoicesAfterAncillaryCostWithSameProducts(AncillaryCost $ancillaryCost, array $productIds): void
    {
        $query = Invoice::where('date', '>', $ancillaryCost->date)
            ->where('status', InvoiceStatus::APPROVED)
            ->whereHas('items', fn ($q) => $q->whereIn('itemable_id', $productIds)->where('itemable_type', Product::class));

        if ($query->exists()) {
            $invoiceNumbers = $query->pluck('number')->map(fn ($number) => '#'.formatDocumentNumber($number))->implode(', ');
            throw new Exception(__('Cannot change ancillary cost status because there are subsequent approved invoices for the same products: :invoices. Please unapprove those invoices first.', ['invoices' => $invoiceNumbers]), 400);
        }
    }

    private static function checkAncillaryCostDeleteableOrEditable(AncillaryCost $ancillaryCost): void
    {
        if ($ancillaryCost->status->isApproved()) {
            throw new Exception(__('Approved Ancillary Cost cannot be edited/deleted'), 400);
        }
    }

    private static function validateAncillaryCostInvoiceApproval(AncillaryCost $ancillaryCost): void
    {
        if (! $ancillaryCost->invoice->status->isApprovedOrSettled()) {
            throw new Exception(__('Cannot change status of Ancillary Cost linked to unapproved Invoice'), 400);
        }
    }

    private static function validateRelatedAncillaryCostStatus(AncillaryCost $ancillaryCost, array $productIds): void
    {
        $query = AncillaryCost::where('id', '!=', $ancillaryCost->id)
            ->where('date', '>', $ancillaryCost->date)
            ->whereHas('items', fn ($q) => $q->whereIn('product_id', $productIds))
            ->where('status', InvoiceStatus::APPROVED);

        if ($query->exists()) {
            throw new Exception(__('Cannot change ancillary cost status because there are subsequent ancillary costs those are approved for the same invoice products. Please unapprove those ancillary costs first.'), 400);
        }
    }

    public static function getAllowedInvoicesForAncillaryCostsCreatingOrEditing(): Collection
    {
        $invoices = Invoice::where('invoice_type', InvoiceType::BUY)->orderBy('date')->get();

        return $invoices->reject(function ($invoice) {
            $productIds = $invoice->items->where('itemable_type', Product::class)->pluck('itemable_id')->toArray();

            return InvoiceService::notAllowedInvoiceForAncillaryCosts($invoice, $productIds);
        });
    }
}
