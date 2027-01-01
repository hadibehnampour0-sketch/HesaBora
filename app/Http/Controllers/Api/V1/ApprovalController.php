<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\DailySettlementStatus;
use App\Enums\InvoiceStatus;
use App\Enums\PersonnelRequestStatus;
use App\Http\Controllers\Api\V1\Concerns\ApiResponds;
use App\Http\Controllers\Controller;
use App\Models\AncillaryCost;
use App\Models\DailySettlement;
use App\Models\Document;
use App\Models\Invoice;
use App\Models\PersonnelRequest;
use App\Services\AncillaryCostService;
use App\Services\DocumentService;
use App\Services\InvoiceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ApprovalController extends Controller
{
    use ApiResponds;

    public function __construct(
        private readonly InvoiceService $invoiceService,
        private readonly AncillaryCostService $ancillaryCostService,
    ) {}

    public function index(Request $request, int $company): JsonResponse
    {
        $user = $request->user();
        $items = [];

        if ($user->can('invoices.approve')) {
            $invoices = Invoice::withoutGlobalScopes()
                ->where('company_id', $company)
                ->whereIn('status', [InvoiceStatus::UNAPPROVED->value, InvoiceStatus::READY_TO_APPROVE->value])
                ->with('customer:id,name')
                ->latest('id')
                ->limit(30)
                ->get();
            foreach ($invoices as $inv) {
                $items[] = [
                    'type' => 'invoice',
                    'id' => $inv->id,
                    'title' => 'فاکتور شماره '.($inv->number ?? $inv->id),
                    'subtitle' => $inv->customer?->name ?? '',
                    'amount' => (float) $inv->amount,
                    'date' => $inv->date?->toDateString(),
                    'status' => $inv->status->valueName(),
                ];
            }
        }

        if ($user->can('documents.approve') || $user->can('documents.update')) {
            $documents = Document::withoutGlobalScopes()
                ->where('company_id', $company)
                ->whereNull('approved_at')
                ->latest('id')
                ->limit(30)
                ->get(['id', 'number', 'title', 'date']);
            foreach ($documents as $doc) {
                $items[] = [
                    'type' => 'document',
                    'id' => $doc->id,
                    'title' => $doc->title ?: ('سند حسابداری #'.($doc->number ?? $doc->id)),
                    'subtitle' => 'شماره سند: '.($doc->number ?? $doc->id),
                    'amount' => null,
                    'date' => $doc->date?->toDateString(),
                    'status' => 'draft',
                ];
            }
        }

        if ($user->can('ancillary-costs.approve')) {
            $costs = AncillaryCost::withoutGlobalScopes()
                ->where('company_id', $company)
                ->where('status', InvoiceStatus::UNAPPROVED->value)
                ->latest('id')
                ->limit(20)
                ->get(['id', 'number', 'amount', 'date']);
            foreach ($costs as $cost) {
                $items[] = [
                    'type' => 'ancillary_cost',
                    'id' => $cost->id,
                    'title' => 'هزینه جانبی #'.($cost->number ?? $cost->id),
                    'subtitle' => '',
                    'amount' => (float) $cost->amount,
                    'date' => $cost->date?->toDateString(),
                    'status' => 'unapproved',
                ];
            }
        }

        if ($user->can('field-ops.settlements.approve') || $user->can('access-super-admin-panel')) {
            $settlements = DailySettlement::withoutGlobalScopes()
                ->where('company_id', $company)
                ->where('status', DailySettlementStatus::SUBMITTED->value)
                ->with('user:id,name')
                ->latest('id')
                ->limit(20)
                ->get();
            foreach ($settlements as $settlement) {
                $items[] = [
                    'type' => 'daily_settlement',
                    'id' => $settlement->id,
                    'title' => 'تسویه روزانه '.$settlement->settlement_date?->toDateString(),
                    'subtitle' => $settlement->user?->name ?? '',
                    'amount' => (float) $settlement->total_invoiced_amount,
                    'date' => $settlement->settlement_date?->toDateString(),
                    'status' => $settlement->status->value,
                ];
            }
        }

        if ($user->can('hr.personnel-requests.update') || $user->can('access-super-admin-panel')) {
            $requests = PersonnelRequest::withoutGlobalScopes()
                ->where('company_id', $company)
                ->where('status', PersonnelRequestStatus::PENDING->value)
                ->with('employee:id,first_name,last_name')
                ->latest('id')
                ->limit(20)
                ->get();
            foreach ($requests as $pr) {
                $name = trim(($pr->employee?->first_name ?? '').' '.($pr->employee?->last_name ?? ''));
                $items[] = [
                    'type' => 'personnel_request',
                    'id' => $pr->id,
                    'title' => 'درخواست پرسنلی #'.$pr->id,
                    'subtitle' => $name,
                    'amount' => null,
                    'date' => $pr->created_at?->toDateString(),
                    'status' => 'pending',
                ];
            }
        }

        return $this->success($items, ['count' => count($items)]);
    }

    public function decide(Request $request, int $company, string $type, int $id): JsonResponse
    {
        $validated = $request->validate([
            'action' => ['required', 'string', Rule::in(['approve', 'reject'])],
        ]);
        $user = $request->user();
        $action = $validated['action'];

        return match ($type) {
            'invoice' => $this->decideInvoice($user, $company, $id, $action),
            'document' => $this->decideDocument($user, $company, $id, $action),
            'ancillary_cost' => $this->decideAncillaryCost($user, $company, $id, $action),
            'daily_settlement' => $this->decideSettlement($user, $company, $id, $action),
            'personnel_request' => $this->decidePersonnelRequest($user, $company, $id, $action),
            default => $this->error(__('Unsupported approval type.'), [], 422),
        };
    }

    private function decideInvoice($user, int $company, int $id, string $action): JsonResponse
    {
        abort_unless($user->can('invoices.approve'), 403);
        $invoice = Invoice::withoutGlobalScopes()->where('company_id', $company)->findOrFail($id);
        $this->invoiceService->changeInvoiceStatus($invoice, $action === 'approve' ? 'approved' : 'rejected');

        return $this->success(['type' => 'invoice', 'id' => $invoice->id, 'status' => $invoice->fresh()->status->valueName()]);
    }

    private function decideDocument($user, int $company, int $id, string $action): JsonResponse
    {
        abort_unless($user->can('documents.approve') || $user->can('documents.update'), 403);
        $document = Document::withoutGlobalScopes()->where('company_id', $company)->findOrFail($id);
        DocumentService::changeDocumentStatus($document, $user, $action === 'approve' ? 'approved' : 'unapproved');

        return $this->success(['type' => 'document', 'id' => $document->id, 'approved_at' => $document->fresh()->approved_at]);
    }

    private function decideAncillaryCost($user, int $company, int $id, string $action): JsonResponse
    {
        abort_unless($user->can('ancillary-costs.approve'), 403);
        $cost = AncillaryCost::withoutGlobalScopes()->where('company_id', $company)->findOrFail($id);
        $this->ancillaryCostService->changeAncillaryCostStatus($cost, $action === 'approve' ? 'approved' : 'rejected');

        return $this->success(['type' => 'ancillary_cost', 'id' => $cost->id, 'status' => $cost->fresh()->status->valueName()]);
    }

    private function decideSettlement($user, int $company, int $id, string $action): JsonResponse
    {
        abort_unless($user->can('field-ops.settlements.approve') || $user->can('access-super-admin-panel'), 403);
        $settlement = DailySettlement::withoutGlobalScopes()->where('company_id', $company)->findOrFail($id);
        $settlement->update([
            'status' => $action === 'approve' ? DailySettlementStatus::APPROVED : DailySettlementStatus::DRAFT,
            'approved_at' => $action === 'approve' ? now() : null,
            'approved_by' => $action === 'approve' ? $user->id : null,
        ]);

        return $this->success(['type' => 'daily_settlement', 'id' => $settlement->id, 'status' => $settlement->fresh()->status->value]);
    }

    private function decidePersonnelRequest($user, int $company, int $id, string $action): JsonResponse
    {
        abort_unless($user->can('hr.personnel-requests.update') || $user->can('access-super-admin-panel'), 403);
        $pr = PersonnelRequest::withoutGlobalScopes()->where('company_id', $company)->findOrFail($id);
        $pr->update([
            'status' => $action === 'approve' ? PersonnelRequestStatus::APPROVED : PersonnelRequestStatus::REJECTED,
        ]);

        return $this->success(['type' => 'personnel_request', 'id' => $pr->id, 'status' => $pr->fresh()->status->valueName()]);
    }
}
