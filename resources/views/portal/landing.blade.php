<!DOCTYPE html>
<html lang="fa" dir="rtl" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نپتون ERP | نرم‌افزار جامع حسابداری، انبار، پخش و سامانه مودیان</title>
    <meta name="description" content="نپتون ERP؛ سیستم‌عامل مالی و حسابداری نسل جدید برای اصناف، بازرگانی و کارخانه‌ها. شروع رایگان آنلاین بدون نیاز به نصب + نسخه دسکتاپ ویندوز آفلاین‌اول، اتصال مستقیم به سامانه مودیان در پلن‌های تجاری، اپ موبایل انبارگردانی PWA و کوپایلوت هوش مصنوعی.">
    <link rel="canonical" href="{{ url('/') }}">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="fa_IR">
    <meta property="og:site_name" content="نپتون ERP">
    <meta property="og:title" content="نپتون ERP | نرم‌افزار جامع حسابداری، انبار و سامانه مودیان">
    <meta property="og:description" content="شروع رایگان آنلاین بدون نصب یا استفاده آفلاین روی ویندوز با سینک خودکار. حسابداری دوبل، چک صیادی، انبارگردانی موبایلی و سامانه مودیان با به‌روزرسانی مستمر در پلن‌های تجاری.">
    <meta property="og:url" content="{{ url('/') }}">
    <meta property="og:image" content="{{ asset('images/tour/01_dashboard.png') }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="نپتون ERP | نرم‌افزار حسابداری، انبار و سامانه مودیان">
    <meta name="twitter:description" content="شروع رایگان آنلاین + نسخه ویندوز آفلاین‌اول و ماژول تجاری سامانه مودیان با آپدیت مستمر.">
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/neptune-logo.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @php
        $jsonLd = [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'Organization',
                    'name' => 'نپتون ERP',
                    'url' => url('/'),
                    'logo' => asset('images/neptune-logo.svg'),
                    'contactPoint' => [
                        '@type' => 'ContactPoint',
                        'telephone' => '+98-21-88884422',
                        'contactType' => 'sales',
                        'availableLanguage' => 'Persian',
                    ],
                ],
                [
                    '@type' => 'SoftwareApplication',
                    'name' => 'نپتون ERP',
                    'applicationCategory' => 'BusinessApplication',
                    'operatingSystem' => 'Web, Windows, Android PWA',
                    'url' => url('/'),
                    'offers' => [
                        '@type' => 'AggregateOffer',
                        'lowPrice' => '0',
                        'highPrice' => '80000000',
                        'priceCurrency' => 'IRR',
                    ],
                ],
                [
                    '@type' => 'FAQPage',
                    'mainEntity' => [
                        [
                            '@type' => 'Question',
                            'name' => 'آیا برای استفاده از نپتون باید حتماً نرم‌افزار را نصب کنیم؟',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => 'خیر. می‌توانید با یک ثبت‌نام رایگان همین الان به‌صورت ۱۰۰٪ آنلاین از مرورگر یا موبایل استفاده کنید و هر زمان خواستید نسخه دسکتاپ ویندوز را با قابلیت سینک خودکار نصب نمایید.',
                            ],
                        ],
                        [
                            '@type' => 'Question',
                            'name' => 'آیا ارسال فاکتور به سامانه مودیان در نسخه رایگان فعال است یا در پلن‌های پولی؟',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => 'ماژول سامانه مودیان به دلیل نیاز به به‌روزرسانی مستمر قوانین مالیاتی و پایانه، در پلن‌های تجاری پولی نپتون (از نسخه برنزی به بالا) به‌صورت مستقیم و بدون نیاز به شرکت معتمد ارائه می‌شود.',
                            ],
                        ],
                        [
                            '@type' => 'Question',
                            'name' => 'آیا امکان انتقال اطلاعات از نرم‌افزارهای هلو، سپیدار و اکسل وجود دارد؟',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => 'بله. ابزارهای ورود مستقیم اطلاعات از هلو، سپیدار، پارسیان و فایل‌های اکسل و CSV درون نپتون تعبیه شده است.',
                            ],
                        ],
                    ],
                ],
            ],
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($jsonLd, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>

    <style>
        html { scroll-behavior: smooth; }
        body { font-family: Vazirmatn, system-ui, -apple-system, "Segoe UI", Roboto, Tahoma, sans-serif !important; }
        .hero-grid-bg {
            background-image:
                radial-gradient(circle at 18% 20%, rgba(225, 29, 72, 0.10), transparent 42%),
                radial-gradient(circle at 82% 15%, rgba(245, 158, 11, 0.10), transparent 38%),
                linear-gradient(to bottom, rgba(248, 250, 252, 0.9), rgba(255, 255, 255, 1));
        }
    </style>
</head>
<body class="bg-white text-slate-800 antialiased selection:bg-rose-600 selection:text-white"
      x-data="{
          mobileMenu: false,
          trialModalOpen: false,
          orderModalOpen: false,
          selectedPlan: 'professional',
          trialForm: { customer_name: '', phone: '', business_type: 'فروشگاهی و اصناف' },
          trialResult: null,
          trialLoading: false,
          trialError: null,
          orderForm: { plan: 'professional', customer_name: '', phone: '', company_name: '', extra_companies: 0, extra_users: 0 },
          orderResult: null,
          orderLoading: false,
          orderError: null,
          activeTour: 'dashboard',
          openFaq: 0,
          tourItems: {
              dashboard: {
                  title: 'پیشخوان مدیریتی ۳۶۰ درجه و KPIهای لحظه‌ای',
                  desc: 'رصد لحظه‌ای فروش روز، نقدینگی بانک‌ها، چک‌های در جریان و سود و زیان خالص در یک نگاه.',
                  img: '{{ asset('images/tour/01_dashboard.png') }}',
                  tag: 'نمای کلی مدیریت'
              },
              tax: {
                  title: 'سامانه مودیان و کارپوشه مالیاتی مستقیم',
                  desc: 'ارسال مستقیم فاکتور الکترونیک با کلید CSR اختصاصی، استعلام آنی وضعیت و اصلاح/ابطال بدون واسطه.',
                  img: '{{ asset('images/tour/16_tax_center.png') }}',
                  tag: '۱۰۰٪ رایگان و مستقیم'
              },
              pos: {
                  title: 'صندوق فروشگاهی لمسی، بارکد و کارتخوان پوز',
                  desc: 'صدور فاکتور سریع در کمتر از ۳ ثانیه با پشتیبانی کامل از ترازو، بارکدخوان و پوز بانکی.',
                  img: '{{ asset('images/tour/05_pos_terminal.png') }}',
                  tag: 'سرعت صندوق'
              },
              cheques: {
                  title: 'خزانه‌داری، چک‌های صیادی و مغایرت بانکی',
                  desc: 'مدیریت کامل چرخه چک (ثبت، واگذاری، وصول، برگشت، ضمانت) و هشدار سررسید چک‌ها.',
                  img: '{{ asset('images/tour/08_treasury_cheques.png') }}',
                  tag: 'کنترل خزانه'
              },
              inventory: {
                  title: 'انبارداری چندانباره، کاردکس و بهای تمام‌شده',
                  desc: 'حواله بین انبارها، انبارگردانی موبایلی PWA و محاسبه دقیق بهای تمام‌شده و سود واقعی کالا.',
                  img: '{{ asset('images/tour/10_products_inventory.png') }}',
                  tag: 'کنترل موجودی'
              },
              copilot: {
                  title: 'کوپایلوت هوشمند مالی (AI Financial Copilot)',
                  desc: 'پیش‌بینی کسری نقدینگی، تحلیل رفتار خرید مشتریان و کشف نشتی‌های مالی و انبار.',
                  img: '{{ asset('images/tour/02_copilot.png') }}',
                  tag: 'هوش مصنوعی'
              }
          },
          submitTrial() {
              this.trialLoading = true;
              this.trialError = null;
              fetch('{{ route('trial.request') }}', {
                  method: 'POST',
                  headers: {
                      'Content-Type': 'application/json',
                      'X-CSRF-TOKEN': '{{ csrf_token() }}',
                      'Accept': 'application/json'
                  },
                  body: JSON.stringify(this.trialForm)
              })
              .then(r => r.json())
              .then(data => {
                  this.trialLoading = false;
                  if (data.success) {
                      this.trialResult = data;
                  } else {
                      this.trialError = data.message || 'خطا در صدور لایسنس آزمایشی.';
                  }
              })
              .catch(() => {
                  this.trialLoading = false;
                  this.trialError = 'ارتباط با سرور برقرار نشد.';
              });
          },
          openOrder(planKey) {
              this.selectedPlan = planKey;
              this.orderForm.plan = planKey;
              this.orderResult = null;
              this.orderError = null;
              this.orderModalOpen = true;
          },
          submitOrder() {
              this.orderLoading = true;
              this.orderError = null;
              this.orderForm.plan = this.selectedPlan;
              fetch('{{ route('order.submit') }}', {
                  method: 'POST',
                  headers: {
                      'Content-Type': 'application/json',
                      'X-CSRF-TOKEN': '{{ csrf_token() }}',
                      'Accept': 'application/json'
                  },
                  body: JSON.stringify(this.orderForm)
              })
              .then(r => r.json())
              .then(data => {
                  this.orderLoading = false;
                  if (data.success) {
                      this.orderResult = data;
                  } else {
                      this.orderError = data.message || 'لطفاً فیلدهای الزامی را بررسی کنید.';
                  }
              })
              .catch(() => {
                  this.orderLoading = false;
                  this.orderError = 'خطا در ارتباط با سرور.';
              });
          }
      }">

    <!-- Top Announcement Bar -->
    <div class="bg-slate-950 text-white text-xs py-2.5 px-4 border-b border-slate-800">
        <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-2">
            <div class="flex items-center gap-3 font-medium">
                <span class="inline-flex items-center gap-1.5 text-emerald-400 font-bold">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    نسخه ۲.۶ نپتون آنلاین شد
                </span>
                <span class="text-slate-600 hidden sm:inline">|</span>
                <span class="text-slate-300 hidden sm:inline">شروع رایگان آنلاین بدون نصب + ماژول حرفه‌ای سامانه مودیان با آپدیت مستمر</span>
            </div>
            <div class="flex items-center gap-4 text-[11px]">
                <a href="{{ route('tour') }}" class="text-amber-300 hover:text-amber-200 font-semibold transition">تور تصویری کامل</a>
                <a href="{{ route('download.installer') }}" class="text-slate-300 hover:text-white font-semibold transition">دانلود نسخه ویندوز</a>
            </div>
        </div>
    </div>

    <!-- Sticky Navbar -->
    <header class="sticky top-0 z-40 bg-white/85 backdrop-blur-lg border-b border-slate-200/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
            <a href="{{ url('/') }}" class="flex items-center gap-3 shrink-0">
                <img src="{{ asset('images/neptune-logo.svg') }}" alt="نپتون ERP" class="w-9 h-9">
                <div>
                    <div class="font-black text-base tracking-tight text-slate-900">نپتون <span class="text-rose-600">ERP</span></div>
                    <div class="text-[10px] font-semibold text-slate-500">حسابداری، انبار و مودیان</div>
                </div>
            </a>

            <nav class="hidden lg:flex items-center gap-7 text-sm font-semibold text-slate-600">
                <a href="#features" class="hover:text-rose-600 transition">امکانات کلیدی</a>
                <a href="#tour" class="hover:text-rose-600 transition">تور محیط نرم‌افزار</a>
                <a href="#industries" class="hover:text-rose-600 transition">اصناف و صنایع</a>
                <a href="#pricing" class="hover:text-rose-600 transition">تعرفه‌ها</a>
                <a href="#faq" class="hover:text-rose-600 transition">سوالات متداول</a>
            </nav>

            <div class="hidden sm:flex items-center gap-2.5">
                <a href="{{ route('login') }}" class="btn btn-ghost btn-sm rounded-xl font-bold text-slate-700">
                    ورود به پنل
                </a>
                <a href="{{ route('register') }}" class="btn btn-sm bg-rose-600 hover:bg-rose-700 border-0 text-white rounded-xl font-bold px-4 shadow-sm shadow-rose-600/20">
                    شروع رایگان آنلاین
                </a>
            </div>

            <button @click="mobileMenu = !mobileMenu" class="lg:hidden btn btn-ghost btn-sm btn-square" aria-label="منو">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>

        <!-- Mobile Menu -->
        <div x-show="mobileMenu" x-cloak class="lg:hidden border-t border-slate-200 bg-white px-4 py-4 space-y-3 text-sm font-semibold">
            <a @click="mobileMenu = false" href="#features" class="block py-1.5 text-slate-700">امکانات کلیدی</a>
            <a @click="mobileMenu = false" href="#tour" class="block py-1.5 text-slate-700">تور محیط نرم‌افزار</a>
            <a @click="mobileMenu = false" href="#industries" class="block py-1.5 text-slate-700">اصناف و صنایع</a>
            <a @click="mobileMenu = false" href="#pricing" class="block py-1.5 text-slate-700">تعرفه‌ها</a>
            <a @click="mobileMenu = false" href="#faq" class="block py-1.5 text-slate-700">سوالات متداول</a>
            <div class="pt-2 flex gap-2 border-t border-slate-100">
                <a href="{{ route('login') }}" class="btn btn-outline btn-sm flex-1 rounded-xl">ورود</a>
                <a href="{{ route('register') }}" class="btn btn-sm bg-rose-600 text-white border-0 flex-1 rounded-xl">شروع رایگان</a>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero-grid-bg pt-12 pb-16 sm:pt-16 sm:pb-24 border-b border-slate-200/70 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 grid lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-6 space-y-6">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-rose-50 border border-rose-200 text-rose-700 text-xs font-bold">
                    <span>⚡</span>
                    <span>حسابداری آنلاین ابری + دسکتاپ آفلاین‌اول با سینک دوطرفه</span>
                </div>

                <h1 class="text-3xl sm:text-4xl lg:text-[42px] font-black text-slate-900 leading-[1.35]">
                    حسابداری، انبار و سامانه مودیان؛
                    <span class="text-rose-600">بدون پیچیدگی</span>
                    و آماده رشد کسب‌وکار شما
                </h1>

                <p class="text-base sm:text-lg text-slate-600 leading-relaxed">
                    همین الان <strong>رایگان و آنلاین</strong> بدون نیاز به نصب هیچ برنامه‌ای حسابداری را شروع کنید؛ فاکتور و انبار را مدیریت کنید، با موبایل انبارگردانی کنید و با ارتقا به پلن‌های تجاری، از اتصال مستقیم به سامانه مودیان با آپدیت مستمر بهره‌مند شوید.
                </p>

                <div class="flex flex-wrap items-center gap-3 pt-1">
                    <a href="{{ route('register') }}" class="btn bg-rose-600 hover:bg-rose-700 border-0 text-white rounded-2xl px-6 h-12 font-extrabold text-sm shadow-lg shadow-rose-600/25">
                        شروع رایگان آنلاین (۵۰ فاکتور ماهانه)
                    </a>
                    <button @click="openOrder('professional')" class="btn btn-outline border-slate-300 hover:border-slate-900 hover:bg-slate-900 hover:text-white rounded-2xl px-5 h-12 font-bold text-sm">
                        خرید آنلاین لایسنس
                    </button>
                    <button @click="trialModalOpen = true" class="btn btn-ghost text-slate-700 hover:text-rose-600 rounded-2xl h-12 font-bold text-sm">
                        نسخه آزمایشی ۱۴ روزه ←
                    </button>
                </div>

                <div class="grid grid-cols-3 gap-4 pt-4 border-t border-slate-200/80 text-xs">
                    <div>
                        <div class="font-black text-slate-900 text-base">مودیان مستقیم</div>
                        <div class="text-slate-500 mt-0.5">آپدیت مستمر در پلن‌های تجاری</div>
                    </div>
                    <div>
                        <div class="font-black text-slate-900 text-base">آفلاین + ابری</div>
                        <div class="text-slate-500 mt-0.5">وب، ویندوز و اپ موبایل PWA</div>
                    </div>
                    <div>
                        <div class="font-black text-slate-900 text-base">مهاجرت ۱ دقیقه‌ای</div>
                        <div class="text-slate-500 mt-0.5">ایمپورت از هلو، سپیدار و اکسل</div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-6">
                <div class="relative rounded-3xl bg-slate-900 p-2.5 shadow-2xl border border-slate-800">
                    <div class="flex items-center justify-between px-3 py-2 border-b border-slate-800 text-[11px] text-slate-400">
                        <div class="flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span>
                            <span class="w-2.5 h-2.5 rounded-full bg-amber-400"></span>
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                        </div>
                        <span class="font-mono text-slate-400">neptuneerp.ir/dashboard</span>
                    </div>
                    <img src="{{ asset('images/tour/01_dashboard.png') }}"
                         alt="پیشخوان مدیریتی نرم‌افزار حسابداری نپتون ERP"
                         class="w-full rounded-2xl border border-slate-800 object-cover">
                    <div class="hidden sm:flex items-center justify-between gap-4 mt-2.5 px-3 py-2 rounded-2xl bg-slate-800/80 text-xs text-slate-200">
                        <span>🛡️ حسابداری دوبل قفل‌شده + سند معکوس حسابرسی‌محور</span>
                        <a href="{{ route('tour') }}" class="text-amber-300 hover:underline font-bold shrink-0">مشاهده ۲۵ تصویر محیط برنامه</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Core Features -->
    <section id="features" class="py-16 sm:py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <div class="max-w-2xl mb-12">
                <span class="text-xs font-extrabold text-rose-600 uppercase tracking-wider">امکانات یکپارچه</span>
                <h2 class="text-2xl sm:text-3xl font-black text-slate-900 mt-2">هر آنچه یک کسب‌وکار واقعی برای کنترل پول و کالا نیاز دارد</h2>
                <p class="text-sm sm:text-base text-slate-600 mt-3">طراحی‌شده برای انضباط واقعی حسابداری ایران، بدون قفل کردن امکانات حیاتی در پلن‌های گران.</p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="p-6 rounded-3xl border border-slate-200 bg-slate-50/60 hover:border-rose-300 hover:bg-white hover:shadow-lg transition space-y-3">
                    <div class="w-11 h-11 rounded-2xl bg-rose-100 text-rose-700 flex items-center justify-center text-xl font-bold">🏛️</div>
                    <h3 class="text-lg font-extrabold text-slate-900">سامانه مودیان مستقیم (آپدیت مستمر)</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">ارسال آنی صورتحساب الکترونیکی با کلید اختصاصی CSR بدون واسطه شرکت معتمد، همراه با پشتیبانی و به‌روزرسانی مداوم قوانین در پلن‌های تجاری.</p>
                </div>

                <div class="p-6 rounded-3xl border border-slate-200 bg-slate-50/60 hover:border-rose-300 hover:bg-white hover:shadow-lg transition space-y-3">
                    <div class="w-11 h-11 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-xl font-bold">🔄</div>
                    <h3 class="text-lg font-extrabold text-slate-900">آنلاین شروع کن، آفلاین هم داشته باش</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">ثبت‌نام سریع در نسخه ابری برای شروع فوری، همراه با همگام‌سازی یکپارچه با نسخه دسکتاپ ویندوز و موبایل.</p>
                </div>

                <div class="p-6 rounded-3xl border border-slate-200 bg-slate-50/60 hover:border-rose-300 hover:bg-white hover:shadow-lg transition space-y-3">
                    <div class="w-11 h-11 rounded-2xl bg-amber-100 text-amber-700 flex items-center justify-center text-xl font-bold">📱</div>
                    <h3 class="text-lg font-extrabold text-slate-900">اپ موبایل PWA و انبارگردانی بارکدی</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">نصب مستقیم روی اندروید و آیفون برای شمارش کالا با دوربین، ثبت سفارش ویزیتوری و کار در حالت بدون اینترنت.</p>
                </div>

                <div class="p-6 rounded-3xl border border-slate-200 bg-slate-50/60 hover:border-rose-300 hover:bg-white hover:shadow-lg transition space-y-3">
                    <div class="w-11 h-11 rounded-2xl bg-indigo-100 text-indigo-700 flex items-center justify-center text-xl font-bold">🧾</div>
                    <h3 class="text-lg font-extrabold text-slate-900">خزانه‌داری، چک صیادی و مغایرت بانکی</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">مدیریت دقیق چرخه چک (ثبت، واگذاری، وصول، برگشت)، تفکیک پرداخت و تخصیص و هشدار هوشمند سررسید.</p>
                </div>

                <div class="p-6 rounded-3xl border border-slate-200 bg-slate-50/60 hover:border-rose-300 hover:bg-white hover:shadow-lg transition space-y-3">
                    <div class="w-11 h-11 rounded-2xl bg-sky-100 text-sky-700 flex items-center justify-center text-xl font-bold">🛒</div>
                    <h3 class="text-lg font-extrabold text-slate-900">اتصال دوطرفه به دیجی‌کالا و ووکامرس</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">به‌روزرسانی خودکار موجودی فروشگاه آنلاین با بافر ایمنی موجودی و تبدیل سفارش‌های اینترنتی به فاکتور.</p>
                </div>

                <div class="p-6 rounded-3xl border border-slate-200 bg-slate-50/60 hover:border-rose-300 hover:bg-white hover:shadow-lg transition space-y-3">
                    <div class="w-11 h-11 rounded-2xl bg-purple-100 text-purple-700 flex items-center justify-center text-xl font-bold">🔐</div>
                    <h3 class="text-lg font-extrabold text-slate-900">امنیت سند، سند معکوس و قفل دوره</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">جلوگیری از حذف مخرب اسناد قطعی، صدور سند معکوس حسابرسی‌محور، قفل دوره‌های مالی و بکاپ رمزنگاری‌شده.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Interactive Product Tour -->
    <section id="tour" class="py-16 sm:py-20 bg-slate-50 border-y border-slate-200/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10">
                <div>
                    <span class="text-xs font-extrabold text-rose-600">تور تصویری تعاملی</span>
                    <h2 class="text-2xl sm:text-3xl font-black text-slate-900 mt-1.5">محیط واقعی نرم‌افزار نپتون را ببینید</h2>
                </div>
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('tour') }}" class="btn btn-sm btn-outline rounded-xl font-bold">تور کامل ۲۵ صفحه‌ای</a>
                    <a href="{{ route('video.tour') }}" class="btn btn-sm btn-neutral rounded-xl font-bold">ویدیو تور تعاملی</a>
                </div>
            </div>

            <div class="grid lg:grid-cols-12 gap-6 items-start">
                <div class="lg:col-span-4 space-y-2">
                    <template x-for="(item, key) in tourItems" :key="key">
                        <button @click="activeTour = key"
                                :class="activeTour === key ? 'bg-slate-900 text-white border-slate-900 shadow-lg' : 'bg-white text-slate-700 border-slate-200 hover:border-rose-300'"
                                class="w-full text-right p-4 rounded-2xl border transition flex items-start justify-between gap-3">
                            <div>
                                <div class="font-extrabold text-sm" x-text="item.title"></div>
                                <div class="text-xs mt-1 opacity-75 leading-relaxed" x-text="item.desc"></div>
                            </div>
                            <span class="badge badge-sm shrink-0 mt-0.5"
                                  :class="activeTour === key ? 'badge-error text-white' : 'badge-ghost'"
                                  x-text="item.tag"></span>
                        </button>
                    </template>
                </div>

                <div class="lg:col-span-8 bg-white p-3 rounded-3xl border border-slate-200 shadow-xl">
                    <div class="flex items-center justify-between px-3 pb-2.5 text-xs text-slate-500">
                        <span class="font-bold text-slate-800" x-text="tourItems[activeTour].title"></span>
                        <span class="badge badge-sm badge-outline" x-text="tourItems[activeTour].tag"></span>
                    </div>
                    <img :src="tourItems[activeTour].img"
                         :alt="tourItems[activeTour].title"
                         class="w-full rounded-2xl border border-slate-100 object-cover">
                </div>
            </div>
        </div>
    </section>

    <!-- Industries -->
    <section id="industries" class="py-16 sm:py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <span class="text-xs font-extrabold text-rose-600">تنظیم‌شونده بر اساس صنف</span>
                <h2 class="text-2xl sm:text-3xl font-black text-slate-900 mt-2">پروفایل‌های ۱۶ صنف تخصصی و صنایع</h2>
                <p class="text-sm text-slate-600 mt-2">نپتون متناسب با نوع کسب‌وکار شما، کدینگ حسابداری، واحدهای شمارش و گزارش‌های تخصصی را آماده می‌کند.</p>
            </div>

            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
                @forelse (array_slice($profiles ?? [], 0, 8, true) as $profileKey => $profile)
                    @php
                        $pTitle = is_array($profile['title'] ?? null)
                            ? ($profile['title']['fa'] ?? $profile['title']['en'] ?? $profileKey)
                            : ($profile['title'] ?? $profile['name'] ?? $profileKey);
                        $pDesc = is_array($profile['description'] ?? null)
                            ? ($profile['description']['fa'] ?? $profile['description']['en'] ?? '')
                            : ($profile['description'] ?? 'پیکربندی اختصاصی کدینگ حسابداری، انبار و گزارش‌های عملیاتی این صنف.');
                    @endphp
                    <div class="p-5 rounded-2xl border border-slate-200 bg-slate-50/50 hover:border-rose-300 hover:bg-white transition">
                        <div class="font-extrabold text-slate-900 text-sm">{{ $pTitle }}</div>
                        <p class="text-xs text-slate-600 mt-2 leading-relaxed">{{ $pDesc }}</p>
                    </div>
                @empty
                    <div class="p-5 rounded-2xl border border-slate-200 bg-slate-50/50">
                        <div class="font-extrabold text-slate-900 text-sm">فروشگاهی و اصناف خرد</div>
                        <p class="text-xs text-slate-600 mt-2">صندوق سریع POS، بارکدخوان، ترازو و مودیان فوری.</p>
                    </div>
                    <div class="p-5 rounded-2xl border border-slate-200 bg-slate-50/50">
                        <div class="font-extrabold text-slate-900 text-sm">بازرگانی و عمده‌فروشی</div>
                        <p class="text-xs text-slate-600 mt-2">پیش‌فاکتور، چند ارزی، کاردکس تعدادی و ریالی، مراکز هزینه.</p>
                    </div>
                    <div class="p-5 rounded-2xl border border-slate-200 bg-slate-50/50">
                        <div class="font-extrabold text-slate-900 text-sm">پخش مویرگی (گرم و سرد)</div>
                        <p class="text-xs text-slate-600 mt-2">ویزیتوری موبایلی، انبار ماشین (وان)، مسیربندی و تسویه روزانه.</p>
                    </div>
                    <div class="p-5 rounded-2xl border border-slate-200 bg-slate-50/50">
                        <div class="font-extrabold text-slate-900 text-sm">تولیدی و کارگاهی</div>
                        <p class="text-xs text-slate-600 mt-2">فرمول ساخت (BOM)، خط تولید، مصرف مواد و بهای تمام‌شده.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Pricing Plans -->
    <section id="pricing" class="py-16 sm:py-20 bg-slate-950 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-12">
                <div>
                    <span class="text-xs font-extrabold text-amber-400">قیمت‌گذاری شفاف (منبع واحد از هسته لایسنس)</span>
                    <h2 class="text-2xl sm:text-3xl font-black mt-2">با پلن رایگان شروع کنید، هر زمان خواستید ارتقا دهید</h2>
                    <p class="text-sm text-slate-400 mt-2">تمامی قیمت‌ها به تومان است. پرداخت آنلاین مستقیم از طریق درگاه زرین‌پال پشتیبانی می‌شود.</p>
                </div>
                <a href="{{ route('pricing') }}" class="btn btn-sm btn-outline border-slate-700 text-slate-200 hover:bg-white hover:text-slate-900 rounded-xl">
                    مقایسه فنی ماژول‌ها
                </a>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($plans as $planKey => $plan)
                    @php
                        $isFree = $planKey === 'free';
                        $isPopular = !empty($plan['popular']);
                        $maxCompanies = ($plan['max_companies'] ?? 1) === -1 ? 'نامحدود' : ($plan['max_companies'] ?? 1).' شرکت';
                        $maxUsers = ($plan['max_users'] ?? 1) === -1 ? 'نامحدود' : ($plan['max_users'] ?? 1).' کاربر';
                    @endphp
                    <div class="rounded-3xl p-6 flex flex-col justify-between border transition {{ $isPopular ? 'bg-slate-900 border-rose-500 ring-2 ring-rose-500/30' : 'bg-slate-900/70 border-slate-800 hover:border-slate-700' }}">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-3">
                                <span class="badge {{ $isFree ? 'badge-success text-white' : ($isPopular ? 'badge-error text-white' : 'badge-ghost bg-slate-800 text-slate-200 border-0') }} text-xs font-bold">
                                    {{ $plan['badge'] ?? 'پلن تجاری' }}
                                </span>
                                <span class="text-xs text-slate-400">{{ $plan['period'] ?? 'سالانه' }}</span>
                            </div>

                            <h3 class="text-lg font-black text-white">{{ $plan['name'] }}</h3>

                            <div class="mt-4 flex items-baseline gap-1.5">
                                <span class="text-3xl font-black {{ $isFree ? 'text-emerald-400' : 'text-amber-400' }}">{{ $plan['price'] }}</span>
                                @if (!$isFree)
                                    <span class="text-xs text-slate-400">تومان</span>
                                @endif
                            </div>

                            <p class="text-xs text-slate-400 leading-relaxed mt-3 min-h-[42px]">
                                {{ $plan['description'] ?? '' }}
                            </p>

                            <div class="mt-5 pt-4 border-t border-slate-800 space-y-2 text-xs text-slate-300">
                                <div class="flex items-center justify-between">
                                    <span class="text-slate-400">تعداد شرکت مجاز:</span>
                                    <span class="font-bold">{{ $maxCompanies }}</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-slate-400">تعداد کاربر همزمان:</span>
                                    <span class="font-bold">{{ $maxUsers }}</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-slate-400">سامانه مودیان مستقیم:</span>
                                    @if ($isFree)
                                        <span class="font-bold text-amber-400">نیازمند ارتقا (پلن پولی)</span>
                                    @else
                                        <span class="font-bold text-emerald-400">شامل + آپدیت مستمر</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="mt-6">
                            @if ($isFree)
                                <a href="{{ route('register') }}" class="btn bg-emerald-600 hover:bg-emerald-700 border-0 text-white w-full rounded-2xl font-extrabold text-xs">
                                    ثبت‌نام و شروع رایگان آنلاین
                                </a>
                            @else
                                <button @click="openOrder('{{ $planKey }}')"
                                        class="btn w-full rounded-2xl font-extrabold text-xs border-0 {{ $isPopular ? 'bg-rose-600 hover:bg-rose-700 text-white' : 'bg-white text-slate-900 hover:bg-slate-200' }}">
                                    سفارش و پرداخت آنلاین
                                </button>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Migration & Offline Desktop -->
    <section class="py-16 bg-amber-50/60 border-b border-amber-200/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 grid md:grid-cols-2 gap-8 items-center">
            <div class="space-y-4">
                <span class="badge badge-warning font-bold text-xs">مهاجرت بدون دردسر</span>
                <h2 class="text-2xl sm:text-3xl font-black text-slate-900">اطلاعات قبلی خودتان را از هلو، سپیدار یا اکسل بیاورید</h2>
                <p class="text-sm text-slate-700 leading-relaxed">
                    نگران از دست رفتن سابقه حساب‌ها، کالاها و مانده مشتریان نباشید. نپتون ابزارهای ورود استاندارد برای فایل‌های هلو، سپیدار، پارسیان و اکسل دارد تا در چند دقیقه با داده‌های واقعی خودتان ادامه دهید.
                </p>
                <div class="flex flex-wrap gap-3 pt-1">
                    <a href="{{ route('register') }}" class="btn btn-neutral rounded-2xl font-bold text-xs px-5">ساخت حساب رایگان و تست ایمپورت</a>
                    <a href="{{ route('download.installer') }}" class="btn btn-outline rounded-2xl font-bold text-xs px-5">دانلود نصاب ویندوز (v2.6.0)</a>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4 text-sm">
                <div class="p-5 rounded-2xl bg-white border border-amber-200 shadow-sm">
                    <div class="font-black text-slate-900">ایمپورت از هلو و سپیدار</div>
                    <p class="text-xs text-slate-600 mt-1.5">تبدیل هوشمند کالاها، اشخاص و مانده اول دوره.</p>
                </div>
                <div class="p-5 rounded-2xl bg-white border border-amber-200 shadow-sm">
                    <div class="font-black text-slate-900">بکاپ ۳-۲-۱ خودکار</div>
                    <p class="text-xs text-slate-600 mt-1.5">پشتیبان رمزنگاری‌شده روی سرور، سیستم و تلگرام.</p>
                </div>
                <div class="p-5 rounded-2xl bg-white border border-amber-200 shadow-sm">
                    <div class="font-black text-slate-900">اپلیکیشن موبایل PWA</div>
                    <p class="text-xs text-slate-600 mt-1.5">انبارگردانی بارکدی و ثبت سفارش در مسیر بدون اینترنت.</p>
                </div>
                <div class="p-5 rounded-2xl bg-white border border-amber-200 shadow-sm">
                    <div class="font-black text-slate-900">ضد حذف و شفاف</div>
                    <p class="text-xs text-slate-600 mt-1.5">اصلاح اشتباهات فقط با سند معکوس، مطابق استاندارد حسابرسی.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ -->
    <section id="faq" class="py-16 sm:py-20 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6">
            <div class="text-center mb-10">
                <span class="text-xs font-extrabold text-rose-600">پاسخ به پرسش‌های رایج</span>
                <h2 class="text-2xl sm:text-3xl font-black text-slate-900 mt-2">سوالات متداول</h2>
            </div>

            <div class="space-y-3">
                @php
                    $faqs = [
                        [
                            'q' => 'آیا برای استفاده از نپتون حتماً باید نرم‌افزار روی سیستم نصب شود؟',
                            'a' => 'خیر. با ثبت‌نام رایگان در همین سایت می‌توانید بلافاصله به‌صورت آنلاین از مرورگر کامپیوتر یا گوشی استفاده کنید. علاوه بر آن، اگر نیاز به کار کاملاً آفلاین روی ویندوز دارید، می‌توانید نسخه ویندوز را هم نصب و با نسخه آنلاین سینک کنید.',
                        ],
                        [
                            'q' => 'محدودیت نسخه رایگان دقیقاً چیست؟',
                            'a' => 'در نسخه رایگان شما ۱ شرکت، ۱ کاربر، ۱۰۰ کالا و سقف ۵۰ فاکتور در ماه دارید و تمام امکانات حسابداری پایه و انبار برایتان باز است. برای استفاده از ماژول سامانه مودیان باید به یکی از پلن‌های تجاری پولی ارتقا دهید.',
                        ],
                        [
                            'q' => 'آیا برای سامانه مودیان هزینه پشتیبانی و به‌روزرسانی لازم است؟',
                            'a' => 'بله. به دلیل تغییرات مداوم قوانین و استانداردهای سازمان امور مالیاتی، ماژول سامانه مودیان فقط در پلن‌های تجاری پولی ارائه می‌شود تا آپدیت مستمر و بدون وقفه آن تضمین گردد (بدون نیاز به پرداخت جداگانه به شرکت‌های معتمد).',
                        ],
                        [
                            'q' => 'پرداخت آنلاین چطور انجام می‌شود؟',
                            'a' => 'پس از انتخاب پلن مورد نظر و ثبت مشخصات در فرم سفارش، می‌توانید مستقیماً از طریق درگاه پرداخت امن زرین‌پال هزینه را پرداخت کرده و کد پیگیری بانکی دریافت کنید.',
                        ],
                    ];
                @endphp
                @foreach ($faqs as $idx => $faq)
                    <div class="rounded-2xl border border-slate-200 overflow-hidden">
                        <button @click="openFaq = (openFaq === {{ $idx }} ? -1 : {{ $idx }})"
                                class="w-full text-right px-5 py-4 font-extrabold text-sm text-slate-900 flex items-center justify-between gap-4 bg-slate-50/70 hover:bg-slate-100/70 transition">
                            <span>{{ $faq['q'] }}</span>
                            <span class="text-lg font-bold text-rose-600" x-text="openFaq === {{ $idx }} ? '−' : '+'"></span>
                        </button>
                        <div x-show="openFaq === {{ $idx }}" x-cloak class="px-5 py-4 text-sm text-slate-600 leading-relaxed bg-white border-t border-slate-100">
                            {{ $faq['a'] }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-slate-950 text-slate-400 py-12 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 grid sm:grid-cols-2 lg:grid-cols-4 gap-8 text-xs">
            <div class="space-y-3">
                <div class="flex items-center gap-2.5 text-white font-black text-base">
                    <img src="{{ asset('images/neptune-logo.svg') }}" alt="نپتون" class="w-7 h-7">
                    <span>نپتون ERP</span>
                </div>
                <p class="leading-relaxed">سیستم‌عامل مالی، حسابداری، انبارداری و سامانه مودیان ویژه کسب‌وکارها و شرکت‌های ایرانی.</p>
                <div class="font-mono text-slate-300">پشتیبانی: 021-88884422</div>
            </div>

            <div class="space-y-2">
                <div class="text-white font-bold text-sm mb-3">دسترسی سریع</div>
                <a href="{{ route('login') }}" class="block hover:text-white transition">ورود به حساب کاربری</a>
                <a href="{{ route('register') }}" class="block hover:text-white transition">ثبت‌نام رایگان آنلاین</a>
                <a href="{{ route('pricing') }}" class="block hover:text-white transition">تعرفه‌ها و ماژول‌ها</a>
                <a href="{{ url('/mobile/pwa') }}" class="block hover:text-white transition">اپلیکیشن موبایل PWA</a>
            </div>

            <div class="space-y-2">
                <div class="text-white font-bold text-sm mb-3">معرفی و مستندات</div>
                <a href="{{ route('tour') }}" class="block hover:text-white transition">تور تصویری نرم‌افزار</a>
                <a href="{{ route('video.tour') }}" class="block hover:text-white transition">ویدیو تور تعاملی</a>
                <a href="{{ route('brochure') }}" class="block hover:text-white transition">بروشور رسمی محصول</a>
                <a href="{{ route('download.installer') }}" class="block hover:text-white transition">دانلود نسخه ویندوز</a>
            </div>

            <div class="space-y-3">
                <div class="text-white font-bold text-sm mb-3">شروع سریع همین الان</div>
                <p class="leading-relaxed">بدون کارت بانکی و بدون نصب، پنل حسابداری شرکت خود را در ۳۰ ثانیه بسازید.</p>
                <a href="{{ route('register') }}" class="btn btn-sm bg-rose-600 hover:bg-rose-700 border-0 text-white rounded-xl font-bold">
                    ایجاد حساب رایگان
                </a>
            </div>
        </div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 mt-10 pt-6 border-t border-slate-900 flex flex-wrap items-center justify-between gap-3 text-[11px] text-slate-500">
            <span>© {{ date('Y') }} نپتون ERP (Neptune) — تمامی حقوق محفوظ است.</span>
            <span>نسخه ۲.۶.۰</span>
        </div>
    </footer>

    <!-- Trial License Modal -->
    <div x-show="trialModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/70 backdrop-blur-sm">
        <div @click.outside="trialModalOpen = false" class="bg-white rounded-3xl max-w-md w-full p-6 space-y-4 shadow-2xl border border-slate-200">
            <div class="flex items-center justify-between">
                <h3 class="font-black text-base text-slate-900">درخواست لایسنس تست ۱۴ روزه</h3>
                <button @click="trialModalOpen = false" class="btn btn-ghost btn-xs btn-circle">✕</button>
            </div>

            <template x-if="trialResult">
                <div class="space-y-4">
                    <div class="alert alert-success text-xs font-bold rounded-2xl">
                        <span>✓ کلید لایسنس آزمایشی ۱۴ روزه صادر شد!</span>
                    </div>
                    <textarea readonly class="textarea textarea-bordered w-full font-mono text-[11px] h-28" x-text="trialResult.license_key"></textarea>
                    <button @click="trialModalOpen = false" class="btn btn-neutral w-full rounded-2xl text-xs font-bold">بستن</button>
                </div>
            </template>

            <template x-if="!trialResult">
                <form @submit.prevent="submitTrial()" class="space-y-3">
                    <div x-show="trialError" class="alert alert-error text-xs font-bold rounded-xl" x-text="trialError"></div>
                    <div>
                        <label class="label text-xs font-bold">نام و نام خانوادگی</label>
                        <input x-model="trialForm.customer_name" required type="text" class="input input-bordered w-full rounded-xl text-sm" placeholder="مثلاً علی رضایی">
                    </div>
                    <div>
                        <label class="label text-xs font-bold">شماره موبایل</label>
                        <input x-model="trialForm.phone" required type="tel" class="input input-bordered w-full rounded-xl text-sm font-mono" placeholder="09123456789">
                    </div>
                    <div>
                        <label class="label text-xs font-bold">حوزه فعالیت</label>
                        <input x-model="trialForm.business_type" type="text" class="input input-bordered w-full rounded-xl text-sm">
                    </div>
                    <button type="submit" :disabled="trialLoading" class="btn bg-rose-600 hover:bg-rose-700 border-0 text-white w-full rounded-2xl font-bold text-xs">
                        <span x-show="!trialLoading">دریافت فوری کلید ۱۴ روزه</span>
                        <span x-show="trialLoading" class="loading loading-spinner loading-xs"></span>
                    </button>
                </form>
            </template>
        </div>
    </div>

    <!-- Online Order & Zarinpal Payment Modal -->
    <div x-show="orderModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/70 backdrop-blur-sm">
        <div @click.outside="orderModalOpen = false" class="bg-white rounded-3xl max-w-md w-full p-6 space-y-4 shadow-2xl border border-slate-200">
            <div class="flex items-center justify-between">
                <h3 class="font-black text-base text-slate-900">سفارش و پرداخت آنلاین لایسنس</h3>
                <button @click="orderModalOpen = false" class="btn btn-ghost btn-xs btn-circle">✕</button>
            </div>

            <template x-if="orderResult">
                <div class="space-y-4">
                    <div class="alert alert-success text-xs font-bold rounded-2xl">
                        <span>✓</span>
                        <span x-text="orderResult.message"></span>
                    </div>
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-2.5 text-xs">
                        <div class="flex justify-between">
                            <span class="text-slate-500">شناسه سفارش:</span>
                            <span class="font-mono font-bold text-rose-600" x-text="orderResult.order_reference"></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-500">پکیج:</span>
                            <span class="font-bold text-slate-900" x-text="orderResult.plan_title"></span>
                        </div>
                        <div class="flex justify-between border-t border-slate-200 pt-2">
                            <span class="text-slate-500">مبلغ قابل پرداخت:</span>
                            <span class="font-black text-slate-900" x-text="orderResult.total_price_formatted"></span>
                        </div>
                    </div>
                    <div class="flex flex-col gap-2">
                        <template x-if="orderResult.payment_url">
                            <a :href="orderResult.payment_url" class="btn btn-success text-white w-full rounded-2xl font-bold text-xs">
                                💳 پرداخت آنلاین از طریق درگاه زرین‌پال
                            </a>
                        </template>
                        <button @click="orderModalOpen = false" class="btn btn-outline w-full rounded-2xl font-bold text-xs">
                            بستن پنجره
                        </button>
                    </div>
                </div>
            </template>

            <template x-if="!orderResult">
                <form @submit.prevent="submitOrder()" class="space-y-3">
                    <div x-show="orderError" class="alert alert-error text-xs font-bold rounded-xl" x-text="orderError"></div>
                    <div>
                        <label class="label text-xs font-bold">پکیج انتخابی</label>
                        <select x-model="selectedPlan" class="select select-bordered w-full rounded-xl text-sm">
                            @foreach ($plans as $planKey => $plan)
                                @if ($planKey !== 'free')
                                    <option value="{{ $planKey }}">{{ $plan['name'] }} — {{ $plan['price'] }} تومان</option>
                                @endif
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="label text-xs font-bold">نام و نام خانوادگی</label>
                        <input x-model="orderForm.customer_name" required type="text" class="input input-bordered w-full rounded-xl text-sm" placeholder="مثلاً علی رضایی">
                    </div>
                    <div>
                        <label class="label text-xs font-bold">شماره موبایل</label>
                        <input x-model="orderForm.phone" required type="tel" class="input input-bordered w-full rounded-xl text-sm font-mono" placeholder="09123456789">
                    </div>
                    <div>
                        <label class="label text-xs font-bold">نام مجموعه / شرکت (اختیاری)</label>
                        <input x-model="orderForm.company_name" type="text" class="input input-bordered w-full rounded-xl text-sm" placeholder="مثلاً بازرگانی نپتون">
                    </div>
                    <button type="submit" :disabled="orderLoading" class="btn bg-rose-600 hover:bg-rose-700 border-0 text-white w-full rounded-2xl font-bold text-xs">
                        <span x-show="!orderLoading">ثبت سفارش و ورود به درگاه پرداخت</span>
                        <span x-show="orderLoading" class="loading loading-spinner loading-xs"></span>
                    </button>
                </form>
            </template>
        </div>
    </div>

</body>
</html>
