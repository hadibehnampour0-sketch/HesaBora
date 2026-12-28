<?php

namespace App\Http\Controllers;

use App\Models\PortalLead;
use App\Models\PortalOrder;
use App\Services\Industry\IndustryProfileRegistry;
use App\Services\LicenseService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Vite;
use Illuminate\View\View;

class LicenseController extends Controller
{
    public function __construct(
        protected LicenseService $licenseService
    ) {}

    /**
     * Display the License & Entitlements Management Hub.
     */
    public function index(Request $request): View
    {
        abort_unless(
            auth()->user()->can('configs.index') || auth()->user()->isSuperAdmin(),
            403,
            __('You do not have permission to view the license management page.')
        );

        $activeLicense = $this->licenseService->getActiveLicense();
        $modules = $this->licenseService->getAllModules();
        $plans = $this->licenseService->getAllPlans();
        $hardwareFingerprint = $this->licenseService->generateMachineFingerprint();
        $daysRemaining = $activeLicense->getDaysRemaining();

        return view('management.license.index', [
            'license' => $activeLicense,
            'modules' => $modules,
            'plans' => $plans,
            'hardwareFingerprint' => $hardwareFingerprint,
            'daysRemaining' => $daysRemaining,
        ]);
    }

    /**
     * Activate a new cryptographically signed license key.
     */
    public function activate(Request $request): RedirectResponse
    {
        abort_unless(
            auth()->user()->can('configs.edit') || auth()->user()->isSuperAdmin(),
            403,
            __('You do not have permission to activate or update licenses.')
        );

        $request->validate([
            'license_key' => 'required|string',
        ], [
            'license_key.required' => 'لطفاً کد لایسنس را وارد کنید.',
        ]);

        $result = $this->licenseService->activateLicenseKey($request->license_key);

        if (! $result['success']) {
            return redirect()->route('license.index')
                ->with('error', $result['message'])
                ->withInput();
        }

        return redirect()->route('license.index')
            ->with('success', $result['message']);
    }

    /**
     * Public Pricing & Online License Catalog Portal.
     */
    public function publicPricing(): View
    {
        $modules = $this->licenseService->getAllModules();
        $plans = $this->licenseService->getAllPlans();
        $hardwareFingerprint = $this->licenseService->generateMachineFingerprint();

        return view('portal.pricing', compact('modules', 'plans', 'hardwareFingerprint'));
    }

    /**
     * Flagship Public Sales & Product Presentation Landing Page.
     */
    public function landing(): View
    {
        $modules = $this->licenseService->getAllModules();
        $plans = $this->licenseService->getAllPlans();
        $hardwareFingerprint = $this->licenseService->generateMachineFingerprint();
        $profiles = app(IndustryProfileRegistry::class)->all();

        return view('portal.landing', [
            'modules' => $modules,
            'plans' => $plans,
            'hardwareFingerprint' => $hardwareFingerprint,
            'profiles' => $profiles,
        ]);
    }

