<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\InvoiceStatus;
use App\Enums\InvoiceType;
use App\Http\Controllers\Api\V1\Concerns\ApiResponds;
use App\Http\Controllers\Controller;
use App\Models\Cheque;
use App\Models\Invoice;
use App\Models\Product;
use App\Models\Warehouse;
use App\Models\WarehouseProductStock;
use App\Services\LicenseService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/**
 * Phase 2 Mobile Companion APIs (/api/v1/companies/{company}/mobile/*):
 * - Manager live dashboard
 * - Camera barcode product lookup
 * - Mobile stocktake count & variance sync
 */
class MobileController extends Controller
{
    use ApiResponds;

    public function __construct(
        private readonly LicenseService $licenseService,
    ) {}

    public function dashboard(int $company): JsonResponse
    {
        $today = now()->toDateString();
        $monthStart = now()->startOfMonth()->toDateString();
        $monthEnd = now()->endOfMonth()->toDateString();

        $sellBase = Invoice::withoutGlobalScopes()
            ->where('company_id', $company)
            ->where('invoice_type', InvoiceType::SELL->value)
            ->where('status', '!=', InvoiceStatus::REJECTED->value);

        $salesTodayCount = (clone $sellBase)->whereDate('date', $today)->count();
        $salesMonthCount = (clone $sellBase)->whereBetween('date', [$monthStart, $monthEnd])->count();

        $productsQuery = Product::withoutGlobalScopes()->where('company_id', $company);
        $totalProducts = (clone $productsQuery)->count();
        $lowStockCount = (clone $productsQuery)
            ->where('quantity_warning', '>', 0)
            ->whereColumn('quantity', '<=', 'quantity_warning')
            ->count();

        $upcomingChequesCount = Cheque::withoutGlobalScopes()
            ->where('company_id', $company)
            ->whereBetween('due_date', [$today, now()->addDays(7)->toDateString()])
            ->count();

        return $this->success([
            'company_id' => $company,
            'sales_today_count' => $salesTodayCount,
            'sales_month_count' => $salesMonthCount,
            'total_products' => $totalProducts,
            'low_stock_count' => $lowStockCount,
            'upcoming_cheques_7d_count' => $upcomingChequesCount,
            'quota' => $this->licenseService->getUsageQuotaSummary($company),
        ]);
    }

    public function lookupByBarcode(int $company, string $barcode): JsonResponse
    {
        $product = Product::withoutGlobalScopes()
            ->where('company_id', $company)
            ->where(function ($q) use ($barcode) {
                $q->where('barcode', $barcode)->orWhere('code', $barcode);
            })
            ->first();

        if (! $product) {
            return $this->error(__('کالا با این بارکد یا کد در شرکت فعال یافت نشد.'), [], 404);
        }

        $companyWarehouseIds = Warehouse::withoutGlobalScopes()
            ->where('company_id', $company)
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

        return $this->success([
            'id' => $product->id,
            'code' => $product->code,
            'barcode' => $product->barcode,
            'name' => $product->name,
            'selling_price' => (float) $product->selling_price,
            'total_quantity' => (float) $product->quantity,
            'warehouses' => $stocks->values(),
        ]);
    }

    public function stocktake(Request $request, int $company): JsonResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', Rule::exists('products', 'id')->where('company_id', $company)],
            'warehouse_id' => ['required', 'integer', Rule::exists('warehouses', 'id')->where('company_id', $company)],
            'counted_quantity' => ['required', 'numeric', 'min:0'],
        ]);

        $result = DB::transaction(function () use ($validated, $company) {
            $stock = WarehouseProductStock::firstOrNew([
                'warehouse_id' => $validated['warehouse_id'],
                'product_id' => $validated['product_id'],
            ]);

            $systemQty = (float) ($stock->quantity ?? 0);
            $countedQty = (float) $validated['counted_quantity'];
            $variance = $countedQty - $systemQty;

            $stock->quantity = $countedQty;
            $stock->save();

            // Sync aggregate product quantity within the company
            $companyWarehouseIds = Warehouse::withoutGlobalScopes()
                ->where('company_id', $company)
                ->pluck('id');
            $totalQty = (float) WarehouseProductStock::where('product_id', $validated['product_id'])
                ->whereIn('warehouse_id', $companyWarehouseIds)
                ->sum('quantity');

            Product::withoutGlobalScopes()
                ->where('id', $validated['product_id'])
                ->where('company_id', $company)
                ->update(['quantity' => $totalQty]);

            return [
                'product_id' => (int) $validated['product_id'],
                'warehouse_id' => (int) $validated['warehouse_id'],
                'system_quantity' => $systemQty,
                'counted_quantity' => $countedQty,
                'variance' => $variance,
                'total_company_quantity' => $totalQty,
            ];
        });

        return $this->success($result);
    }
}
