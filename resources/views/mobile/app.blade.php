<!DOCTYPE html>
<html lang="fa" dir="rtl" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="theme-color" content="#0284c7">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <title>نپتون موبایل | داشبورد مدیر و انبارگردانی</title>
    <link rel="manifest" href="/manifest.webmanifest">
    <link rel="icon" type="image/svg+xml" href="/images/neptune-logo.svg">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: Vazirmatn, system-ui, -apple-system, "Segoe UI", Roboto, Tahoma, sans-serif !important; }
    </style>
</head>
<body class="bg-base-200 text-base-content min-h-screen pb-24"
      x-data="neptuneMobileApp()"
      x-init="init()">

    <!-- Mobile Sticky Top Header -->
    <header class="sticky top-0 z-30 bg-[#0b132b] text-white px-4 py-3 shadow-lg border-b border-slate-800">
        <div class="max-w-lg mx-auto flex items-center justify-between gap-2">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-sky-500/20 border border-sky-400/40 p-1.5 flex items-center justify-center">
                    <img src="/images/neptune-logo.svg" alt="Neptune" class="w-full h-full object-contain">
                </div>
                <div>
                    <div class="font-black text-sm leading-tight">نپتون موبایل</div>
                    <div class="text-[10px] text-sky-300 font-medium">{{ optional(auth()->user()->activeCompany)->name ?? 'کسب‌وکار فعال' }}</div>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <span class="badge badge-sm font-bold gap-1"
                      :class="online ? 'badge-success text-white' : 'badge-warning text-slate-900'">
                    <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                    <span x-text="online ? 'آنلاین' : 'آفلاین'"></span>
                </span>
                <a href="{{ route('home') }}" class="btn btn-xs btn-ghost text-slate-300 border border-slate-700 rounded-xl">نسخه وب</a>
            </div>
        </div>
    </header>

    <main class="max-w-lg mx-auto p-4 space-y-4">

        <!-- Install PWA Banner (when available) -->
        <template x-if="installPrompt">
            <div class="rounded-2xl bg-gradient-to-r from-sky-600 to-cyan-600 text-white p-3.5 shadow-md flex items-center justify-between gap-3">
                <div class="text-xs">
                    <div class="font-black">نصب نپتون روی گوشی</div>
                    <div class="text-white/85 text-[11px]">دسترسی سریع مثل اپلیکیشن اندروید حتی در قطعی نت</div>
                </div>
                <button @click="promptInstall()" class="btn btn-xs bg-white text-sky-700 border-0 font-black rounded-xl shrink-0">نصب اپ 📲</button>
            </div>
        </template>

        <!-- Offline Queue Sync Banner -->
        <template x-if="offlineQueue.length > 0">
            <div class="rounded-2xl border border-amber-400/50 bg-amber-50 p-3 flex items-center justify-between gap-2 text-xs text-amber-900">
                <div>
                    <span class="font-black">📦 <span x-text="offlineQueue.length"></span> شمارش انبار در صف آفلاین</span>
                </div>
                <button @click="flushOfflineQueue()" :disabled="!online || syncingQueue" class="btn btn-xs btn-warning font-bold rounded-xl">
                    <span x-text="syncingQueue ? 'در حال ارسال...' : 'ارسال به سرور'"></span>
                </button>
            </div>
        </template>

        <!-- TAB 1: MANAGER LIVE DASHBOARD -->
        <section x-show="activeTab === 'dashboard'" class="space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-black">گزارش زنده مدیریت</h2>
                <button @click="refreshDashboard()" class="btn btn-xs btn-ghost border border-base-300 rounded-xl gap-1">
                    <span>🔄</span>
                    <span x-text="loadingDashboard ? '...' : 'به‌روزرسانی'"></span>
                </button>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div class="rounded-2xl bg-base-100 p-4 border border-base-300 shadow-xs">
                    <div class="text-[11px] text-base-content/60 font-bold">فاکتور فروش امروز</div>
                    <div class="text-2xl font-black text-primary mt-1 font-mono" x-text="metrics.sales_today_count"></div>
                </div>
                <div class="rounded-2xl bg-base-100 p-4 border border-base-300 shadow-xs">
                    <div class="text-[11px] text-base-content/60 font-bold">فروش این ماه</div>
                    <div class="text-2xl font-black text-emerald-600 mt-1 font-mono" x-text="metrics.sales_month_count"></div>
                </div>
                <div class="rounded-2xl bg-base-100 p-4 border border-base-300 shadow-xs">
                    <div class="text-[11px] text-base-content/60 font-bold">کالاهای رو به اتمام</div>
                    <div class="text-2xl font-black text-amber-600 mt-1 font-mono" x-text="metrics.low_stock_count"></div>
                </div>
                <div class="rounded-2xl bg-base-100 p-4 border border-base-300 shadow-xs">
                    <div class="text-[11px] text-base-content/60 font-bold">چک‌های ۷ روز آینده</div>
                    <div class="text-2xl font-black text-rose-600 mt-1 font-mono" x-text="metrics.upcoming_cheques_7d_count"></div>
                </div>
            </div>

            <!-- Plan Quota Card -->
            <template x-if="metrics.quota && (metrics.quota.invoices.limit !== -1 || metrics.quota.products.limit !== -1)">
                <div class="rounded-2xl bg-base-100 p-4 border border-warning/40 space-y-2 text-xs">
                    <div class="flex items-center justify-between font-black">
                        <span>⚡ وضعیت سهمیه پلن رایگان</span>
                        <a href="{{ route('license.index') }}" class="text-primary underline">ارتقا</a>
                    </div>
                    <div class="flex justify-between text-base-content/75">
                        <span>فاکتور ماهانه:</span>
                        <span class="font-mono font-bold" x-text="metrics.quota.invoices.used + ' / ' + metrics.quota.invoices.limit"></span>
                    </div>
                    <div class="flex justify-between text-base-content/75">
                        <span>کالاهای ثبت‌شده:</span>
                        <span class="font-mono font-bold" x-text="metrics.quota.products.used + ' / ' + metrics.quota.products.limit"></span>
                    </div>
                </div>
            </template>
        </section>

        <!-- TAB 2: BARCODE SCANNER & MOBILE STOCKTAKE -->
        <section x-show="activeTab === 'stocktake'" class="space-y-4">
            <h2 class="text-base font-black">انبارگردانی سریع با بارکد دوربین</h2>

            <div class="rounded-2xl bg-base-100 p-4 border border-base-300 shadow-xs space-y-3">
                <div class="flex gap-2">
                    <input type="text" x-model="barcodeInput" @keyup.enter="lookupBarcode()"
                           placeholder="بارکد یا کد کالا را وارد یا اسکن کنید..."
                           class="input input-bordered input-sm flex-1 rounded-xl font-mono text-left" dir="ltr">
                    <button @click="lookupBarcode()" class="btn btn-sm btn-primary rounded-xl font-bold">جستجو</button>
                </div>

                <button @click="toggleCameraScanner()" class="btn btn-sm btn-outline btn-info w-full rounded-xl font-bold gap-2">
                    <span>📷</span>
                    <span x-text="cameraActive ? 'بستن دوربین اسکنر' : 'اسکن بارکد با دوربین گوشی'"></span>
                </button>

                <template x-if="cameraActive">
                    <div class="rounded-xl overflow-hidden bg-black relative">
                        <video x-ref="cameraVideo" class="w-full h-48 object-cover" autoplay playsinline muted></video>
                        <div class="absolute inset-x-6 top-1/2 h-0.5 bg-emerald-400 shadow-[0_0_8px_#10b981]"></div>
                    </div>
                </template>

                <template x-if="lookupError">
                    <div class="alert alert-error text-xs py-2 rounded-xl" x-text="lookupError"></div>
                </template>
            </div>

            <!-- Selected Product Stocktake Form -->
            <template x-if="scannedProduct">
                <div class="rounded-2xl bg-base-100 p-4 border border-primary/30 shadow-sm space-y-3">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <div class="font-black text-sm" x-text="scannedProduct.name"></div>
                            <div class="text-[11px] text-base-content/60 font-mono" x-text="'کد: ' + scannedProduct.code + (scannedProduct.barcode ? ' | بارکد: ' + scannedProduct.barcode : '')"></div>
                        </div>
                        <span class="badge badge-primary badge-sm font-mono" x-text="'کل فعلی: ' + scannedProduct.total_quantity"></span>
                    </div>

                    <div class="space-y-2 text-xs">
                        <label class="block font-bold">انتخاب انبار:</label>
                        <select x-model="selectedWarehouseId" class="select select-bordered select-sm w-full rounded-xl">
                            <template x-for="w in metrics.warehouses" :key="w.id">
                                <option :value="w.id" x-text="w.name"></option>
                            </template>
                        </select>

                        <label class="block font-bold pt-1">تعداد شمارش واقعی در قفسه:</label>
                        <input type="number" step="0.01" min="0" x-model="countedQty"
                               class="input input-bordered input-sm w-full rounded-xl font-mono text-lg font-black text-center">
                    </div>

                    <button @click="submitStocktake()" :disabled="submittingStocktake" class="btn btn-success btn-sm w-full text-white rounded-xl font-black">
                        <span x-text="submittingStocktake ? 'در حال ثبت...' : (online ? 'ثبت شمارش و همگام‌سازی ✅' : 'ذخیره در صف آفلاین 📦')"></span>
                    </button>

                    <template x-if="stocktakeResult">
                        <div class="rounded-xl bg-emerald-50 border border-emerald-200 p-3 text-xs text-emerald-900 space-y-1">
                            <div class="font-black" x-text="stocktakeResult.message"></div>
                            <div class="font-mono">
                                موجودی سیستم: <strong x-text="stocktakeResult.system_quantity"></strong> |
                                شمارش: <strong x-text="stocktakeResult.counted_quantity"></strong> |
                                مغایرت: <strong x-text="stocktakeResult.variance"></strong>
                            </div>
                        </div>
                    </template>
                </div>
            </template>
        </section>

        <!-- TAB 3: QUICK LINKS & SYNC TOOLS -->
        <section x-show="activeTab === 'tools'" class="space-y-3">
            <h2 class="text-base font-black">ابزارهای سریع موبایل</h2>
            <div class="grid grid-cols-1 gap-2.5 text-xs">
                <a href="{{ route('invoices.create', ['invoice_type' => 'sell']) }}" class="p-3.5 rounded-2xl bg-base-100 border border-base-300 flex items-center justify-between font-bold">
                    <span>🧾 صدور فاکتور فروش جدید</span>
                    <span>←</span>
                </a>
                <a href="{{ route('pos.terminal') }}" class="p-3.5 rounded-2xl bg-base-100 border border-base-300 flex items-center justify-between font-bold">
                    <span>🛒 صندوق فروشگاهی سریع (POS)</span>
                    <span>←</span>
                </a>
                <a href="{{ route('sync-conflicts.index') }}" class="p-3.5 rounded-2xl bg-base-100 border border-base-300 flex items-center justify-between font-bold">
                    <span>🔄 مدیریت تعارضات سینک شعب</span>
                    <span>←</span>
                </a>
                <a href="{{ route('license.index') }}" class="p-3.5 rounded-2xl bg-base-100 border border-base-300 flex items-center justify-between font-bold">
                    <span>⚡ مدیریت اشتراک و لایسنس</span>
                    <span>←</span>
                </a>
            </div>
        </section>
    </main>

    <!-- Bottom Mobile Navigation Bar -->
    <nav class="fixed bottom-0 inset-x-0 z-30 bg-base-100 border-t border-base-300 px-4 py-2 shadow-2xl">
        <div class="max-w-lg mx-auto grid grid-cols-3 gap-2 text-center text-[11px] font-bold">
            <button @click="activeTab = 'dashboard'" class="py-1.5 rounded-xl flex flex-col items-center gap-0.5"
                    :class="activeTab === 'dashboard' ? 'bg-primary/10 text-primary' : 'text-base-content/60'">
                <span class="text-base">📊</span>
                <span>گزارش مدیر</span>
            </button>
            <button @click="activeTab = 'stocktake'" class="py-1.5 rounded-xl flex flex-col items-center gap-0.5"
                    :class="activeTab === 'stocktake' ? 'bg-primary/10 text-primary' : 'text-base-content/60'">
                <span class="text-base">📷</span>
                <span>انبارگردانی</span>
            </button>
            <button @click="activeTab = 'tools'" class="py-1.5 rounded-xl flex flex-col items-center gap-0.5"
                    :class="activeTab === 'tools' ? 'bg-primary/10 text-primary' : 'text-base-content/60'">
                <span class="text-base">⚡</span>
                <span>دسترسی سریع</span>
            </button>
        </div>
    </nav>

    <script>
        function neptuneMobileApp() {
            return {
                activeTab: 'dashboard',
                online: navigator.onLine,
                loadingDashboard: false,
                metrics: @json($initialMetrics),
                barcodeInput: '',
                lookupError: '',
                scannedProduct: null,
                selectedWarehouseId: {{ $initialMetrics['warehouses']->first()->id ?? 'null' }},
                countedQty: 0,
                submittingStocktake: false,
                stocktakeResult: null,
                cameraActive: false,
                cameraStream: null,
                installPrompt: null,
                offlineQueue: [],
                syncingQueue: false,

                init() {
                    window.addEventListener('online', () => {
                        this.online = true;
                        this.flushOfflineQueue();
                    });
                    window.addEventListener('offline', () => { this.online = false; });

                    window.addEventListener('beforeinstallprompt', (e) => {
                        e.preventDefault();
                        this.installPrompt = e;
                    });

                    try {
                        this.offlineQueue = JSON.parse(localStorage.getItem('neptune_mobile_stocktake_queue') || '[]');
                    } catch (e) { this.offlineQueue = []; }

                    if ('serviceWorker' in navigator) {
                        navigator.serviceWorker.register('/sw.js').catch(() => {});
                    }
                },

                async promptInstall() {
                    if (!this.installPrompt) return;
                    this.installPrompt.prompt();
                    await this.installPrompt.userChoice;
                    this.installPrompt = null;
                },

                async refreshDashboard() {
                    this.loadingDashboard = true;
                    try {
                        const res = await fetch('{{ route('mobile.dashboard-data') }}', { headers: { 'Accept': 'application/json' } });
                        const json = await res.json();
                        if (res.ok && json.success) {
                            this.metrics = json.data;
                        }
                    } finally {
                        this.loadingDashboard = false;
                    }
                },

                async lookupBarcode() {
                    const code = (this.barcodeInput || '').trim();
                    if (!code) return;
                    this.lookupError = '';
                    this.stocktakeResult = null;
                    try {
                        const res = await fetch('/mobile/pwa/barcode/' + encodeURIComponent(code), { headers: { 'Accept': 'application/json' } });
                        const json = await res.json();
                        if (res.ok && json.success) {
                            this.scannedProduct = json.data;
                            this.countedQty = json.data.total_quantity;
                        } else {
                            this.scannedProduct = null;
                            this.lookupError = json.message || 'کالایی یافت نشد.';
                        }
                    } catch (e) {
                        this.lookupError = 'خطا در ارتباط با سرور.';
                    }
                },

                async toggleCameraScanner() {
                    if (this.cameraActive) {
                        this.stopCamera();
                        return;
                    }
                    if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                        this.lookupError = 'مرورگر این دستگاه از دسترسی به دوربین پشتیبانی نمی‌کند.';
                        return;
                    }
                    try {
                        this.cameraStream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'environment' } });
                        this.cameraActive = true;
                        this.$nextTick(() => {
                            if (this.$refs.cameraVideo) {
                                this.$refs.cameraVideo.srcObject = this.cameraStream;
                            }
                            if ('BarcodeDetector' in window) {
                                const detector = new BarcodeDetector({ formats: ['ean_13', 'ean_8', 'code_128', 'qr_code'] });
                                const scanFrame = async () => {
                                    if (!this.cameraActive || !this.$refs.cameraVideo) return;
                                    try {
                                        const codes = await detector.detect(this.$refs.cameraVideo);
                                        if (codes.length > 0) {
                                            this.barcodeInput = codes[0].rawValue;
                                            this.stopCamera();
                                            this.lookupBarcode();
                                            return;
                                        }
                                    } catch (e) {}
                                    if (this.cameraActive) requestAnimationFrame(scanFrame);
                                };
                                requestAnimationFrame(scanFrame);
                            }
                        });
                    } catch (e) {
                        this.lookupError = 'دسترسی به دوربین تایید نشد.';
                    }
                },

                stopCamera() {
                    this.cameraActive = false;
                    if (this.cameraStream) {
                        this.cameraStream.getTracks().forEach(t => t.stop());
                        this.cameraStream = null;
                    }
                },

                async submitStocktake() {
                    if (!this.scannedProduct || !this.selectedWarehouseId) return;
                    const payload = {
                        product_id: this.scannedProduct.id,
                        warehouse_id: this.selectedWarehouseId,
                        counted_quantity: parseFloat(this.countedQty) || 0,
                    };

                    if (!this.online) {
                        this.offlineQueue.push(payload);
                        localStorage.setItem('neptune_mobile_stocktake_queue', JSON.stringify(this.offlineQueue));
                        this.stocktakeResult = {
                            message: 'در صف آفلاین ذخیره شد و با وصل شدن اینترنت ارسال می‌شود.',
                            system_quantity: this.scannedProduct.total_quantity,
                            counted_quantity: payload.counted_quantity,
                            variance: payload.counted_quantity - this.scannedProduct.total_quantity,
                        };
                        return;
                    }

                    this.submittingStocktake = true;
                    try {
                        const res = await fetch('{{ route('mobile.stocktake') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json',
                            },
                            body: JSON.stringify(payload),
                        });
                        const json = await res.json();
                        if (res.ok && json.success) {
                            this.stocktakeResult = Object.assign({ message: json.message }, json.data);
                            this.scannedProduct.total_quantity = json.data.total_company_quantity;
                        } else {
                            this.lookupError = json.message || 'خطا در ثبت شمارش.';
                        }
                    } finally {
                        this.submittingStocktake = false;
                    }
                },

                async flushOfflineQueue() {
                    if (!this.online || this.offlineQueue.length === 0) return;
                    this.syncingQueue = true;
                    const remaining = [];
                    for (const item of this.offlineQueue) {
                        try {
                            const res = await fetch('{{ route('mobile.stocktake') }}', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                    'Accept': 'application/json',
                                },
                                body: JSON.stringify(item),
                            });
                            if (!res.ok) remaining.push(item);
                        } catch (e) {
                            remaining.push(item);
                        }
                    }
                    this.offlineQueue = remaining;
                    localStorage.setItem('neptune_mobile_stocktake_queue', JSON.stringify(this.offlineQueue));
                    this.syncingQueue = false;
                    this.refreshDashboard();
                }
            };
        }
    </script>
</body>
</html>