    /**
     * Dynamic XML Sitemap for SEO.
     */
    public function sitemap()
    {
        $urls = [
            ['loc' => url('/'), 'priority' => '1.0', 'changefreq' => 'daily'],
            ['loc' => route('pricing'), 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['loc' => route('tour'), 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['loc' => route('video.tour'), 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => route('brochure'), 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['loc' => route('login'), 'priority' => '0.6', 'changefreq' => 'monthly'],
            ['loc' => route('register'), 'priority' => '0.8', 'changefreq' => 'weekly'],
        ];

        $xml = view('portal.sitemap', ['urls' => $urls])->render();

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    /**
     * Serve a static portal HTML page with external CDNs replaced by local Vite assets.
     */
    protected function servePortalHtml(string $filename)
    {
        $file = public_path($filename);
        if (! file_exists($file)) {
            abort(404);
        }

        $html = (string) file_get_contents($file);

        // Strip external CDNs (slow/blocked in Iran) and inject self-hosted Vite assets
        $html = preg_replace(
            '/<(?:script|link)[^>]*(?:cdn\.tailwindcss\.com|cdn\.jsdelivr\.net|fonts\.googleapis\.com|fonts\.gstatic\.com|unpkg\.com)[^>]*>(?:\s*<\/script>)?/i',
            '',
            $html
        );
        $html = str_replace('https://neptune-erp.vercel.app', url('/'), $html);

        if (file_exists(public_path('build/manifest.json'))) {
            $viteTags = Vite::toHtml(['resources/css/app.css', 'resources/js/app.js']);
            $html = str_ireplace('</head>', $viteTags."\n</head>", $html);
        }

        return response($html, 200, ['Content-Type' => 'text/html; charset=UTF-8']);
    }

    /**
     * Official Printable Product Brochure (A4 / Standalone).
     */
    public function brochure()
    {
        return $this->servePortalHtml('brochure.html');
    }

    /**
     * Official Visual Tour with Screenshots & Functional Explanations.
     */
    public function tour()
    {
        return $this->servePortalHtml('tour.html');
    }

    /**
     * Interactive Video Walkthrough with Pan/Zoom, Pointers & Audio Narration.
     */
    public function videoTour()
    {
        return $this->servePortalHtml('video-tour.html');
    }

    /**
     * Official 60-Second Dramatic Commercial Teaser.
     */
    public function teaser()
    {
        return $this->servePortalHtml('teaser.html');
    }

    /**
     * Masterclass Episode 1: Executive Cockpit & AI Financial Copilot.
     */
    public function episode01()
    {
        return $this->servePortalHtml('episode-01.html');
    }

    /**
     * Masterclass Episode 2: Retail POS & 100% Offline-First Architecture.
     */
    public function episode02()
    {
        return $this->servePortalHtml('episode-02.html');
    }

    /**
     * Masterclass Episode 3: Warehouse & Real-time COGS Intelligence.
     */
    public function episode03()
    {
        return $this->servePortalHtml('episode-03.html');
    }

    /**
     * Masterclass Episode 4: Moadian Tax Shield & Direct Clearance.
     */
    public function episode04()
    {
        return $this->servePortalHtml('episode-04.html');
    }

    /**
     * Instant 14-day Free Trial Request.
     */
    public function requestTrial(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:100',
            'phone' => 'required|string|max:20',
            'business_type' => 'nullable|string|max:50',
        ], [
            'customer_name.required' => 'نام و نام خانوادگی یا نام تجاری الزامی است.',
            'phone.required' => 'شماره تماس جهت دریافت لایسنس الزامی است.',
        ]);

        $trialData = [
            'edition' => 'trial',
            'customer_name' => $validated['customer_name'].' ('.$validated['phone'].')',
            'hardware_fingerprint' => '*',
            'modules' => ['*'],
            'max_companies' => 2,
            'max_users' => 5,
            'max_devices' => 2,
            'issued_at' => now()->timestamp,
            'expires_at' => now()->addDays(14)->timestamp,
            'grace_days' => 14,
        ];

        try {
            $licenseKey = $this->licenseService->issueLicenseKey($trialData);
        } catch (\RuntimeException $e) {
            return response()->json([
                'success' => false,
                'message' => 'سرویس صدور خودکار لایسنس آزمایشی روی این سرور پیکربندی نشده است.',
            ], 503);
        }

        // Persist lead to database for sales CRM and tracking
        try {
            PortalLead::create([
                'customer_name' => $validated['customer_name'],
                'phone' => $validated['phone'],
                'business_type' => $validated['business_type'] ?? null,
                'ip_address' => $request->ip(),
                'status' => 'new',
                'trial_license_key' => $licenseKey,
            ]);
        } catch (\Throwable $e) {
            Log::warning('Failed to persist portal lead: '.$e->getMessage());
        }

        return response()->json([
            'success' => true,
            'message' => 'لایسنس آزمایشی ۱۴ روزه با دسترسی کامل به تمام ماژول‌ها برای شما صادر شد.',
            'license_key' => $licenseKey,
            'edition' => 'نسخه آزمایشی نامحدود (Trial)',
            'days' => 14,
            'expires_at' => now()->addDays(14)->format('Y-m-d'),
        ]);
    }

    /**
     * Public Online License Order Submission.
     */
    public function submitOrder(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'plan' => 'required|string|in:shop,basic,commercial,professional,distribution,manufacturing,enterprise',
            'customer_name' => 'required|string|max:100',
            'phone' => 'required|string|max:20',
            'company_name' => 'nullable|string|max:100',
            'hardware_fingerprint' => 'nullable|string|max:100',
            'extra_companies' => 'nullable|integer|min:0|max:50',
            'extra_users' => 'nullable|integer|min:0|max:100',
        ], [
            'plan.required' => 'لطفاً یکی از پلن‌های تجاری را انتخاب کنید.',
            'customer_name.required' => 'نام و نام خانوادگی خریدار الزامی است.',
            'phone.required' => 'شماره موبایل جهت هماهنگی و پشتیبانی الزامی است.',
        ]);

        $plans = $this->licenseService->getAllPlans();
        $planKey = match ($validated['plan']) {
            'shop' => 'basic',
            'commercial' => 'professional',
            default => $validated['plan'],
        };
        $selectedPlan = $plans[$planKey] ?? reset($plans);

        $priceStr = $selectedPlan['price'] ?? '7,800,000';
        $basePrice = (int) preg_replace('/[^\d]/', '', str_replace(
            ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'],
            ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'],
            $priceStr
        ));
        if ($basePrice === 0) {
            $basePrice = 7800000;
        }

        $extraCompanies = (int) ($validated['extra_companies'] ?? 0);
        $extraUsers = (int) ($validated['extra_users'] ?? 0);

        $extraCompaniesCost = $extraCompanies * 1500000;
        $extraUsersCost = $extraUsers * 1200000;
        $totalPrice = $basePrice + $extraCompaniesCost + $extraUsersCost;

        $orderReference = 'DK-ORD-'.date('Ymd').'-'.strtoupper(substr(md5(uniqid()), 0, 6));

        // Persist order to database for portal admin management
        try {
            PortalOrder::create([
                'order_reference' => $orderReference,
                'plan' => $validated['plan'],
                'customer_name' => $validated['customer_name'],
                'phone' => $validated['phone'],
                'company_name' => $validated['company_name'] ?? null,
                'hardware_fingerprint' => $validated['hardware_fingerprint'] ?? null,
                'extra_companies' => $extraCompanies,
                'extra_users' => $extraUsers,
                'total_price' => $totalPrice,
                'status' => 'pending',
            ]);
        } catch (\Throwable $e) {
            Log::warning('Failed to persist portal order: '.$e->getMessage());
        }

        return response()->json([
            'success' => true,
            'order_reference' => $orderReference,
            'plan_title' => $selectedPlan['name'] ?? $selectedPlan['title'] ?? $validated['plan'],
            'total_price_irr' => $totalPrice,
            'total_price_formatted' => number_format($totalPrice).' تومان',
            'payment_url' => route('order.pay', ['orderReference' => $orderReference]),
            'message' => 'سفارش لایسنس شما با موفقیت ثبت شد. می‌توانید همین الان به صورت آنلاین پرداخت کنید یا منتظر تماس کارشناسان نپتون بمانید.',
        ]);
    }

