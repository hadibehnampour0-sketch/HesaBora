<?php

namespace App\Http\Middleware;

use App\Services\LicenseService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUsageQuota
{
    public function __construct(
        protected LicenseService $licenseService
    ) {}

    public function handle(Request $request, Closure $next, string $resource): Response
    {
        $companyId = function_exists('getActiveCompany') ? (int) getActiveCompany() : null;

        $allowed = match ($resource) {
            'invoices' => $this->licenseService->canCreateInvoice($companyId),
            'products' => $this->licenseService->canCreateProduct($companyId),
            default => true,
        };

        if (! $allowed) {
            $summary = $this->licenseService->getUsageQuotaSummary($companyId);
            $limit = $summary[$resource]['limit'] ?? 0;
            $label = $resource === 'invoices' ? 'فاکتور ماهانه' : 'کالا در انبار';

            $message = "سقف مجاز پلن رایگان ({$limit} {$label}) تکمیل شده است. برای ثبت نامحدود و اتصال به سخت‌افزار مغازه، اشتراک خود را ارتقا دهید.";

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'error' => 'usage_quota_exceeded',
                    'resource' => $resource,
                    'quota' => $summary[$resource] ?? null,
                    'message' => $message,
                    'upgrade_url' => route('license.index'),
                ], 403);
            }

            return redirect()->route('license.index')
                ->with('warning', $message);
        }

        return $next($request);
    }
}
