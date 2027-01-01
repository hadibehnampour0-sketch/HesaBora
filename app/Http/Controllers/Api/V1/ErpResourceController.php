<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\InvoiceStatus;
use App\Enums\InvoiceType;
use App\Http\Controllers\Api\V1\Concerns\ApiResponds;
use App\Http\Controllers\Controller;
use App\Models\Cheque;
use App\Models\Customer;
use App\Models\InstallmentContract;
use App\Models\Invoice;
use App\Models\MoadianHistory;
use App\Models\Product;
use App\Models\TradeExchange;
use App\Services\AiCopilot\FinancialCopilotService;
use App\Services\LicenseService;
use App\Services\Market\MarketIntelligenceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ErpResourceController extends Controller
{
    use ApiResponds;

    public function customers(Request $request, int $company): JsonResponse
    {
        $search = trim((string) $request->query('q', ''));
        $customers = Customer::withoutGlobalScopes()
            ->where('company_id', $company)
            ->when($search !== '', fn ($q) => $q->where(function ($sub) use ($search) {
                $sub->where('name', 'like', "%{$search}%")
                    ->orWhere('mobile', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            }))
            ->orderBy('name')
            ->paginate(40, ['id', 'name', 'mobile', 'phone', 'address', 'balance', 'credit']);

        return $this->success($customers->items(), [
            'current_page' => $customers->currentPage(),
            'last_page' => $customers->lastPage(),
            'total' => $customers->total(),
        ]);
    }

    public function storeCustomer(Request $request, int $company): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:200'],
            'mobile' => ['nullable', 'string', 'max:30'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:500'],
            'credit' => ['nullable', 'numeric', 'min:0'],
        ]);

        $customer = Customer::create(array_merge($validated, [
            'company_id' => $company,
            'balance' => 0,
        ]));

        return $this->success($customer, [], 201);
    }

    public function products(Request $request, int $company): JsonResponse
    {
        $search = trim((string) $request->query('q', ''));
        $products = Product::withoutGlobalScopes()
            ->where('company_id', $company)
            ->when($search !== '', fn ($q) => $q->where(function ($sub) use ($search) {
                $sub->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhere('barcode', 'like', "%{$search}%");
            }))
            ->orderBy('name')
            ->paginate(40, ['id', 'code', 'barcode', 'name', 'selling_price', 'quantity', 'quantity_warning']);

        return $this->success($products->items(), [
            'current_page' => $products->currentPage(),
            'last_page' => $products->lastPage(),
            'total' => $products->total(),
        ]);
    }

    public function showProduct(int $company, int $product): JsonResponse
    {
        $record = Product::withoutGlobalScopes()
            ->where('company_id', $company)
            ->findOrFail($product);

        return $this->success($record);
    }

    public function invoices(Request $request, int $company): JsonResponse
    {
        $invoices = Invoice::withoutGlobalScopes()
            ->where('company_id', $company)
            ->when($request->filled('invoice_type'), fn ($q) => $q->where('invoice_type', $request->query('invoice_type')))
            ->with('customer:id,name')
            ->orderByDesc('id')
            ->paginate(30);

        return $this->success($invoices->items(), [
            'current_page' => $invoices->currentPage(),
            'last_page' => $invoices->lastPage(),
            'total' => $invoices->total(),
        ]);
    }

    public function showInvoice(int $company, int $invoice): JsonResponse
    {
        $record = Invoice::withoutGlobalScopes()
            ->where('company_id', $company)
            ->with(['customer:id,name,mobile,address', 'items'])
            ->findOrFail($invoice);

        return $this->success($record);
    }

    public function cheques(Request $request, int $company): JsonResponse
    {
        $cheques = Cheque::withoutGlobalScopes()
            ->where('company_id', $company)
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->query('status')))
            ->with('customer:id,name')
            ->orderBy('due_date')
            ->paginate(40);

        return $this->success($cheques->items(), [
            'current_page' => $cheques->currentPage(),
            'last_page' => $cheques->lastPage(),
            'total' => $cheques->total(),
        ]);
    }

    public function financingContracts(int $company): JsonResponse
    {
        $contracts = InstallmentContract::withoutGlobalScopes()
            ->where('company_id', $company)
            ->with(['customer:id,name', 'schedules'])
            ->latest('id')
            ->paginate(30);

        return $this->success($contracts->items(), [
            'current_page' => $contracts->currentPage(),
            'last_page' => $contracts->lastPage(),
            'total' => $contracts->total(),
        ]);
    }

    public function trades(int $company): JsonResponse
    {
        $trades = TradeExchange::withoutGlobalScopes()
            ->where('company_id', $company)
            ->with(['customer:id,name', 'items'])
            ->latest('id')
            ->paginate(30);

        return $this->success($trades->items(), [
            'current_page' => $trades->currentPage(),
            'last_page' => $trades->lastPage(),
            'total' => $trades->total(),
        ]);
    }

    public function marketQuotes(int $company, MarketIntelligenceService $marketService): JsonResponse
    {
        return $this->success($marketService->getQuotes($company));
    }

    public function moadianStatus(int $company, LicenseService $licenseService): JsonResponse
    {
        if (! $licenseService->isModuleLicensed(LicenseService::MODULE_TAX_MOADIAN, $company)) {
            return $this->error(__('سامانه مودیان فقط در پلن‌های پولی فعال است.'), ['module' => LicenseService::MODULE_TAX_MOADIAN], 403);
        }

        $recent = MoadianHistory::withoutGlobalScopes()
            ->whereHas('invoice', fn ($q) => $q->withoutGlobalScopes()->where('company_id', $company))
            ->latest('id')
            ->limit(50)
            ->get();

        return $this->success([
            'licensed' => true,
            'total_recent' => $recent->count(),
            'histories' => $recent,
        ]);
    }

    public function reportsSummary(int $company): JsonResponse
    {
        $today = now()->toDateString();
        $monthStart = now()->startOfMonth()->toDateString();
        $monthEnd = now()->endOfMonth()->toDateString();

        $sellQuery = Invoice::withoutGlobalScopes()
            ->where('company_id', $company)
            ->where('invoice_type', InvoiceType::SELL->value)
            ->whereIn('status', InvoiceStatus::approvedOrSettled());
        $buyQuery = Invoice::withoutGlobalScopes()
            ->where('company_id', $company)
            ->where('invoice_type', InvoiceType::BUY->value)
            ->whereIn('status', InvoiceStatus::approvedOrSettled());

        return $this->success([
            'company_id' => $company,
            'currency' => active_currency_label(),
            'sales_today_amount' => (float) (clone $sellQuery)->whereDate('date', $today)->sum('amount'),
            'sales_month_amount' => (float) (clone $sellQuery)->whereBetween('date', [$monthStart, $monthEnd])->sum('amount'),
            'purchases_month_amount' => (float) (clone $buyQuery)->whereBetween('date', [$monthStart, $monthEnd])->sum('amount'),
            'customers_count' => Customer::withoutGlobalScopes()->where('company_id', $company)->count(),
            'products_count' => Product::withoutGlobalScopes()->where('company_id', $company)->count(),
            'upcoming_cheques_7d' => Cheque::withoutGlobalScopes()
                ->where('company_id', $company)
                ->whereBetween('due_date', [$today, now()->addDays(7)->toDateString()])
                ->count(),
        ]);
    }

    public function copilotChat(Request $request, int $company, FinancialCopilotService $copilotService): JsonResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'conversation_id' => ['nullable', 'integer'],
        ]);

        $result = $copilotService->handleUserMessage(
            companyId: $company,
            user: $request->user(),
            query: $validated['message'],
            conversationId: $validated['conversation_id'] ?? null,
        );

        return $this->success($result);
    }
}