    /**
     * Initiate Zarinpal payment for a registered portal order.
     */
    public function payOrder(string $orderReference): View|RedirectResponse
    {
        $order = PortalOrder::where('order_reference', $orderReference)->firstOrFail();

        if (in_array($order->status, ['paid', 'completed'], true)) {
            return view('portal.order-result', [
                'order' => $order,
                'success' => true,
                'title' => 'سفارش قبلاً پرداخت شده است',
                'message' => 'پرداخت این سفارش با موفقیت ثبت شده است.',
            ]);
        }

        $merchantId = trim((string) config('services.zarinpal.merchant_id'));
        if ($merchantId === '' || str_starts_with($merchantId, 'xxxx')) {
            return view('portal.order-result', [
                'order' => $order,
                'success' => false,
                'pendingGateway' => true,
                'title' => 'درگاه پرداخت آنلاین در حال فعال‌سازی است',
                'message' => 'سفارش شما ثبت شده است، اما شناسه درگاه زرین‌پال (ZARINPAL_MERCHANT_ID) هنوز روی سرور تنظیم نشده است. همکاران ما با شماره شما تماس می‌گیرند.',
            ]);
        }

        $isSandbox = (bool) config('services.zarinpal.sandbox', true);
        $currency = config('services.zarinpal.currency', 'IRT');
        $amount = $currency === 'IRR' ? ((int) $order->total_price * 10) : (int) $order->total_price;

        $requestUrl = $isSandbox
            ? 'https://sandbox.zarinpal.com/pg/v4/payment/request.json'
            : 'https://payment.zarinpal.com/pg/v4/payment/request.json';
        $startPayUrl = $isSandbox
            ? 'https://sandbox.zarinpal.com/pg/StartPay/'
            : 'https://payment.zarinpal.com/pg/StartPay/';

        try {
            $response = Http::timeout(12)->post($requestUrl, [
                'merchant_id' => $merchantId,
                'amount' => $amount,
                'currency' => $currency,
                'description' => 'خرید لایسنس '.$order->plan_label.' - '.$order->order_reference,
                'callback_url' => route('order.callback', ['orderReference' => $order->order_reference]),
                'metadata' => [
                    'mobile' => $order->phone,
                    'order_id' => $order->order_reference,
                ],
            ]);

            $json = $response->json();
            $code = $json['data']['code'] ?? null;
            $authority = $json['data']['authority'] ?? null;

            if ($code === 100 && $authority) {
                $order->update([
                    'payment_method' => 'zarinpal',
                    'payment_reference' => $authority,
                ]);

                return redirect()->away($startPayUrl.$authority);
            }

            $errMsg = $json['errors']['message'] ?? 'خطا در اتصال به درگاه زرین‌پال (کد: '.($code ?? 'نامشخص').')';
        } catch (\Throwable $e) {
            Log::warning('Zarinpal portal request failed: '.$e->getMessage());
            $errMsg = 'خطای موقت در ارتباط با سرور زرین‌پال. لطفاً دقایقی دیگر دوباره تلاش کنید.';
        }

        return view('portal.order-result', [
            'order' => $order,
            'success' => false,
            'title' => 'خطا در اتصال به درگاه پرداخت',
            'message' => $errMsg,
        ]);
    }

