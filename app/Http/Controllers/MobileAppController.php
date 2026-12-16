<?php

namespace App\Http\Controllers;

use App\Services\Mobile\MobileCompanionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Web-session Mobile Companion PWA (/mobile).
 */
class MobileAppController extends Controller
{
    public function __construct(
        private readonly MobileCompanionService $mobileService,
    ) {}

    public function index(): View
    {
        $companyId = (int) getActiveCompany();

        return view('mobile.app', [
            'initialMetrics' => $this->mobileService->getDashboardMetrics($companyId),
        ]);
    }

    public function dashboardData(): JsonResponse
    {
        $companyId = (int) getActiveCompany();

        return response()->json([
            'success' => true,
            'data' => $this->mobileService->getDashboardMetrics($companyId),
        ]);
    }

    public function barcodeLookup(string $barcode): JsonResponse
    {
        $companyId = (int) getActiveCompany();
        $product = $this->mobileService->lookupByBarcode($companyId, $barcode);

        if (! $product) {
            return response()->json([
                'success' => false,
                'message' => __('کالا با این بارکد یا کد در شرکت فعال یافت نشد.'),
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $product,
        ]);
    }

    public function stocktake(Request $request): JsonResponse
    {
        $companyId = (int) getActiveCompany();

        $validated = $request->validate([
            'product_id' => ['required', 'integer', Rule::exists('products', 'id')->where('company_id', $companyId)],
            'warehouse_id' => ['required', 'integer', Rule::exists('warehouses', 'id')->where('company_id', $companyId)],
            'counted_quantity' => ['required', 'numeric', 'min:0'],
        ]);

        $result = $this->mobileService->recordStocktake(
            $companyId,
            (int) $validated['product_id'],
            (int) $validated['warehouse_id'],
            (float) $validated['counted_quantity']
        );

        return response()->json([
            'success' => true,
            'data' => $result,
            'message' => __('شمارش انبارگردانی با موفقیت ثبت و با سرور همگام شد.'),
        ]);
    }
}
