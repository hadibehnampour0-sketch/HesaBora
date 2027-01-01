<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Api\V1\Concerns\ApiResponds;
use App\Http\Controllers\Controller;
use App\Services\Mobile\MobileCompanionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Phase 2 Mobile Companion APIs (/api/v1/companies/{company}/mobile/*):
 * Delegates to MobileCompanionService.
 */
class MobileController extends Controller
{
    use ApiResponds;

    public function __construct(
        private readonly MobileCompanionService $mobileService,
    ) {}

    public function dashboard(int $company): JsonResponse
    {
        return $this->success($this->mobileService->getDashboardMetrics($company));
    }

    public function lookupByBarcode(int $company, string $barcode): JsonResponse
    {
        $product = $this->mobileService->lookupByBarcode($company, $barcode);

        if (! $product) {
            return $this->error(__('کالا با این بارکد یا کد در شرکت فعال یافت نشد.'), [], 404);
        }

        return $this->success($product);
    }

    public function stocktake(Request $request, int $company): JsonResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', Rule::exists('products', 'id')->where('company_id', $company)],
            'warehouse_id' => ['required', 'integer', Rule::exists('warehouses', 'id')->where('company_id', $company)],
            'counted_quantity' => ['required', 'numeric', 'min:0'],
        ]);

        $result = $this->mobileService->recordStocktake(
            $company,
            (int) $validated['product_id'],
            (int) $validated['warehouse_id'],
            (float) $validated['counted_quantity']
        );

        return $this->success($result);
    }

    public function batchStocktake(Request $request, int $company): JsonResponse
    {
        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1', 'max:200'],
            'items.*.product_id' => ['required', 'integer', Rule::exists('products', 'id')->where('company_id', $company)],
            'items.*.warehouse_id' => ['required', 'integer', Rule::exists('warehouses', 'id')->where('company_id', $company)],
            'items.*.counted_quantity' => ['required', 'numeric', 'min:0'],
        ]);

        $results = $this->mobileService->recordBatchStocktake($company, $validated['items']);

        return $this->success([
            'count' => count($results),
            'items' => $results,
        ]);
    }
}