    /**
     * Handle Zarinpal callback verification for a portal order.
     */
    public function orderCallback(Request $request, string $orderReference): View
    {
        $order = PortalOrder::where('order_reference', $orderReference)->firstOrFail();

        if (in_array($order->status, ['paid', 'completed'], true)) {
            return view('portal.order-result', [
                'order' => $order,
                'success' => true,
                'title' => 'پرداخت با موفقیت تأیید شده است',
                'message' => 'سفارش شما قبلاً پرداخت و ثبت نهایی شده است.',
            ]);
        }

        $status = $request->query('Status');
        $storedAuthority = trim((string) $order->payment_reference);
        $providedAuthority = trim((string) $request->query('Authority', ''));
        $merchantId = trim((string) config('services.zarinpal.merchant_id'));

        if ($status !== 'OK' || $storedAuthority === '' || $providedAuthority === '' || ! hash_equals($storedAuthority, $providedAuthority) || $merchantId === '') {
            return view('portal.order-result', [
                'order' => $order,
                'success' => false,
                'title' => 'پرداخت لغو شد یا ناموفق بود',
                'message' => 'تراکنش توسط کاربر لغو شد یا شناسه پرداخت با سفارش مطابقت ندارد. می‌توانید دوباره برای پرداخت اقدام کنید.',
            ]);
        }
        $authority = $storedAuthority;

        $isSandbox = (bool) config('services.zarinpal.sandbox', true);
        $currency = config('services.zarinpal.currency', 'IRT');
        $amount = $currency === 'IRR' ? ((int) $order->total_price * 10) : (int) $order->total_price;
        $verifyUrl = $isSandbox
            ? 'https://sandbox.zarinpal.com/pg/v4/payment/verify.json'
            : 'https://payment.zarinpal.com/pg/v4/payment/verify.json';

        try {
            $response = Http::timeout(12)->post($verifyUrl, [
                'merchant_id' => $merchantId,
                'amount' => $amount,
                'authority' => $authority,
            ]);

            $json = $response->json();
            $code = $json['data']['code'] ?? null;
            $refId = $json['data']['ref_id'] ?? null;

            if (in_array($code, [100, 101], true)) {
                DB::transaction(function () use ($order, $refId) {
                    $locked = PortalOrder::whereKey($order->id)->lockForUpdate()->first();
                    if ($locked && ! in_array($locked->status, ['paid', 'completed'], true)) {
                        $locked->update([
                            'status' => 'paid',
                            'payment_method' => 'zarinpal',
                            'payment_reference' => (string) $refId,
                        ]);
                    }
                });
                $order->refresh();

                return view('portal.order-result', [
                    'order' => $order,
                    'success' => true,
                    'title' => 'پرداخت با موفقیت انجام شد',
                    'message' => 'سفارش شما با موفقیت پرداخت و ثبت نهایی شد. کلید لایسنس و دسترسی برای شما فعال می‌شود.',
                ]);
            }

            $errMsg = $json['errors']['message'] ?? 'تراکنش توسط زرین‌پال تأیید نشد (کد: '.($code ?? 'نامشخص').')';
        } catch (\Throwable $e) {
            Log::warning('Zarinpal portal verify failed: '.$e->getMessage());
            $errMsg = 'خطا در استعلام تاییدیه پرداخت از زرین‌پال. در صورت کسر وجه، تا ۷۲ ساعت به حساب شما بازمی‌گردد.';
        }

        return view('portal.order-result', [
            'order' => $order,
            'success' => false,
            'title' => 'خطا در تأیید پرداخت',
            'message' => $errMsg,
        ]);
    }

