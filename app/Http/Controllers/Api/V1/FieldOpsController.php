<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\DailySettlementStatus;
use App\Http\Controllers\Api\V1\Concerns\ApiResponds;
use App\Http\Controllers\Controller;
use App\Models\DailySettlement;
use App\Models\DeliveryProof;
use App\Models\Promotion;
use App\Models\SalesRoute;
use App\Models\VisitCheckin;
use App\Models\VisitPlan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FieldOpsController extends Controller
{
    use ApiResponds;

    public function salesRoutes(int $company): JsonResponse
    {
        $routes = SalesRoute::withoutGlobalScopes()
            ->where('company_id', $company)
            ->where('is_active', true)
            ->with(['customers' => function ($q) use ($company) {
                $q->withoutGlobalScopes()
                    ->where('customers.company_id', $company)
                    ->select('customers.id', 'customers.name', 'customers.mobile', 'customers.phone', 'customers.address');
            }])
            ->orderBy('title')
            ->get();

        return $this->success($routes);
    }

    public function visitPlans(Request $request, int $company): JsonResponse
    {
        $plans = VisitPlan::withoutGlobalScopes()
            ->where('company_id', $company)
            ->when($request->filled('date'), fn ($q) => $q->whereDate('plan_date', $request->query('date')))
            ->when($request->boolean('mine', false), fn ($q) => $q->where('user_id', $request->user()->id))
            ->with(['route.customers' => function ($q) use ($company) {
                $q->withoutGlobalScopes()
                    ->where('customers.company_id', $company)
                    ->select('customers.id', 'customers.name', 'customers.mobile', 'customers.phone', 'customers.address');
            }])
            ->orderByDesc('plan_date')
            ->paginate(30);

        return $this->success($plans->items(), [
            'current_page' => $plans->currentPage(),
            'last_page' => $plans->lastPage(),
            'total' => $plans->total(),
        ]);
    }

    public function promotions(int $company): JsonResponse
    {
        $today = now()->toDateString();
        $promotions = Promotion::withoutGlobalScopes()
            ->where('company_id', $company)
            ->where('is_active', true)
            ->where(fn ($q) => $q->whereNull('starts_at')->orWhereDate('starts_at', '<=', $today))
            ->where(fn ($q) => $q->whereNull('ends_at')->orWhereDate('ends_at', '>=', $today))
            ->orderBy('title')
            ->get();

        return $this->success($promotions);
    }

    public function dailySettlements(Request $request, int $company): JsonResponse
    {
        $settlements = DailySettlement::withoutGlobalScopes()
            ->where('company_id', $company)
            ->when($request->boolean('mine', false), fn ($q) => $q->where('user_id', $request->user()->id))
            ->orderByDesc('settlement_date')
            ->paginate(30);

        return $this->success($settlements->items(), [
            'current_page' => $settlements->currentPage(),
            'last_page' => $settlements->lastPage(),
            'total' => $settlements->total(),
        ]);
    }

    public function storeDailySettlement(Request $request, int $company): JsonResponse
    {
        $validated = $request->validate([
            'settlement_date' => ['required', 'date'],
            'total_invoiced_amount' => ['required', 'numeric', 'min:0'],
            'cash_collected' => ['required', 'numeric', 'min:0'],
            'pos_collected' => ['required', 'numeric', 'min:0'],
            'cheque_collected' => ['required', 'numeric', 'min:0'],
            'submit' => ['nullable', 'boolean'],
        ]);

        $submit = (bool) ($validated['submit'] ?? true);

        $settlement = DailySettlement::create([
            'company_id' => $company,
            'user_id' => $request->user()->id,
            'settlement_date' => $validated['settlement_date'],
            'total_invoiced_amount' => $validated['total_invoiced_amount'],
            'cash_collected' => $validated['cash_collected'],
            'pos_collected' => $validated['pos_collected'],
            'cheque_collected' => $validated['cheque_collected'],
            'status' => $submit ? DailySettlementStatus::SUBMITTED : DailySettlementStatus::DRAFT,
            'submitted_at' => $submit ? now() : null,
        ]);

        return $this->success($settlement, [], 201);
    }

    public function visitCheckins(Request $request, int $company): JsonResponse
    {
        $checkins = VisitCheckin::withoutGlobalScopes()
            ->where('company_id', $company)
            ->when($request->boolean('mine', false), fn ($q) => $q->where('user_id', $request->user()->id))
            ->with('customer:id,name,mobile')
            ->orderByDesc('checked_in_at')
            ->paginate(50);

        return $this->success($checkins->items(), [
            'current_page' => $checkins->currentPage(),
            'last_page' => $checkins->lastPage(),
            'total' => $checkins->total(),
        ]);
    }

    public function storeVisitCheckin(Request $request, int $company): JsonResponse
    {
        $validated = $request->validate([
            'customer_id' => ['required', 'integer', Rule::exists('customers', 'id')->where('company_id', $company)],
            'visit_plan_id' => ['nullable', 'integer', Rule::exists('visit_plans', 'id')->where('company_id', $company)],
            'status' => ['nullable', 'string', Rule::in(['checked_in', 'ordered', 'no_order', 'closed', 'checked_out'])],
            'reason' => ['nullable', 'string', 'max:120'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'photo' => ['nullable', 'image', 'max:5120'],
        ]);

        $photoPath = $request->hasFile('photo')
            ? $request->file('photo')->store("field_ops/{$company}/checkins", 'public')
            : null;

        $checkin = VisitCheckin::create([
            'company_id' => $company,
            'user_id' => $request->user()->id,
            'visit_plan_id' => $validated['visit_plan_id'] ?? null,
            'customer_id' => $validated['customer_id'],
            'status' => $validated['status'] ?? 'checked_in',
            'reason' => $validated['reason'] ?? null,
            'notes' => $validated['notes'] ?? null,
            'latitude' => $validated['latitude'] ?? null,
            'longitude' => $validated['longitude'] ?? null,
            'photo_path' => $photoPath,
            'checked_in_at' => now(),
        ]);

        return $this->success($checkin->load('customer:id,name,mobile'), [], 201);
    }

    public function checkoutVisit(Request $request, int $company, int $checkin): JsonResponse
    {
        $record = VisitCheckin::withoutGlobalScopes()
            ->where('company_id', $company)
            ->findOrFail($checkin);

        $validated = $request->validate([
            'status' => ['nullable', 'string', Rule::in(['ordered', 'no_order', 'closed', 'checked_out'])],
            'reason' => ['nullable', 'string', 'max:120'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $record->update([
            'status' => $validated['status'] ?? 'checked_out',
            'reason' => $validated['reason'] ?? $record->reason,
            'notes' => $validated['notes'] ?? $record->notes,
            'checked_out_at' => now(),
        ]);

        return $this->success($record->fresh());
    }

    public function deliveryProofs(int $company): JsonResponse
    {
        $proofs = DeliveryProof::withoutGlobalScopes()
            ->where('company_id', $company)
            ->with(['invoice:id,number,amount', 'customer:id,name'])
            ->orderByDesc('delivered_at')
            ->paginate(50);

        return $this->success($proofs->items(), [
            'current_page' => $proofs->currentPage(),
            'last_page' => $proofs->lastPage(),
            'total' => $proofs->total(),
        ]);
    }

    public function storeDeliveryProof(Request $request, int $company): JsonResponse
    {
        $validated = $request->validate([
            'invoice_id' => ['required', 'integer', Rule::exists('invoices', 'id')->where('company_id', $company)],
            'customer_id' => ['nullable', 'integer', Rule::exists('customers', 'id')->where('company_id', $company)],
            'recipient_name' => ['nullable', 'string', 'max:150'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'signature' => ['nullable', 'image', 'max:2048'],
            'photo' => ['nullable', 'image', 'max:5120'],
        ]);

        $signaturePath = $request->hasFile('signature')
            ? $request->file('signature')->store("field_ops/{$company}/signatures", 'public')
            : null;
        $photoPath = $request->hasFile('photo')
            ? $request->file('photo')->store("field_ops/{$company}/deliveries", 'public')
            : null;

        $proof = DeliveryProof::create([
            'company_id' => $company,
            'user_id' => $request->user()->id,
            'invoice_id' => $validated['invoice_id'],
            'customer_id' => $validated['customer_id'] ?? null,
            'recipient_name' => $validated['recipient_name'] ?? null,
            'signature_path' => $signaturePath,
            'photo_path' => $photoPath,
            'latitude' => $validated['latitude'] ?? null,
            'longitude' => $validated['longitude'] ?? null,
            'notes' => $validated['notes'] ?? null,
            'delivered_at' => now(),
        ]);

        return $this->success($proof, [], 201);
    }
}