    /**
     * Download the standalone Windows Desktop Installer (.exe).
     */
    public function downloadInstaller()
    {
        $githubReleaseUrl = 'https://github.com/hadibehnampour0-sketch/HesaBora/releases/download/v2.6.0/Neptune-ERP-Setup-v2.6.0.exe';

        $filePath = public_path('downloads/Neptune-ERP-Setup-v2.6.0.exe');
        if (! file_exists($filePath)) {
            $backupPath = base_path('build/output/Neptune-ERP-Setup-v2.6.0.exe');
            if (file_exists($backupPath)) {
                $filePath = $backupPath;
            } else {
                return redirect()->away($githubReleaseUrl);
            }
        }

        if (request()->has('cdn') || request()->isSecure()) {
            return redirect()->away($githubReleaseUrl);
        }

        return response()->download(
            $filePath,
            'Neptune-ERP-Setup-v2.6.0.exe',
            ['Content-Type' => 'application/vnd.microsoft.portable-executable']
        );
    }

    /**
     * API Status Endpoint for client POS and LAN devices.
     */
    public function status(): JsonResponse
    {
        $license = $this->licenseService->getActiveLicense();
        $fingerprint = $this->licenseService->generateMachineFingerprint();

        return response()->json([
            'valid' => $license->isValid(),
            'edition' => $license->edition,
            'edition_label' => $license->getEditionLabel(),
            'customer_name' => $license->customer_name,
            'hardware_fingerprint' => $fingerprint,
            'hardware_locked' => ! empty($license->hardware_fingerprint) && $license->hardware_fingerprint !== '*',
            'is_lifetime' => $license->isLifetime(),
            'is_expired' => $license->isExpired(),
            'is_in_grace_period' => $license->isInGracePeriod(),
            'days_remaining' => $license->getDaysRemaining(),
            'expires_at' => $license->expires_at?->toIso8601String(),
            'modules' => $license->modules,
            'max_companies' => $license->max_companies,
            'max_users' => $license->max_users,
            'max_devices' => $license->max_devices,
        ]);
    }
}
