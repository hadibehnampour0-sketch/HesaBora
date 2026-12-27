<!DOCTYPE html>
<html lang="fa" dir="rtl" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نپتون | نسل نوین نرم‌افزار حسابداری و ERP اصناف و شرکت‌های ایران</title>
    <meta name="description" content="نپتون؛ سیستم عامل جامع مالی، حسابداری و مدیریت اصناف ایران. ۱۰۰٪ آفلاین اول، اتصال مستقیم و رایگان به سامانه مودیان، پشتیبان‌گیری ۳-۲-۱ خودکار روی فلش و تلگرام، و هوش مصنوعی کوپایلوت مالی.">
    <link rel="canonical" href="https://neptune-erp.vercel.app/">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="fa_IR">
    <meta property="og:title" content="نپتون | نسل نوین نرم‌افزار حسابداری و ERP اصناف و شرکت‌های ایران">
    <meta property="og:description" content="نپتون؛ سیستم عامل جامع مالی، حسابداری دوبل، انبارداری هوشمند، چک‌های صیادی و اتصال مستقیم به سامانه مودیان.">
    <meta property="og:url" content="https://neptune-erp.vercel.app/">
    <meta name="twitter:card" content="summary_large_image">
    <script type="application/ld+json">
    {"@@context":"https://schema.org","@@type":"SoftwareApplication","name":"نپتون ERP","applicationCategory":"BusinessApplication","operatingSystem":"Windows, Web","offers":{"@@type":"AggregateOffer","lowPrice":"5000000","highPrice":"80000000","priceCurrency":"IRR"}}
    </script>
    <link rel="icon" type="image/svg+xml" href="/images/neptune-logo.svg">
    <script src="/js/chart.umd.min.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: Vazirmatn, system-ui, -apple-system, "Segoe UI", Roboto, Tahoma, sans-serif !important; }
        .gradient-text-gold {
            background: linear-gradient(135deg, #f59e0b 0%, #fbbf24 50%, #d97706 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .glow-red {
            box-shadow: 0 0 50px -10px rgba(225, 29, 72, 0.35);
        }
        .glass-nav {
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
        }
    </style>
</head>
<body class="bg-base-200/40 text-base-content min-h-screen selection:bg-red-500 selection:text-white"
      x-data="{
          trialModalOpen: false,
          orderModalOpen: false,
          selectedPlan: 'shop',
          trialForm: { customer_name: '', phone: '', business_type: 'فروشگاهی' },
          trialResult: null,
          trialLoading: false,
          trialError: null,
          orderForm: { plan: 'shop', customer_name: '', phone: '', company_name: '', extra_companies: 0, extra_users: 0 },
          orderResult: null,
          orderLoading: false,
          orderError: null,
          activeIndustryTab: 'gold',
          activeTourTab: 'dashboard',
          tourScreens: {
              dashboard: {
                  title: 'پیشخوان جامع مدیریتی و KPIهای لحظه‌ای',
                  desc: 'نمای ۳۶۰ درجه از فروش، چک‌های دریافتی، مانده حساب‌های بانکی و تراز سود و زیان لحظه‌ای.',
                  img: '/images/tour/01_dashboard.png',
                  badge: 'کنترل کامل سرمایه'
              },
              copilot: {
                  title: 'دستیار مالی هوش مصنوعی (AI Copilot)',
                  desc: 'پیش‌بینی کسری نقدینگی، تحلیل هوشمند سودآوری فاکتور و اخطار سررسید چک‌های حساس.',
                  img: '/images/tour/02_copilot.png',
                  badge: 'هوشمندترین حسابدار'
              },
              tax: {
                  title: 'سامانه مودیان و کارپوشه مالیاتی مستقیم',
                  desc: 'ارسال بی‌درنگ فاکتور الکترونیک با کلید اختصاصی CSR، استعلام وضعیت و ابطال/اصلاح بدون واسطه معتمد.',
                  img: '/images/tour/16_tax_center.png',
                  badge: '۱۰۰٪ رایگان و مستقیم'
              },
              pos: {
                  title: 'صندوق فروش لمسی، بارکدخوان و کارتخوان پوز',
                  desc: 'صدور فاکتور در کمتر از ۳ ثانیه، اتصال مستقیم به کارتخوان‌های بانکی و ترازوی دیجیتال.',
                  img: '/images/tour/05_pos_terminal.png',
                  badge: 'سرعت فوق‌العاده'
              },
              cheques: {
                  title: 'خزانه‌داری، چک‌های صیادی و مغایرت‌گیری بانکی',
                  desc: 'ثبت، واگذاری، استعلام صیادی پیچک، وصول، برگشت و ردیابی چک‌ها با تقویم هوشمند نقدینگی.',
                  img: '/images/tour/08_treasury_cheques.png',
                  badge: 'مدیریت دقیق نقدینگی'
              },
              inventory: {
                  title: 'انبارداری چندلایه، چندشعبه‌ای و بهای تمام‌شده WAC',
                  desc: 'کارتکس تعدادی و ریالی، انتقال بین‌انبار با مکانیزم رزرو و پشتیبانی از بارکد و شماره سریال.',
                  img: '/images/tour/10_products_inventory.png',
                  badge: 'کنترل دقیق کالا'
              },
              payroll: {
                  title: 'حقوق و دستمزد، کارکرد پرسنل و دیسکت بیمه/بانک',
                  desc: 'محاسبه اضافه‌کاری، حق مسکن، بیمه تامین اجتماعی و تولید اتوماتیک فایل‌های بانکی شبا.',
                  img: '/images/tour/18_payroll_dashboard.png',
                  badge: 'پرسنل و احکام'
              },
              backup: {
                  title: 'موتور پشتیبان‌گیری ۳-۲-۱ اتوماتیک به تلگرام و فلش',
                  desc: 'پشتیبان‌گیری رمزنگاری‌شده AES-256 در لحظه خروج به فلش‌مموری و ارسال مستقیم به چت تلگرام شخصی.',
                  img: '/images/tour/22_backups.png',
                  badge: 'امنیت ۱۰۰٪ تضمینی'
              }
          },
          chartTimeframe: '6m',
          setChartTimeframe(tf) {
              this.chartTimeframe = tf;
              if (window.updateNeptuneCharts) window.updateNeptuneCharts(tf);
          },
          calculator: {
              invoices: 450,
              branches: 2
          },
          calcMoadianSaved() {
              return (this.calculator.invoices * 12 * 750) + 4800000;
          },
          calcNetworkSaved() {
              return Math.max(0, this.calculator.branches - 1) * 8500000;
          },
          calcBackupSupportSaved() {
              return 6000000 + (this.calculator.branches * 1200000);
          },
          calcTotalSaved() {
              return this.calcMoadianSaved() + this.calcNetworkSaved() + this.calcBackupSupportSaved();
          },
          formatToman(val) {
              return Number(Math.round(val)).toLocaleString('fa-IR') + ' تومان';
          },
          callbackPhone: '',
          callbackLoading: false,
          callbackSuccess: false,
          callbackError: null,
          submitCallback() {
              if (!this.callbackPhone) return;
              this.callbackLoading = true;
              this.callbackError = null;
              fetch('{{ route('trial.request') }}', {
                  method: 'POST',
                  headers: {
                      'Content-Type': 'application/json',
                      'X-CSRF-TOKEN': '{{ csrf_token() }}',
                      'Accept': 'application/json'
                  },
                  body: JSON.stringify({
                      customer_name: 'درخواست تماس سریع مشاوره',
                      phone: this.callbackPhone,
                      business_type: 'مشاوره تلفنی'
                  })
              })
              .then(async res => {
                  const data = await res.json().catch(() => ({}));
                  this.callbackLoading = false;
                  if (res.ok && data.success) {
                      this.callbackSuccess = true;
                  } else {
                      this.callbackError = data.message || 'ثبت درخواست با خطا مواجه شد. لطفاً با ۰۲۱-۸۸۸۸۴۴۲۲ تماس بگیرید.';
                  }
              })
              .catch(() => {
                  this.callbackLoading = false;
                  this.callbackError = 'ارتباط با سرور برقرار نشد. لطفاً با ۰۲۱-۸۸۸۸۴۴۲۲ تماس بگیرید.';
              });
          },
          plansData: {{ json_encode($plans) }},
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
              .then(res => res.json())
              .then(data => {
                  this.trialLoading = false;
                  if (data.success) {
                      this.trialResult = data;
                  } else {
                      this.trialError = data.message || 'خطا در صدور لایسنس آزمایشی.';
                  }
              })
              .catch(err => {
                  this.trialLoading = false;
                  this.trialError = 'ارتباط با سرور برقرار نشد.';
              });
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
              .then(res => res.json())
              .then(data => {
                  this.orderLoading = false;
                  if (data.success) {
                      this.orderResult = data;
                  } else {
                      this.orderError = data.message || 'خطا در ثبت سفارش.';
                  }
              })
              .catch(err => {
                  this.orderLoading = false;
                  this.orderError = 'ارتباط با سرور برقرار نشد.';
              });
          },
          openOrder(planKey) {
              this.selectedPlan = planKey;
              this.orderResult = null;
              this.orderError = null;
              this.orderModalOpen = true;
          }
      }">

    <!-- Top Announcement Ribbon (الهام از نوار بالای هلو) -->
    <div class="bg-gradient-to-r from-red-700 via-rose-700 to-amber-700 text-white text-xs py-2 px-4 shadow-sm border-b border-red-800">
        <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-3 font-bold">
            <div class="flex items-center gap-4 text-[11px] sm:text-xs">
                <span class="flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-white animate-pulse"></span>
                    <span>سامانه مودیان ۱۰۰٪ مستقیم و رایگان در تمام پلن‌ها</span>
                </span>
                <span class="hidden md:inline text-white/50">•</span>
                <span class="hidden md:flex items-center gap-1">
                    <span>🛡️</span>
                    <span>پشتیبان‌گیری اتوماتیک ۳-۲-۱ به تلگرام</span>
                </span>
                <span class="hidden lg:inline text-white/50">•</span>
                <span class="hidden lg:flex items-center gap-1">
                    <span>⚡</span>
                    <span>معماری محلی ۱۰۰٪ آفلاین اول</span>
                </span>
            </div>
            <div class="flex items-center gap-4 text-[11px] sm:text-xs">
                <a href="tel:02188884422" class="hover:text-amber-200 transition flex items-center gap-1.5">
                    <span>📞</span>
                    <span>خط ویژه مشاوره و فروش: <span class="font-mono" dir="ltr">۰۲۱-۸۸۸۸۴۴۲۲</span></span>
                </a>
                <span class="text-white/40">|</span>
                <button @click="trialModalOpen = true" class="hover:text-amber-200 transition underline underline-offset-4">
                    دریافت لایسنس تستی ۱۴ روزه
                </button>
            </div>
        </div>
    </div>

    <!-- Main Header -->
    <header class="bg-base-100/95 glass-nav border-b border-base-300/80 sticky top-0 z-50 shadow-sm transition-all">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-red-600 to-rose-700 p-2 shadow-lg shadow-red-500/25 border border-red-500/30 flex items-center justify-center shrink-0">
                    <img src="/images/neptune-logo.svg" alt="Neptune ERP" class="w-full h-full object-contain filter brightness-0 invert">
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <span class="text-xl font-black tracking-tight text-base-content">نپتون</span>
                        <span class="badge badge-error badge-xs py-0.5 px-2 font-mono text-[10px] font-bold text-white">ERP v2.6.0</span>
                    </div>
                    <span class="text-[11px] text-base-content/60 block font-medium">نسل نوین نرم‌افزار مالی و حسابداری اصناف ایران</span>
                </div>
            </div>

            <nav class="hidden lg:flex items-center gap-5 text-xs font-bold text-base-content/80">
                <a href="#products" class="hover:text-error transition">{{ __('محصولات و پکیج‌ها') }}</a>
                <a href="#features-split" class="hover:text-error transition">{{ __('ویژگی‌های کلیدی') }}</a>
                <a href="#pillars" class="hover:text-error transition">{{ __('چرا نپتون؟') }}</a>
                <a href="#showcase" class="hover:text-error transition">{{ __('ویترین نرم‌افزار') }}</a>
                <a href="#analytics" class="hover:text-error transition">{{ __('نمودارهای تحلیلی') }}</a>
                <a href="#calculator" class="hover:text-error transition">{{ __('محاسبه‌گر صرفه‌جویی') }}</a>
                <a href="#industries" class="hover:text-error transition">{{ __('۱۶ صنف') }}</a>
                <a href="#comparison" class="hover:text-error transition">{{ __('مقایسه با رقبا') }}</a>
                <a href="#pricing" class="hover:text-error transition">{{ __('تعرفه‌ها') }}</a>
                <a href="#support-desk" class="hover:text-error transition">{{ __('پشتیبانی') }}</a>
            </nav>

            <div class="flex items-center gap-2.5">
                <a href="{{ route('login') }}" class="btn btn-ghost btn-sm rounded-xl px-3 font-bold text-xs flex items-center gap-1.5 hover:bg-base-200">
                    <svg class="w-4 h-4 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path></svg>
                    <span>{{ __('ورود به سیستم') }}</span>
                </a>
                <button @click="trialModalOpen = true" class="btn btn-error btn-sm rounded-xl px-4 font-bold text-xs text-white shadow-md shadow-error/25 flex items-center gap-1.5 hover:scale-105 active:scale-95 transition-all">
                    <span>🎁</span>
                    <span>{{ __('لایسنس آزمایشی ۱۴ روزه') }}</span>
                </button>
                <a href="{{ route('download.installer') }}" class="btn btn-outline btn-error btn-sm rounded-xl px-3 text-xs font-bold hidden sm:inline-flex items-center gap-1">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                    <span>{{ __('دانلود ویندوز') }}</span>
                </a>
            </div>
        </div>
    </header>

    <main class="space-y-24 pb-20">

        <!-- 1. HERO BANNER (الهام گرفته از بنر پرانرژی قرمز هلو) -->
        <section class="relative overflow-hidden bg-gradient-to-l from-red-700 via-rose-700 to-red-800 text-white pt-12 pb-16 lg:pt-16 lg:pb-20 shadow-2xl">
            <!-- Decorative Background Patterns -->
            <div class="absolute inset-0 opacity-10 bg-[radial-gradient(#ffffff_1px,transparent_1px)] [background-size:24px_24px] pointer-events-none"></div>
            <div class="absolute -top-24 -left-24 w-96 h-96 bg-amber-400/20 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute bottom-0 right-10 w-96 h-96 bg-rose-500/30 rounded-full blur-3xl pointer-events-none"></div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                <!-- Right Column: Headlines & CTAs (7 cols) -->
                <div class="lg:col-span-7 space-y-6 text-right">
                    <!-- Top Pill -->
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/15 backdrop-blur-md border border-white/25 text-amber-200 text-xs font-bold">
                        <span class="w-2 h-2 rounded-full bg-amber-400 animate-ping"></span>
                        <span>نسل نوین نرم‌افزار حسابداری و ERP بازاریان ایران</span>
                    </div>

                    <!-- Mega Title -->
                    <h1 class="text-3xl sm:text-5xl lg:text-5xl font-black tracking-tight leading-[1.3] text-white">
                        پایان عصر نرم‌افزارهای قفلی، کند و قدیمی؛
                        <br>
                        <span class="text-amber-300">حسابداری نپتون، آینده کسب‌وکار شما</span>
                    </h1>

                    <!-- Subtitle -->
                    <p class="text-sm sm:text-base text-white/90 leading-relaxed font-normal max-w-2xl">
                        دیگر نیازی به خرید دانگل‌های شکننده یا پرداخت سالانه میلیون‌ها تومان به شرکت‌های معتمد مالیاتی ندارید. نپتون ۱۰۰٪ آفلاین اول، با کارپوشه مودیان مستقیم، بکاپ اتوماتیک ۳-۲-۱ روی تلگرام و هوش مصنوعی کوپایلوت برای تمام اصناف ایران طراحی شده است.
                    </p>

                    <!-- Action Buttons -->
                    <div class="flex flex-wrap items-center gap-3.5 pt-2">
                        <button @click="trialModalOpen = true" class="btn btn-lg bg-amber-400 hover:bg-amber-300 text-slate-950 font-black rounded-2xl px-7 shadow-xl shadow-amber-500/30 border-0 text-sm hover:scale-[1.02] transition-transform flex items-center gap-2">
                            <span>🎁</span>
                            <span>دریافت فوری لایسنس آزمایشی ۱۴ روزه</span>
                        </button>
                        <a href="{{ route('download.installer') }}" class="btn btn-lg btn-outline border-white text-white hover:bg-white hover:text-red-700 font-bold rounded-2xl px-6 text-xs hover:scale-[1.02] transition-transform flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                            <span>دانلود فایل نصبی ویندوز (نسخه ۲.۶.۰)</span>
                        </a>
                    </div>

                    <!-- 4 Live Trust Badges Strip -->
                    <div class="pt-6 grid grid-cols-2 sm:grid-cols-4 gap-3 text-center border-t border-white/20">
                        <div class="p-3 rounded-2xl bg-white/10 backdrop-blur-sm border border-white/15">
                            <div class="text-xl lg:text-2xl font-black text-amber-300 font-mono">+۱۵,۰۰۰</div>
                            <div class="text-[11px] text-white/80 font-bold mt-0.5">سند مالی روزانه</div>
                        </div>
                        <div class="p-3 rounded-2xl bg-white/10 backdrop-blur-sm border border-white/15">
                            <div class="text-xl lg:text-2xl font-black text-amber-300 font-mono">۱۶ صنف</div>
                            <div class="text-[11px] text-white/80 font-bold mt-0.5">فرمول محاسباتی بومی</div>
                        </div>
                        <div class="p-3 rounded-2xl bg-white/10 backdrop-blur-sm border border-white/15">
                            <div class="text-xl lg:text-2xl font-black text-amber-300 font-mono">۰ ریال</div>
                            <div class="text-[11px] text-white/80 font-bold mt-0.5">هزینه شرکت معتمد</div>
                        </div>
                        <div class="p-3 rounded-2xl bg-white/10 backdrop-blur-sm border border-white/15">
                            <div class="text-xl lg:text-2xl font-black text-amber-300 font-mono">۰ ثانیه</div>
                            <div class="text-[11px] text-white/80 font-bold mt-0.5">تاخیر با دیتابیس محلی</div>
                        </div>
                    </div>
                </div>

                <!-- Left Column: 3D Monitor / Cockpit Mockup Frame (5 cols) -->
                <div class="lg:col-span-5 relative">
                    <div class="rounded-3xl bg-slate-950/80 p-3 sm:p-4 border-2 border-white/20 shadow-2xl backdrop-blur-md text-right space-y-3">
                        <!-- Window Controls -->
                        <div class="flex items-center justify-between border-b border-white/10 pb-2.5 px-2">
                            <div class="flex items-center gap-1.5">
                                <div class="w-3 h-3 rounded-full bg-rose-500"></div>
                                <div class="w-3 h-3 rounded-full bg-amber-500"></div>
                                <div class="w-3 h-3 rounded-full bg-emerald-500"></div>
                                <span class="text-[11px] font-mono text-white/60 mr-2">Neptune ERP // Cockpit v2.6.0</span>
                            </div>
                            <span class="badge badge-success badge-sm font-bold text-[10px] gap-1 py-2 px-2.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-white animate-pulse"></span> ۱۰۰٪ آفلاین اول
                            </span>
                        </div>

                        <!-- Screenshot with glowing preview -->
                        <div class="relative rounded-2xl overflow-hidden border border-white/10 shadow-lg">
                            <img src="/images/tour/01_dashboard.png" alt="پیشخوان مدیریتی نپتون" class="w-full h-auto object-cover rounded-xl">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/70 via-transparent to-transparent flex items-end p-3">
                                <div class="flex items-center justify-between w-full text-xs">
                                    <span class="font-bold text-amber-300">پیشخوان مدیر، تراز مالی و مودیان</span>
                                    <a href="#showcase" class="btn btn-xs btn-outline border-white text-white hover:bg-white hover:text-slate-950 rounded-lg text-[10px]">
                                        مشاهده ۲۵ اسکرین‌شات ↓
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Floating Notification Tags -->
                        <div class="grid grid-cols-2 gap-2 text-[11px]">
                            <div class="p-2.5 rounded-xl bg-white/10 border border-white/15 flex items-center gap-2">
                                <span class="text-base">🏛️</span>
                                <div>
                                    <div class="font-black text-white">سامانه مودیان</div>
                                    <div class="text-amber-200 text-[10px]">ارسال مستقیم با CSR</div>
                                </div>
                            </div>
                            <div class="p-2.5 rounded-xl bg-white/10 border border-white/15 flex items-center gap-2">
                                <span class="text-base">🛡️</span>
                                <div>
                                    <div class="font-black text-white">بکاپ اتوماتیک</div>
                                    <div class="text-emerald-300 text-[10px]">همگام با تلگرام و فلش</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 2. PRODUCT CATEGORIES & INDUSTRY PHOTO GRID (کارت‌های ۴ گانه تصویری مشاغل مثل هلو) -->
        <section id="products" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            <div class="text-center max-w-3xl mx-auto space-y-4">
                <span class="badge badge-error badge-outline text-xs font-bold px-3 py-1">پکیج‌های تخصصی مشاغل</span>
                <h2 class="text-3xl sm:text-4xl font-black tracking-tight text-base-content">
                    آشنایی با محصولات نرم‌افزار حسابداری نپتون
                </h2>
                <p class="text-sm sm:text-base text-base-content/70">
                    ارائه راهکارهای یکپارچه و بومی‌سازی‌شده متناسب با فرآیندهای مالی، انبار و فروش هر کسب‌وکار:
                </p>
            </div>

            <!-- 4-Card Grid with Real Business Photos -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 text-right">
                <!-- 1. Retail & Shops -->
                <div class="card bg-base-100 border border-base-300 rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between group">
                    <div>
                        <div class="h-44 overflow-hidden relative">
                            <img src="/images/teaser/scene_success.jpg" alt="اصناف و فروشگاهی" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <div class="absolute top-3 right-3 badge badge-error font-bold text-xs text-white">فروشگاهی و اصناف</div>
                        </div>
                        <div class="p-5 space-y-2.5">
                            <h3 class="text-lg font-black text-base-content">پکیج اصناف و فروشگاهی</h3>
                            <p class="text-xs text-base-content/70 leading-relaxed">
                                صدور سریع فاکتور لمسی، اتصال مستقیم به کارتخوان‌های بانکی POS، ترازوی بارکدزن دیجیتال، مدیریت چک‌های صیادی و تراز لحظه‌ای صندوق بدون نیاز به اینترنت.
                            </p>
                        </div>
                    </div>
                    <div class="p-5 pt-0">
                        <button @click="openOrder('shop')" class="btn btn-error btn-outline btn-sm w-full rounded-xl font-bold text-xs hover:text-white">
                            مشاهده امکانات و خرید ←
                        </button>
                    </div>
                </div>

                <!-- 2. Commercial & Trading -->
                <div class="card bg-base-100 border border-base-300 rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between group">
                    <div>
                        <div class="h-44 overflow-hidden relative">
                            <img src="/images/tax_audit_office_backdrop.jpg" alt="شرکتی و بازرگانی" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <div class="absolute top-3 right-3 badge badge-primary font-bold text-xs">شرکتی و بازرگانی</div>
                        </div>
                        <div class="p-5 space-y-2.5">
                            <h3 class="text-lg font-black text-base-content">پکیج شرکتی و بازرگانی</h3>
                            <p class="text-xs text-base-content/70 leading-relaxed">
                                کدینگ حسابداری استاندارد ۴ سطحی، ثبت پیش‌فاکتور و فاکتور رسمی، ارزیابی دلاری و تورمی انبار، و ارسال مستقیم و نامحدود به کارپوشه سامانه مودیان.
                            </p>
                        </div>
                    </div>
                    <div class="p-5 pt-0">
                        <button @click="openOrder('commercial')" class="btn btn-error btn-outline btn-sm w-full rounded-xl font-bold text-xs hover:text-white">
                            مشاهده امکانات و خرید ←
                        </button>
                    </div>
                </div>

                <!-- 3. Manufacturing & BOM -->
                <div class="card bg-base-100 border border-base-300 rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between group">
                    <div>
                        <div class="h-44 overflow-hidden relative">
                            <img src="/images/factory_warehouse_backdrop.jpg" alt="تولیدی و کارگاهی" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <div class="absolute top-3 right-3 badge badge-warning font-bold text-xs">تولیدی و کارگاهی</div>
                        </div>
                        <div class="p-5 space-y-2.5">
                            <h3 class="text-lg font-black text-base-content">پکیج تولیدی و بهای تمام‌شده</h3>
                            <p class="text-xs text-base-content/70 leading-relaxed">
                                تعریف فرمول ساخت و درخت محصول (BOM)، کسر خودکار مواد اولیه از انبار هنگام صدور حواله تولید، و محاسبه دقیق بهای تمام‌شده میانگین موزون (WAC).
                            </p>
                        </div>
                    </div>
                    <div class="p-5 pt-0">
                        <button @click="openOrder('manufacturing')" class="btn btn-error btn-outline btn-sm w-full rounded-xl font-bold text-xs hover:text-white">
                            مشاهده امکانات و خرید ←
                        </button>
                    </div>
                </div>

                <!-- 4. Distribution & Chains -->
                <div class="card bg-base-100 border border-base-300 rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between group">
                    <div>
                        <div class="h-44 overflow-hidden relative">
                            <img src="/images/arash_factory_warehouse_walk.jpg" alt="پخش و چندشعبه‌ای" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <div class="absolute top-3 right-3 badge badge-accent font-bold text-xs">پخش مویرگی و شعب</div>
                        </div>
                        <div class="p-5 space-y-2.5">
                            <h3 class="text-lg font-black text-base-content">پکیج پخش و چندشعبه‌ای</h3>
                            <p class="text-xs text-base-content/70 leading-relaxed">
                                انبار مرکزی دپو + انبار مستقل هر شعبه، کاتالوگ فروش ویزیتوری روی تبلت، انبار ماشین، و انتقال بین‌انبار با مکانیزم رزرو و همگام‌سازی توزیع‌شده.
                            </p>
                        </div>
                    </div>
                    <div class="p-5 pt-0">
                        <button @click="openOrder('distribution')" class="btn btn-error btn-outline btn-sm w-full rounded-xl font-bold text-xs hover:text-white">
                            مشاهده امکانات و خرید ←
                        </button>
                    </div>
                </div>
            </div>

            <!-- Central Pill Button -->
            <div class="text-center pt-2">
                <a href="#pricing" class="btn btn-error btn-md rounded-2xl px-8 font-black text-xs text-white shadow-lg shadow-error/20 hover:scale-105 transition-all">
                    <span>مشاهده جدول مقایسه کامل هر ۵ پکیج نپتون ↓</span>
                </a>
            </div>
        </section>

        <!-- 3. DUAL SPLIT FEATURE MATRIX (باکس دوتایی تیره و روشن الهام از هلو) -->
        <section id="features-split" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            <div class="text-center max-w-3xl mx-auto space-y-3">
                <span class="badge badge-error badge-outline text-xs font-bold px-3 py-1">ویژگی‌های نسخه جدید</span>
                <h2 class="text-3xl sm:text-4xl font-black tracking-tight text-base-content">
                    تحول بنیادین در تجربه کاربری و عملیات مالی
                </h2>
                <p class="text-sm sm:text-base text-base-content/70">
                    ترکیب بی‌نظیر هوشمندی نسل نو با پایداری کامل بدون وابستگی به اینترنت
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 text-right">
                <!-- Dark Charcoal Box (نوآوری‌های انقلابی) -->
                <div class="rounded-3xl bg-slate-900 text-white p-6 sm:p-8 space-y-6 shadow-xl border border-slate-800">
                    <div class="flex items-center gap-3 border-b border-slate-800 pb-4">
                        <div class="w-10 h-10 rounded-2xl bg-red-600/20 text-red-400 flex items-center justify-center text-xl font-bold">
                            ⚡
                        </div>
                        <div>
                            <h3 class="text-lg font-black text-white">نوآوری‌های پیشگامانه نپتون</h3>
                            <p class="text-xs text-slate-400">تسهیلات انحصاری برای رهایی از هزینه‌های تکراری</p>
                        </div>
                    </div>

                    <div class="space-y-5">
                        <div class="flex items-start gap-4">
                            <div class="w-8 h-8 rounded-xl bg-red-500/20 text-red-400 flex items-center justify-center shrink-0 font-black text-sm">۱</div>
                            <div class="space-y-1">
                                <h4 class="font-bold text-sm text-white">سامانه مودیان رایگان دائمی (بدون معتمد TSP)</h4>
                                <p class="text-xs text-slate-300/80 leading-relaxed">
                                    اتصال مستقیم با کلید اختصاصی CSR به کارپوشه سازمان امور مالیاتی کشور بدون نیاز به پرداخت سالانه ۳ تا ۱۲ میلیون تومان به شرکت‌های معتمد.
                                </p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="w-8 h-8 rounded-xl bg-amber-500/20 text-amber-400 flex items-center justify-center shrink-0 font-black text-sm">۲</div>
                            <div class="space-y-1">
                                <h4 class="font-bold text-sm text-white">دستیار مالی هوش مصنوعی (AI Financial Copilot)</h4>
                                <p class="text-xs text-slate-300/80 leading-relaxed">
                                    سنجش هوشمند سودآوری هر فاکتور، هشدار قبلی کسری نقدینگی قبل از سررسید چک‌ها و شناسایی کالاهای کم‌گردش برای جلوگیری از خواب سرمایه.
                                </p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="w-8 h-8 rounded-xl bg-cyan-500/20 text-cyan-400 flex items-center justify-center shrink-0 font-black text-sm">۳</div>
                            <div class="space-y-1">
                                <h4 class="font-bold text-sm text-white">بکاپ اتوماتیک ۳-۲-۱ روی تلگرام و فلش</h4>
                                <p class="text-xs text-slate-300/80 leading-relaxed">
                                    هنگام بستن نرم‌افزار، نسخه رمزنگاری‌شده AES-256 روی فلش کپی شده و به صورت امن به ربات تلگرام شخصی مدیر فرستاده می‌شود.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Clean Light Box (امکانات پایدار عملیاتی) -->
                <div class="card bg-base-100 border border-base-300 p-6 sm:p-8 space-y-6 shadow-xl rounded-3xl">
                    <div class="flex items-center gap-3 border-b border-base-200 pb-4">
                        <div class="w-10 h-10 rounded-2xl bg-teal-500/10 text-teal-600 flex items-center justify-center text-xl font-bold">
                            🛡️
                        </div>
                        <div>
                            <h3 class="text-lg font-black text-base-content">پایداری عملیاتی و بدون دردسر</h3>
                            <p class="text-xs text-base-content/60">آرامش کامل در مدیریت روزمره فروشگاه و شرکت</p>
                        </div>
                    </div>

                    <div class="space-y-5">
                        <div class="flex items-start gap-4">
                            <div class="w-8 h-8 rounded-xl bg-teal-500/15 text-teal-700 flex items-center justify-center shrink-0 font-black text-sm">۱</div>
                            <div class="space-y-1">
                                <h4 class="font-bold text-sm text-base-content">۱۰۰٪ آفلاین اول؛ پایان معطلی پای صندوق</h4>
                                <p class="text-xs text-base-content/70 leading-relaxed">
                                    پایگاه‌داده محلی پرسرعت روی سیستم شما کار می‌کند؛ قطعی اینترنت هیچ تاثیری بر روند صدور فاکتور و ثبت اسناد ندارد.
                                </p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="w-8 h-8 rounded-xl bg-sky-500/15 text-sky-700 flex items-center justify-center shrink-0 font-black text-sm">۲</div>
                            <div class="space-y-1">
                                <h4 class="font-bold text-sm text-base-content">اتصال شبکه وب بدون هزینه کلاینت (کاربر: ۰ ریال)</h4>
                                <p class="text-xs text-base-content/70 leading-relaxed">
                                    برخلاف نرم‌افزارهای قدیمی که برای هر کلاینت ۱۰ میلیون تومان هزینه می‌گیرند، در نپتون سایر سیستم‌ها با یک مرورگر وب در شبکه محلی متصل می‌شوند.
                                </p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="w-8 h-8 rounded-xl bg-indigo-500/15 text-indigo-700 flex items-center justify-center shrink-0 font-black text-sm">۳</div>
                            <div class="space-y-1">
                                <h4 class="font-bold text-sm text-base-content">مهاجرت از هلو، سپیدار و دشت در ۳ دقیقه</h4>
                                <p class="text-xs text-base-content/70 leading-relaxed">
                                    با موتور هوشمند مهاجرت، خروجی اطلاعات گذشته خود را بارگذاری کنید تا تمام اشخاص، کالاها و تراز افتتاحیه فوراً آماده شود.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 4. 4 SQUIRCLE VALUE PILLARS (ستون‌های ۴ گانه ارزش هلو) -->
        <section id="pillars" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            <div class="text-center max-w-3xl mx-auto space-y-4">
                <span class="badge badge-error badge-outline text-xs font-bold px-3 py-1">ارزش‌های بنیادین</span>
                <h2 class="text-3xl sm:text-4xl font-black tracking-tight text-base-content">
                    چرا نرم‌افزار حسابداری نپتون؟
                </h2>
                <p class="text-sm sm:text-base text-base-content/70">
                    ۴ مزیت استراتژیک که بیش از ۱۵,۰۰۰ صنف و کسب‌وکار به آن تکیه کرده‌اند:
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 text-center">
                <!-- Pillar 1: Speed -->
                <div class="card bg-base-100 border border-base-300 p-6 rounded-3xl shadow-sm hover:shadow-lg transition space-y-4 flex flex-col items-center">
                    <div class="w-16 h-16 rounded-3xl bg-gradient-to-tr from-red-600 to-rose-500 text-white flex items-center justify-center text-3xl shadow-lg shadow-red-500/25">
                        ⚡
                    </div>
                    <div class="space-y-2">
                        <h3 class="text-base font-black text-base-content">سرعت و ۰ ثانیه تاخیر</h3>
                        <p class="text-xs text-base-content/70 leading-relaxed">
                            ثبت آنی اسناد مالی با پردازش محلی بدون وابستگی به سرورهای کند یا اینترنت.
                        </p>
                    </div>
                    <div class="w-12 h-1 bg-red-500 rounded-full mt-auto"></div>
                </div>

                <!-- Pillar 2: Security -->
                <div class="card bg-base-100 border border-base-300 p-6 rounded-3xl shadow-sm hover:shadow-lg transition space-y-4 flex flex-col items-center">
                    <div class="w-16 h-16 rounded-3xl bg-gradient-to-tr from-rose-600 to-pink-500 text-white flex items-center justify-center text-3xl shadow-lg shadow-rose-500/25">
                        🛡️
                    </div>
                    <div class="space-y-2">
                        <h3 class="text-base font-black text-base-content">امنیت داده ۳-۲-۱</h3>
                        <p class="text-xs text-base-content/70 leading-relaxed">
                            رمزنگاری AES-256 و نسخه‌های پشتیبان همزمان روی سیستم، فلش و تلگرام مدیر.
                        </p>
                    </div>
                    <div class="w-12 h-1 bg-rose-500 rounded-full mt-auto"></div>
                </div>

                <!-- Pillar 3: Savings -->
                <div class="card bg-base-100 border border-base-300 p-6 rounded-3xl shadow-sm hover:shadow-lg transition space-y-4 flex flex-col items-center">
                    <div class="w-16 h-16 rounded-3xl bg-gradient-to-tr from-amber-600 to-orange-500 text-white flex items-center justify-center text-3xl shadow-lg shadow-amber-500/25">
                        💰
                    </div>
                    <div class="space-y-2">
                        <h3 class="text-base font-black text-base-content">صرفه‌جویی مالی تضمینی</h3>
                        <p class="text-xs text-base-content/70 leading-relaxed">
                            حذف هزینه‌های میلیونی شرکت معتمد، لایسنس کاربر شبکه، و قفل سخت‌افزاری.
                        </p>
                    </div>
                    <div class="w-12 h-1 bg-amber-500 rounded-full mt-auto"></div>
                </div>

                <!-- Pillar 4: Simplicity -->
                <div class="card bg-base-100 border border-base-300 p-6 rounded-3xl shadow-sm hover:shadow-lg transition space-y-4 flex flex-col items-center">
                    <div class="w-16 h-16 rounded-3xl bg-gradient-to-tr from-teal-600 to-emerald-500 text-white flex items-center justify-center text-3xl shadow-lg shadow-teal-500/25">
                        🤝
                    </div>
                    <div class="space-y-2">
                        <h3 class="text-base font-black text-base-content">یادگیری در ۱۵ دقیقه</h3>
                        <p class="text-xs text-base-content/70 leading-relaxed">
                            طراحی مدرن و روان که هر صندوق‌دار یا کاربری بدون دانش قبلی فوراً با آن کار می‌کند.
                        </p>
                    </div>
                    <div class="w-12 h-1 bg-teal-500 rounded-full mt-auto"></div>
                </div>
            </div>
        </section>

        <!-- 5. REAL SOFTWARE SHOWCASE WITH 25 SCREENSHOTS (ویترین زنده نرم‌افزار نپتون) -->
        <section id="showcase" class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <div class="text-center max-w-3xl mx-auto space-y-3">
                <span class="badge badge-primary badge-outline text-xs font-bold px-3 py-1">محیط واقعی نرم‌افزار</span>
                <h2 class="text-3xl sm:text-4xl font-black tracking-tight text-base-content">
                    ویترین تصویری ماژول‌های نپتون
                </h2>
                <p class="text-sm sm:text-base text-base-content/70">
                    برای مشاهده محیط واقعی هر بخش، روی تب‌های زیر کلیک کنید:
                </p>
            </div>

            <div class="rounded-3xl border border-base-300 bg-base-100 p-3 sm:p-5 shadow-2xl shadow-slate-900/10 text-right">
                <!-- Window Controls Bar -->
                <div class="flex flex-wrap items-center justify-between border-b border-base-200 pb-3 mb-4 px-2 gap-3">
                    <div class="flex items-center gap-2">
                        <div class="w-3.5 h-3.5 rounded-full bg-rose-500 shadow-sm"></div>
                        <div class="w-3.5 h-3.5 rounded-full bg-amber-500 shadow-sm"></div>
                        <div class="w-3.5 h-3.5 rounded-full bg-emerald-500 shadow-sm"></div>
                        <span class="text-xs font-mono text-base-content/60 mr-2 font-bold">Neptune Desktop ERP v2.6.0 // محیط زنده نرم‌افزار</span>
                    </div>
                    <div class="flex items-center gap-2 text-xs">
                        <span class="badge badge-success badge-sm gap-1.5 font-bold py-2.5 px-3">
                            <span class="w-2 h-2 rounded-full bg-white animate-pulse"></span> پایگاه داده فعال و ۱۰۰٪ محلی
                        </span>
                        <span class="badge badge-info badge-sm gap-1 font-bold py-2.5 px-3">
                            <span>🛡️</span> بکاپ ۳-۲-۱ همگام
                        </span>
                    </div>
                </div>

                <!-- Showcase Navigation Tabs -->
                <div class="flex items-center gap-1.5 overflow-x-auto pb-3 mb-3 border-b border-base-200/80 scrollbar-none text-xs font-bold">
                    <button @click="activeTourTab = 'dashboard'" :class="activeTourTab === 'dashboard' ? 'bg-red-600 text-white shadow-md shadow-red-500/30' : 'bg-base-200 hover:bg-base-300 text-base-content/70'" class="btn btn-sm rounded-xl px-3.5 transition-all text-xs font-bold shrink-0">
                        <span>📊</span>
                        <span>پیشخوان مدیر</span>
                    </button>
                    <button @click="activeTourTab = 'copilot'" :class="activeTourTab === 'copilot' ? 'bg-red-600 text-white shadow-md shadow-red-500/30' : 'bg-base-200 hover:bg-base-300 text-base-content/70'" class="btn btn-sm rounded-xl px-3.5 transition-all text-xs font-bold shrink-0">
                        <span>🤖</span>
                        <span>هوش مصنوعی مالی</span>
                    </button>
                    <button @click="activeTourTab = 'tax'" :class="activeTourTab === 'tax' ? 'bg-red-600 text-white shadow-md shadow-red-500/30' : 'bg-base-200 hover:bg-base-300 text-base-content/70'" class="btn btn-sm rounded-xl px-3.5 transition-all text-xs font-bold shrink-0">
                        <span>🏛️</span>
                        <span>سامانه مودیان</span>
                    </button>
                    <button @click="activeTourTab = 'pos'" :class="activeTourTab === 'pos' ? 'bg-red-600 text-white shadow-md shadow-red-500/30' : 'bg-base-200 hover:bg-base-300 text-base-content/70'" class="btn btn-sm rounded-xl px-3.5 transition-all text-xs font-bold shrink-0">
                        <span>💳</span>
                        <span>صندوق فروشگاهی POS</span>
                    </button>
                    <button @click="activeTourTab = 'cheques'" :class="activeTourTab === 'cheques' ? 'bg-red-600 text-white shadow-md shadow-red-500/30' : 'bg-base-200 hover:bg-base-300 text-base-content/70'" class="btn btn-sm rounded-xl px-3.5 transition-all text-xs font-bold shrink-0">
                        <span>📑</span>
                        <span>خزانه‌داری و چک صیادی</span>
                    </button>
                    <button @click="activeTourTab = 'inventory'" :class="activeTourTab === 'inventory' ? 'bg-red-600 text-white shadow-md shadow-red-500/30' : 'bg-base-200 hover:bg-base-300 text-base-content/70'" class="btn btn-sm rounded-xl px-3.5 transition-all text-xs font-bold shrink-0">
                        <span>📦</span>
                        <span>انبار و چندشعبه‌ای</span>
                    </button>
                    <button @click="activeTourTab = 'payroll'" :class="activeTourTab === 'payroll' ? 'bg-red-600 text-white shadow-md shadow-red-500/30' : 'bg-base-200 hover:bg-base-300 text-base-content/70'" class="btn btn-sm rounded-xl px-3.5 transition-all text-xs font-bold shrink-0">
                        <span>👥</span>
                        <span>حقوق و دستمزد</span>
                    </button>
                    <button @click="activeTourTab = 'backup'" :class="activeTourTab === 'backup' ? 'bg-red-600 text-white shadow-md shadow-red-500/30' : 'bg-base-200 hover:bg-base-300 text-base-content/70'" class="btn btn-sm rounded-xl px-3.5 transition-all text-xs font-bold shrink-0">
                        <span>🛡️</span>
                        <span>پشتیبان‌گیری تلگرام</span>
                    </button>
                </div>

                <!-- Active Screen Info Banner -->
                <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 p-3.5 bg-base-200/70 rounded-2xl mb-4 border border-base-300/60">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="badge badge-error badge-sm font-bold text-white" x-text="tourScreens[activeTourTab].badge"></span>
                            <h4 class="font-black text-sm text-base-content" x-text="tourScreens[activeTourTab].title"></h4>
                        </div>
                        <p class="text-xs text-base-content/70 mt-1" x-text="tourScreens[activeTourTab].desc"></p>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <a :href="tourScreens[activeTourTab].img" target="_blank" class="btn btn-ghost btn-xs text-error font-bold gap-1">
                            <span>🔍 تصویر تمام‌صفحه</span>
                        </a>
                        <a href="{{ route('tour') }}" class="btn btn-error btn-xs rounded-xl font-bold text-white shadow-sm">
                            <span>مشاهده تور ۲۵ بخش →</span>
                        </a>
                    </div>
                </div>

                <!-- Screen Image Viewer -->
                <div class="relative rounded-2xl overflow-hidden border border-base-300/80 bg-slate-950 shadow-inner group">
                    <img :src="tourScreens[activeTourTab].img" :alt="tourScreens[activeTourTab].title" class="w-full h-auto object-cover rounded-2xl transition-all duration-300 group-hover:scale-[1.01]" loading="lazy">
                </div>

                <!-- Tour Hub Links Bar -->
                <div class="pt-4 flex flex-wrap items-center justify-between gap-3 text-xs border-t border-base-200/80 mt-4 px-2">
                    <div class="flex items-center gap-3">
                        <span class="font-bold text-base-content/60">دسترسی به رسانه‌های آموزشی:</span>
                        <a href="{{ route('tour') }}" class="link link-hover text-red-600 font-bold flex items-center gap-1">
                            <span>📸</span>
                            <span>تور تصویری ۲۵ بخش نرم‌افزار</span>
                        </a>
                        <span class="text-base-content/30">•</span>
                        <a href="{{ route('video.tour') }}" class="link link-hover text-teal-600 font-bold flex items-center gap-1">
                            <span>🎬</span>
                            <span>ویدئوی تعاملی با گوینده صوتی</span>
                        </a>
                        <span class="text-base-content/30">•</span>
                        <a href="{{ route('teaser') }}" class="link link-hover text-indigo-600 font-bold flex items-center gap-1">
                            <span>⚡</span>
                            <span>تیزر سینمایی ۶۰ ثانیه‌ای</span>
                        </a>
                    </div>
                    <div class="text-[11px] text-base-content/50 font-mono">
                        25 Production Modules
                    </div>
                </div>
            </div>
        </section>

        <!-- 6. LIVE FINANCIAL ANALYTICS & INTERACTIVE CHARTS SECTION -->
        <section id="analytics" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            <div class="text-center max-w-3xl mx-auto space-y-4">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-teal-500/10 border border-teal-500/25 text-teal-900 text-xs font-bold">
                    <span class="w-2.5 h-2.5 rounded-full bg-teal-500 animate-pulse"></span>
                    <span>هوش تجاری و داشبورد تحلیلی بی‌درنگ نپتون</span>
                </div>
                <h2 class="text-3xl sm:text-4xl font-black tracking-tight text-base-content">
                    تصمیم‌گیری دقیق مدیریتی با نمودارهای تعاملی زنده
                </h2>
                <p class="text-sm sm:text-base text-base-content/70">
                    دیگر نیازی به محاسبات دستی یا انتظار برای بستن حساب‌ها در پایان ماه ندارید. نپتون در هر لحظه وضعیت نقدینگی، سودآوری و جریان‌های نقدی کسب‌وکار شما را به تصویر می‌کشد.
                </p>
            </div>

            <!-- Analytics Dashboard Box -->
            <div class="rounded-3xl border border-base-300 bg-base-100 p-5 sm:p-8 shadow-xl space-y-6 text-right">
                <!-- Controls & Live KPI Row -->
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-base-200 pb-6">
                    <div>
                        <h3 class="text-lg font-black text-base-content">گزارش جریان وجوه نقد و سود ناخالص عملیاتی</h3>
                        <p class="text-xs text-base-content/60 mt-0.5">محاسبه برخط بر اساس فرمول‌های استانداردهای حسابداری ایران و بهای تمام‌شده میانگین (WAC)</p>
                    </div>

                    <!-- Timeframe Switcher Buttons -->
                    <div class="flex items-center gap-1 bg-base-200 p-1.5 rounded-2xl shrink-0 self-start md:self-auto">
                        <button @click="setChartTimeframe('3m')" :class="chartTimeframe === '3m' ? 'bg-red-600 text-white shadow-sm font-black' : 'text-base-content/70 font-bold hover:text-base-content'" class="px-4 py-1.5 rounded-xl text-xs transition-all">
                            ۳ ماهه
                        </button>
                        <button @click="setChartTimeframe('6m')" :class="chartTimeframe === '6m' ? 'bg-red-600 text-white shadow-sm font-black' : 'text-base-content/70 font-bold hover:text-base-content'" class="px-4 py-1.5 rounded-xl text-xs transition-all">
                            ۶ ماهه
                        </button>
                        <button @click="setChartTimeframe('1y')" :class="chartTimeframe === '1y' ? 'bg-red-600 text-white shadow-sm font-black' : 'text-base-content/70 font-bold hover:text-base-content'" class="px-4 py-1.5 rounded-xl text-xs transition-all">
                            یک‌ساله کامل
                        </button>
                    </div>
                </div>

                <!-- 4 Real-time KPI Cards -->
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 text-right">
                    <div class="p-4 rounded-2xl bg-gradient-to-br from-red-500/10 to-transparent border border-red-500/20">
                        <div class="text-xs text-base-content/60 font-bold">فروش کل دوره</div>
                        <div class="text-xl sm:text-2xl font-black text-red-700 font-mono mt-1">
                            <span x-text="chartTimeframe === '3m' ? '۶,۵۱۵' : (chartTimeframe === '6m' ? '۱۰,۸۴۵' : '۱۷,۳۲۰')"></span>
                            <span class="text-xs font-normal">میلیون تومان</span>
                        </div>
                        <div class="text-[11px] text-red-600 font-bold mt-1 flex items-center gap-1">
                            <span>↑ ۲۲.۴٪</span>
                            <span class="text-base-content/50">رشد دوره</span>
                        </div>
                    </div>

                    <div class="p-4 rounded-2xl bg-gradient-to-br from-teal-500/10 to-transparent border border-teal-500/20">
                        <div class="text-xs text-base-content/60 font-bold">سود ناخالص عملیاتی</div>
                        <div class="text-xl sm:text-2xl font-black text-teal-700 font-mono mt-1">
                            <span x-text="chartTimeframe === '3m' ? '۱,۵۲۵' : (chartTimeframe === '6m' ? '۲,۵۳۵' : '۳,۸۸۵')"></span>
                            <span class="text-xs font-normal">میلیون تومان</span>
                        </div>
                        <div class="text-[11px] text-teal-600 font-bold mt-1 flex items-center gap-1">
                            <span>حاشیه سود: ۲۳.۴٪</span>
                            <span class="text-base-content/50">(WAC)</span>
                        </div>
                    </div>

                    <div class="p-4 rounded-2xl bg-gradient-to-br from-amber-500/10 to-transparent border border-amber-500/20">
                        <div class="text-xs text-base-content/60 font-bold">چک‌های وصولی در موعد</div>
                        <div class="text-xl sm:text-2xl font-black text-amber-700 font-mono mt-1">
                            <span>۹۸.۶٪</span>
                        </div>
                        <div class="text-[11px] text-amber-600 font-bold mt-1 flex items-center gap-1">
                            <span>۰ چک برگشتی</span>
                            <span class="text-base-content/50">با Copilot</span>
                        </div>
                    </div>

                    <div class="p-4 rounded-2xl bg-gradient-to-br from-indigo-500/10 to-transparent border border-indigo-500/20">
                        <div class="text-xs text-base-content/60 font-bold">تاخیر تراز مالیاتی</div>
                        <div class="text-xl sm:text-2xl font-black text-indigo-700 font-mono mt-1">
                            <span>۰ ثانیه</span>
                        </div>
                        <div class="text-[11px] text-indigo-600 font-bold mt-1 flex items-center gap-1">
                            <span>تراز دوطرفه لحظه‌ای</span>
                            <span class="text-base-content/50">۱۰۰٪ معتبر</span>
                        </div>
                    </div>
                </div>

                <!-- Charts Dual Grid -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 pt-2">
                    <!-- Main Bar+Line Chart -->
                    <div class="lg:col-span-2 rounded-2xl bg-base-200/50 p-4 border border-base-300/70">
                        <div class="flex items-center justify-between mb-3 text-xs font-bold text-base-content/70">
                            <span>روند فروش ماهانه و سود ناخالص عملیاتی</span>
                            <span class="badge badge-sm badge-ghost font-mono">واحد: م.تومان</span>
                        </div>
                        <div class="w-full h-72 sm:h-80">
                            <canvas id="neptuneRevenueChart"></canvas>
                        </div>
                    </div>

                    <!-- Doughnut Channels Chart -->
                    <div class="rounded-2xl bg-base-200/50 p-4 border border-base-300/70 flex flex-col justify-between">
                        <div class="flex items-center justify-between mb-2 text-xs font-bold text-base-content/70">
                            <span>سهم کانال‌های درآمدی و فروش</span>
                            <span class="badge badge-sm badge-ghost">تفکیک منابع</span>
                        </div>
                        <div class="w-full h-60 sm:h-64 my-auto">
                            <canvas id="neptuneChannelsChart"></canvas>
                        </div>
                        <div class="text-center pt-2 border-t border-base-300/60 text-[11px] text-base-content/60">
                            تحلیل خودکار توسط دستیار هوش مصنوعی نپتون
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 7. INTERACTIVE ROI & COST SAVINGS CALCULATOR -->
        <section id="calculator" class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            <div class="text-center max-w-3xl mx-auto space-y-4">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-amber-500/10 border border-amber-500/25 text-amber-900 text-xs font-bold">
                    <span>💰</span>
                    <span>محاسبه‌گر شفاف هزینه‌ها و بازگشت سرمایه</span>
                </div>
                <h2 class="text-3xl sm:text-4xl font-black tracking-tight text-base-content">
                    چقدر با مهاجرت به نپتون در هزینه‌های سالانه صرفه‌جویی می‌کنید؟
                </h2>
                <p class="text-sm sm:text-base text-base-content/70">
                    نرم‌افزارهای سنتی هر سال به بهانه‌های مختلف (تمدید پشتیبانی، کاربر شبکه اضافه، ماژول مودیان و...) مبالغ سنگینی دریافت می‌کنند. اسلایدرها را تغییر دهید تا میزان سود خالص سالانه خود را ببینید:
                </p>
            </div>

            <div class="rounded-3xl border border-base-300 bg-base-100 p-6 sm:p-10 shadow-xl grid grid-cols-1 lg:grid-cols-12 gap-8 items-center text-right">
                <!-- Sliders Column (7 cols) -->
                <div class="lg:col-span-7 space-y-8">
                    <!-- Slider 1: Invoices per month -->
                    <div class="space-y-3">
                        <div class="flex items-center justify-between text-xs sm:text-sm">
                            <span class="font-black text-base-content">تعداد فاکتورهای صادره در ماه:</span>
                            <span class="font-mono font-black text-red-600 text-base sm:text-lg bg-red-500/10 px-3 py-1 rounded-xl" x-text="Number(calculator.invoices).toLocaleString('fa-IR') + ' فاکتور'"></span>
                        </div>
                        <input type="range" min="50" max="3000" step="50" x-model.number="calculator.invoices" class="range range-error range-sm" />
                        <div class="flex justify-between text-[11px] text-base-content/40 font-mono">
                            <span>۵۰ فاکتور</span>
                            <span>۱,۵۰۰ فاکتور</span>
                            <span>۳,۰۰۰+ فاکتور</span>
                        </div>
                    </div>

                    <!-- Slider 2: Branches and POS Terminals -->
                    <div class="space-y-3">
                        <div class="flex items-center justify-between text-xs sm:text-sm">
                            <span class="font-black text-base-content">تعداد شعب، صندوق‌ها یا سیستم‌های فعال:</span>
                            <span class="font-mono font-black text-teal-600 text-base sm:text-lg bg-teal-500/10 px-3 py-1 rounded-xl" x-text="Number(calculator.branches).toLocaleString('fa-IR') + ' سیستم / شعبه'"></span>
                        </div>
                        <input type="range" min="1" max="15" step="1" x-model.number="calculator.branches" class="range range-accent range-sm" />
                        <div class="flex justify-between text-[11px] text-base-content/40 font-mono">
                            <span>۱ سیستم (تک‌صندوق)</span>
                            <span>۵ سیستم</span>
                            <span>۱۵ سیستم (زنجیره‌ای)</span>
                        </div>
                    </div>

                    <!-- Savings Breakdown List -->
                    <div class="space-y-3 pt-2 text-xs">
                        <div class="flex items-center justify-between p-3 rounded-xl bg-base-200/60 border border-base-300/50">
                            <div class="flex items-center gap-2">
                                <span class="text-emerald-600 font-bold">✓</span>
                                <span>صرفه‌جویی در هزینه شرکت معتمد و سامانه مودیان (TSP):</span>
                            </div>
                            <span class="font-mono font-bold text-emerald-700" x-text="formatToman(calcMoadianSaved())"></span>
                        </div>
                        <div class="flex items-center justify-between p-3 rounded-xl bg-base-200/60 border border-base-300/50">
                            <div class="flex items-center gap-2">
                                <span class="text-emerald-600 font-bold">✓</span>
                                <span>صرفه‌جویی در لایسنس کاربر شبکه و کلاینت اضافه:</span>
                            </div>
                            <span class="font-mono font-bold text-emerald-700" x-text="formatToman(calcNetworkSaved())"></span>
                        </div>
                        <div class="flex items-center justify-between p-3 rounded-xl bg-base-200/60 border border-base-300/50">
                            <div class="flex items-center gap-2">
                                <span class="text-emerald-600 font-bold">✓</span>
                                <span>صرفه‌جویی در قرارداد پشتیبانی سالانه و بکاپ ابری:</span>
                            </div>
                            <span class="font-mono font-bold text-emerald-700" x-text="formatToman(calcBackupSupportSaved())"></span>
                        </div>
                    </div>
                </div>

                <!-- Result Savings Card (5 cols) -->
                <div class="lg:col-span-5 rounded-3xl bg-gradient-to-br from-red-800 to-rose-950 text-white p-6 sm:p-8 space-y-6 shadow-2xl border border-red-500/30 text-center">
                    <div class="space-y-2">
                        <span class="badge badge-warning badge-sm font-bold text-slate-950">صرفه‌جویی قطعی تضمین‌شده</span>
                        <div class="text-xs text-amber-200/90 font-bold">مجموع پول ذخیره‌شده در جیب شما در هر سال:</div>
                        <div class="text-3xl sm:text-4xl font-black text-amber-300 font-mono tracking-tight pt-1" x-text="formatToman(calcTotalSaved())"></div>
                    </div>

                    <div class="p-4 rounded-2xl bg-white/10 border border-white/10 text-xs text-white/90 leading-relaxed text-right space-y-2">
                        <div class="flex items-center gap-1.5 font-bold text-white">
                            <span>⚡</span>
                            <span>چرا نپتون این هزینه‌ها را به صفر رساند؟</span>
                        </div>
                        <p class="text-[11px] text-white/80">
                            در نپتون سامانه مودیان مستقیم است، اتصال شبکه از طریق مرورگر بدون نصب انجام می‌شود، و بکاپ به صورت امن و صفر-دانش روی تلگرام شما ذخیره می‌گردد.
                        </p>
                    </div>

                    <div class="space-y-2 pt-1">
                        <button @click="trialModalOpen = true" class="btn bg-amber-400 hover:bg-amber-300 text-slate-950 w-full rounded-2xl font-black text-xs shadow-lg shadow-amber-500/20 hover:scale-[1.02] transition-transform border-0">
                            دریافت لایسنس تستی و شروع صرفه‌جویی 🎁
                        </button>
                        <a href="#pricing" class="btn btn-ghost btn-sm text-amber-200 text-xs font-bold w-full">
                            مشاهده تعرفه پکیج‌ها ↓
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- 8. 16 SPECIALIZED INDUSTRIES SHOWCASE -->
        <section id="industries" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            <div class="text-center max-w-3xl mx-auto space-y-4">
                <span class="badge badge-error badge-outline text-xs font-bold px-3 py-1">تخصصی برای شغل شما</span>
                <h2 class="text-3xl sm:text-4xl font-black tracking-tight text-base-content">
                    ۱۶ صنف تخصصی با فرمول‌ها و محاسبات بومی بازار
                </h2>
                <p class="text-sm sm:text-base text-base-content/70">
                    نیازی به خرید ماژول‌های جداگانه یا شخصی‌سازی‌های پرهزینه ندارید؛ نپتون فرمول‌های ریاضی و استانداردهای صنف شما را می‌شناسد.
                </p>
            </div>

            <!-- Industry Cards Grid -->
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
                <div class="p-5 rounded-3xl bg-base-100 border border-base-300 hover:border-amber-400/60 hover:shadow-md transition space-y-2.5">
                    <div class="text-3xl">🟡</div>
                    <h4 class="font-black text-base text-base-content">طلا، جواهر و نقره</h4>
                    <p class="text-xs text-base-content/70 leading-relaxed">محاسبه مظنه، عیار ۷۵۰، تبدیل به ۱۸ عیار، اجرت درصدی یا وزنی، سود و مالیات قانون جدید ارزش افزوده طلا.</p>
                    <div class="badge badge-sm badge-warning font-mono text-[10px]">فرمول مظنه و سوت</div>
                </div>

                <div class="p-5 rounded-3xl bg-base-100 border border-base-300 hover:border-slate-400/60 hover:shadow-md transition space-y-2.5">
                    <div class="text-3xl">🏗️</div>
                    <h4 class="font-black text-base text-base-content">آهن و مقاطع فولادی</h4>
                    <p class="text-xs text-base-content/70 leading-relaxed">فروش شاخه‌ای، بندیل، کلاف، جدول اشتال وزنی میلگرد و تیرآهن، و باسکول با کسر ناخالصی.</p>
                    <div class="badge badge-sm badge-neutral font-mono text-[10px]">محاسبه بندیل و اشتال</div>
                </div>

                <div class="p-5 rounded-3xl bg-base-100 border border-base-300 hover:border-emerald-400/60 hover:shadow-md transition space-y-2.5">
                    <div class="text-3xl">🧱</div>
                    <h4 class="font-black text-base text-base-content">مصالح، سیمان و بتن</h4>
                    <p class="text-xs text-base-content/70 leading-relaxed">فرمول پاکت به تن، بارنامه کرایه حمل، ضایعات تخلیه، بارگیری تریلی و مخلوط بتن آماده.</p>
                    <div class="badge badge-sm badge-success font-mono text-[10px]">تبدیل کیسه به تن</div>
                </div>

                <div class="p-5 rounded-3xl bg-base-100 border border-base-300 hover:border-rose-400/60 hover:shadow-md transition space-y-2.5">
                    <div class="text-3xl">🎂</div>
                    <h4 class="font-black text-base text-base-content">قنادی، شیرینی و خشکبار</h4>
                    <p class="text-xs text-base-content/70 leading-relaxed">کسر خودکار وزن جعبه و دیس، اتصال مستقیم به ترازوی بارکدزن دیجیتال و فروش وزنی فله.</p>
                    <div class="badge badge-sm badge-secondary font-mono text-[10px]">ترازوی دیجیتال و ته‌وزن</div>
                </div>

                <div class="p-5 rounded-3xl bg-base-100 border border-base-300 hover:border-orange-400/60 hover:shadow-md transition space-y-2.5">
                    <div class="text-3xl">☕</div>
                    <h4 class="font-black text-base text-base-content">کافه، رستوران و فست‌فود</h4>
                    <p class="text-xs text-base-content/70 leading-relaxed">مدیریت میزها، پرینت مجزای فیش آشپزخانه و بار گرم، سفارش‌گیر تبلتی گارسون و اسنپ‌فود.</p>
                    <div class="badge badge-sm badge-warning font-mono text-[10px]">میز و آشپزخانه LAN</div>
                </div>

                <div class="p-5 rounded-3xl bg-base-100 border border-base-300 hover:border-teal-400/60 hover:shadow-md transition space-y-2.5">
                    <div class="text-3xl">🛒</div>
                    <h4 class="font-black text-base text-base-content">سوپرمارکت و هایپرمارکت</h4>
                    <p class="text-xs text-base-content/70 leading-relaxed">بارکدخوان پرسرعت، بسته‌بندی، تاریخ انقضا، پروموشن تخفیف پلکانی و اتصال به کارتخوان POS.</p>
                    <div class="badge badge-sm badge-info font-mono text-[10px]">بارکدخوان بی‌درنگ</div>
                </div>

                <div class="p-5 rounded-3xl bg-base-100 border border-base-300 hover:border-blue-400/60 hover:shadow-md transition space-y-2.5">
                    <div class="text-3xl">💊</div>
                    <h4 class="font-black text-base text-base-content">داروخانه و تجهیزات پزشکی</h4>
                    <p class="text-xs text-base-content/70 leading-relaxed">سری ساخت و ردیابی لات (LOT/Batch)، تاریخ انقضا، محاسبه سهم بیمه و تعرفه خدمات دارویی.</p>
                    <div class="badge badge-sm badge-primary font-mono text-[10px]">سهم بیمه و بچ‌نامبر</div>
                </div>

                <div class="p-5 rounded-3xl bg-base-100 border border-base-300 hover:border-purple-400/60 hover:shadow-md transition space-y-2.5">
                    <div class="text-3xl">🚗</div>
                    <h4 class="font-black text-base text-base-content">لوازم یدکی و قطعات خودرو</h4>
                    <p class="text-xs text-base-content/70 leading-relaxed">جستجوی پارت نامبر (Part Number)، کد فنی، خودروهای سازگار و قطعات معادل اورجینال/شرکتی.</p>
                    <div class="badge badge-sm badge-accent font-mono text-[10px]">پارت نامبر و خودروی سازگار</div>
                </div>

                <div class="p-5 rounded-3xl bg-base-100 border border-base-300 hover:border-cyan-400/60 hover:shadow-md transition space-y-2.5">
                    <div class="text-3xl">📱</div>
                    <h4 class="font-black text-base text-base-content">موبایل و لوازم دیجیتال</h4>
                    <p class="text-xs text-base-content/70 leading-relaxed">ثبت و ردیابی شماره سریال IMEI دستگاه، وضعیت رجیستری همتا، و ثبت گارانتی و مهلت تست.</p>
                    <div class="badge badge-sm badge-info font-mono text-[10px]">ردیابی IMEI و همتا</div>
                </div>

                <div class="p-5 rounded-3xl bg-base-100 border border-base-300 hover:border-pink-400/60 hover:shadow-md transition space-y-2.5">
                    <div class="text-3xl">👔</div>
                    <h4 class="font-black text-base text-base-content">پوشاک، کیف و کفش</h4>
                    <p class="text-xs text-base-content/70 leading-relaxed">ماتریس دوبعدی سایزبندی و رنگ‌بندی، چاپ بارکد اتیکت، و تعریف فصل و برند البسه.</p>
                    <div class="badge badge-sm badge-secondary font-mono text-[10px]">ماتریس سایز و رنگ</div>
                </div>

                <div class="p-5 rounded-3xl bg-base-100 border border-base-300 hover:border-amber-400/60 hover:shadow-md transition space-y-2.5">
                    <div class="text-3xl">📺</div>
                    <h4 class="font-black text-base text-base-content">لوازم خانگی و صوتی‌تصویری</h4>
                    <p class="text-xs text-base-content/70 leading-relaxed">فروش اقساطی، چک‌های دوره‌ای با محاسبه بهره کارمزد، و خدمات نصب و کارت طلایی گارانتی.</p>
                    <div class="badge badge-sm badge-warning font-mono text-[10px]">قرارداد اقساط و ضامن</div>
                </div>

                <div class="p-5 rounded-3xl bg-base-100 border border-base-300 hover:border-red-400/60 hover:shadow-md transition space-y-2.5">
                    <div class="text-3xl">🧶</div>
                    <h4 class="font-black text-base text-base-content">فرش، موکت و پارچه</h4>
                    <p class="text-xs text-base-content/70 leading-relaxed">محاسبه متر مربع، اندازه قواره طاقه، ریشه و سرطاقه، شانه و تراکم فرش و منسوجات.</p>
                    <div class="badge badge-sm badge-neutral font-mono text-[10px]">متر مربع و طاقه</div>
                </div>

                <div class="p-5 rounded-3xl bg-base-100 border border-base-300 hover:border-slate-400/60 hover:shadow-md transition space-y-2.5">
                    <div class="text-3xl">🔧</div>
                    <h4 class="font-black text-base text-base-content">تعمیرگاه و خدمات خودرو</h4>
                    <p class="text-xs text-base-content/70 leading-relaxed">پذیرش خودرو با پلاک، شرح عیب، صدور پیش‌فاکتور اجرت مکانیک و قطعات مصرفی با تایید پیامکی.</p>
                    <div class="badge badge-sm badge-primary font-mono text-[10px]">پلاک خودرو و قبض پذیرش</div>
                </div>

                <div class="p-5 rounded-3xl bg-base-100 border border-base-300 hover:border-emerald-400/60 hover:shadow-md transition space-y-2.5">
                    <div class="text-3xl">📚</div>
                    <h4 class="font-black text-base text-base-content">لوازم‌التحریر و کتاب</h4>
                    <p class="text-xs text-base-content/70 leading-relaxed">جستجوی شابک (ISBN)، بسته و جین، ناشران و مؤلفان، و بن‌های خرید دانش‌آموزی.</p>
                    <div class="badge badge-sm badge-success font-mono text-[10px]">جستجوی شابک (ISBN)</div>
                </div>

                <div class="p-5 rounded-3xl bg-base-100 border border-base-300 hover:border-indigo-400/60 hover:shadow-md transition space-y-2.5">
                    <div class="text-3xl">🚚</div>
                    <h4 class="font-black text-base text-base-content">پخش مویرگی و ویزیتوری</h4>
                    <p class="text-xs text-base-content/70 leading-relaxed">انبار ماشین، مسیربندی ویزیتورها، کاتالوگ فروش تبلت اندروید و فاکتور فوری با تسویه چک/نقدی.</p>
                    <div class="badge badge-sm badge-accent font-mono text-[10px]">انبار ماشین و تبلت ویزیتور</div>
                </div>

                <div class="p-5 rounded-3xl bg-base-100 border border-base-300 hover:border-teal-400/60 hover:shadow-md transition space-y-2.5">
                    <div class="text-3xl">⚙️</div>
                    <h4 class="font-black text-base text-base-content">تولیدی و کارگاهی</h4>
                    <p class="text-xs text-base-content/70 leading-relaxed">فرمول ساخت و درخت محصول (BOM)، کسر خودکار مواد اولیه از انبار و محاسبه دقیق بهای تمام‌شده کالا.</p>
                    <div class="badge badge-sm badge-info font-mono text-[10px]">درخت محصول (BOM)</div>
                </div>
            </div>
        </section>

        <!-- 9. HEAD-TO-HEAD COMPARISON TABLE -->
        <section id="comparison" class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            <div class="text-center max-w-3xl mx-auto space-y-4">
                <span class="badge badge-error badge-outline text-xs font-bold px-3 py-1">مقایسه بی‌طرفانه</span>
                <h2 class="text-3xl sm:text-4xl font-black tracking-tight text-base-content">
                    چرا نپتون از هلو، سپیدار و دشت سبقت گرفت؟
                </h2>
                <p class="text-sm sm:text-base text-base-content/70">
                    جدول مقایسه قابلیت‌ها و هزینه‌های مالکیت نپتون در مقایسه با نرم‌افزارهای سنتی بازار:
                </p>
            </div>

            <div class="overflow-x-auto rounded-3xl border border-base-300 bg-base-100 shadow-md">
                <table class="table w-full text-right">
                    <thead>
                        <tr class="bg-base-200/80 text-xs font-black text-base-content border-b border-base-300">
                            <th class="py-4 px-6 text-sm">قابلیت و معیار ارزیابی</th>
                            <th class="py-4 px-6 text-red-700 font-black text-base bg-red-500/10">نرم‌افزار مدرن «نپتون»</th>
                            <th class="py-4 px-6 text-base-content/70">نرم‌افزار هلو</th>
                            <th class="py-4 px-6 text-base-content/70">سپیدار سیستم</th>
                            <th class="py-4 px-6 text-base-content/70">نرم‌افزار دشت</th>
                        </tr>
                    </thead>
                    <tbody class="text-xs sm:text-sm divide-y divide-base-200">
                        <tr>
                            <td class="font-bold py-4 px-6">ارسال به سامانه مودیان</td>
                            <td class="py-4 px-6 font-black text-red-700 bg-red-500/10">✓ ۱۰۰٪ رایگان و دائمی (همه پلن‌ها)</td>
                            <td class="py-4 px-6 text-rose-600">✗ ماژول جداگانه سالانه</td>
                            <td class="py-4 px-6 text-rose-600">✗ ماژول گران‌قیمت با پشتیبانی</td>
                            <td class="py-4 px-6 text-rose-600">✗ ماژول سالانه اشتراکی</td>
                        </tr>
                        <tr>
                            <td class="font-bold py-4 px-6">کارکرد ۱۰۰٪ آفلاین اول</td>
                            <td class="py-4 px-6 font-black text-red-700 bg-red-500/10">✓ بله (بدون نیاز به اینترنت)</td>
                            <td class="py-4 px-6 text-amber-600">△ آفلاین اما بدون سینک مدرن</td>
                            <td class="py-4 px-6 text-amber-600">△ نیازمند سرور و شبکه محلی</td>
                            <td class="py-4 px-6 text-amber-600">△ وابسته به ارتباط شبکه</td>
                        </tr>
                        <tr>
                            <td class="font-bold py-4 px-6">بکاپ اتوماتیک ۳-۲-۱ به فلش و تلگرام</td>
                            <td class="py-4 px-6 font-black text-red-700 bg-red-500/10">✓ بله، اتوماتیک با رمزنگاری AES-256</td>
                            <td class="py-4 px-6 text-rose-600">✗ دستی، روی همان هارد دیسک</td>
                            <td class="py-4 px-6 text-amber-600">△ نیازمند ادمین شبکه و SQL</td>
                            <td class="py-4 px-6 text-rose-600">✗ دستی بدون ارسال تلگرام</td>
                        </tr>
                        <tr>
                            <td class="font-bold py-4 px-6">نوع قفل لایسنس</td>
                            <td class="py-4 px-6 font-black text-red-700 bg-red-500/10">✓ دیجیتال Ed25519 امن بدون قطعه USB</td>
                            <td class="py-4 px-6 text-rose-600">✗ دانگل سخت‌افزاری شکننده</td>
                            <td class="py-4 px-6 text-rose-600">✗ قفل سخت‌افزاری و هزینه تعویض</td>
                            <td class="py-4 px-6 text-amber-600">△ قفل سخت‌افزاری/اینترنتی</td>
                        </tr>
                        <tr>
                            <td class="font-bold py-4 px-6">دستیار مالی هوش مصنوعی (AI Copilot)</td>
                            <td class="py-4 px-6 font-black text-red-700 bg-red-500/10">✓ دارد (تحلیل سود، نقدینگی و چک)</td>
                            <td class="py-4 px-6 text-rose-600">✗ ندارد</td>
                            <td class="py-4 px-6 text-rose-600">✗ ندارد</td>
                            <td class="py-4 px-6 text-rose-600">✗ ندارد</td>
                        </tr>
                        <tr>
                            <td class="font-bold py-4 px-6">ارزیابی انبار به نرخ دلار روز</td>
                            <td class="py-4 px-6 font-black text-red-700 bg-red-500/10">✓ دارد (محاسبه سود واقعی تورمی)</td>
                            <td class="py-4 px-6 text-rose-600">✗ ندارد</td>
                            <td class="py-4 px-6 text-amber-600">△ فقط در پلن گران ارزی</td>
                            <td class="py-4 px-6 text-rose-600">✗ ندارد</td>
                        </tr>
                        <tr>
                            <td class="font-bold py-4 px-6">به‌روزرسانی نرم‌افزار</td>
                            <td class="py-4 px-6 font-black text-red-700 bg-red-500/10">✓ اتومیک با ۱ کلیک + بازگشت اضطراری</td>
                            <td class="py-4 px-6 text-rose-600">✗ نیازمند نصاب، CD یا دردسر پشتیبانی</td>
                            <td class="py-4 px-6 text-amber-600">△ بسته‌های حجیم آپدیت سالانه</td>
                            <td class="py-4 px-6 text-amber-600">△ اینترنتی محدود</td>
                        </tr>
                        <tr>
                            <td class="font-bold py-4 px-6">هزینه کاربر و سیستم اضافه در شبکه</td>
                            <td class="py-4 px-6 font-black text-red-700 bg-red-500/10">✓ کاملاً رایگان (بدون نصب، اتصال با مرورگر)</td>
                            <td class="py-4 px-6 text-rose-600">✗ کیت شبکه ۳ تا ۳۷ میلیون تومان</td>
                            <td class="py-4 px-6 text-rose-600">✗ ۲۰ میلیون تومان به ازای هر سیستم!</td>
                            <td class="py-4 px-6 text-rose-600">✗ ۳.۵ تا ۱۰ میلیون تومان</td>
                        </tr>
                        <tr>
                            <td class="font-bold py-4 px-6">مدیریت شعب و انتقال هوشمند بین‌انبارها</td>
                            <td class="py-4 px-6 font-black text-red-700 bg-red-500/10">✓ انبار مرکزی + انبار شعب + رزرو و بالانس WAC</td>
                            <td class="py-4 px-6 text-rose-600">✗ نیازمند ماژول چندانبار جداگانه</td>
                            <td class="py-4 px-6 text-amber-600">△ نیازمند بسته گران شعب و انبار</td>
                            <td class="py-4 px-6 text-rose-600">✗ فقط تک‌شعبه و انبار ساده</td>
                        </tr>
                        <tr>
                            <td class="font-bold py-4 px-6">زمان یادگیری کاربر عادی</td>
                            <td class="py-4 px-6 font-black text-red-700 bg-red-500/10">✓ کمتر از ۱۵ دقیقه</td>
                            <td class="py-4 px-6 text-rose-600">✗ نیازمند دوره‌های چند هفته‌ای</td>
                            <td class="py-4 px-6 text-rose-600">✗ نیازمند حسابدار مسلط به کدینگ</td>
                            <td class="py-4 px-6 text-amber-600">△ چند روز</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- 10. 5 COMMERCIAL PLANS & PRICING -->
        <section id="pricing" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-14">
            <div class="text-center max-w-3xl mx-auto space-y-4">
                <span class="badge badge-error badge-outline text-xs font-bold px-3 py-1">قیمت‌گذاری شفاف و عادلانه</span>
                <h2 class="text-3xl sm:text-4xl font-black tracking-tight text-base-content">
                    ۵ پکیج تجاری متناسب با مقیاس کسب‌وکار شما
                </h2>
                <p class="text-sm sm:text-base text-base-content/70">
                    بدون هزینه‌های پنهان؛ لایسنس مادام‌العمر با به‌روزرسانی‌های هوشمند، همراه با دوره آزمایشی رایگان ۱۴ روزه.
                </p>
            </div>

            <!-- Plans Cards Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
                <!-- 1. Shop / Basic -->
                <div class="rounded-3xl bg-base-100 border border-base-300 p-6 flex flex-col justify-between hover:shadow-lg transition space-y-6">
                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <span class="badge badge-ghost font-bold text-xs">پکیج اول</span>
                            <span class="text-xl">🏪</span>
                        </div>
                        <div>
                            <h3 class="text-xl font-black text-base-content">اصناف و فروشگاهی</h3>
                            <p class="text-xs text-base-content/60 mt-1">مخصوص مغازه‌ها، فروشگاه‌ها و خرده‌فروشی‌ها</p>
                        </div>
                        <div class="pt-2">
                            <div class="text-2xl font-black text-red-600 font-mono">۵,۰۰۰,۰۰۰</div>
                            <div class="text-xs text-base-content/60">تومان (دائمی / مادام‌العمر)</div>
                        </div>
                        <ul class="text-xs space-y-2 text-base-content/80 pt-2 border-t border-base-200">
                            <li class="flex items-center gap-1.5"><span class="text-emerald-500">✓</span> ۱ کاربر همزمان</li>
                            <li class="flex items-center gap-1.5"><span class="text-emerald-500">✓</span> ۱ شرکت / صنف فعال</li>
                            <li class="flex items-center gap-1.5 font-bold text-red-700"><span class="text-red-500">✓</span> سامانه مودیان رایگان</li>
                            <li class="flex items-center gap-1.5"><span class="text-emerald-500">✓</span> اتصال به کارتخوان PC-POS</li>
                            <li class="flex items-center gap-1.5"><span class="text-emerald-500">✓</span> بکاپ اتوماتیک به تلگرام</li>
                        </ul>
                    </div>
                    <button @click="openOrder('shop')" class="btn btn-outline btn-error w-full rounded-2xl font-bold text-xs">
                        انتخاب و خرید آنلاین
                    </button>
                </div>

                <!-- 2. Commercial / Professional -->
                <div class="rounded-3xl bg-base-100 border-2 border-red-600 p-6 flex flex-col justify-between shadow-xl shadow-red-500/10 relative space-y-6">
                    <div class="absolute -top-3 left-1/2 -translate-x-1/2 badge badge-error text-white text-[10px] font-black px-3 py-1 shadow">
                        پیشنهاد ویژه بازار
                    </div>
                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <span class="badge badge-error text-white font-bold text-xs">پکیج دوم</span>
                            <span class="text-xl">💼</span>
                        </div>
                        <div>
                            <h3 class="text-xl font-black text-base-content">تجاری و شرکتی</h3>
                            <p class="text-xs text-base-content/60 mt-1">بازرگانی‌ها، عمده‌فروشان و شرکت‌های متوسط</p>
                        </div>
                        <div class="pt-2">
                            <div class="text-2xl font-black text-red-600 font-mono">۱۵,۰۰۰,۰۰۰</div>
                            <div class="text-xs text-base-content/60">تومان (دائمی / مادام‌العمر)</div>
                        </div>
                        <ul class="text-xs space-y-2 text-base-content/80 pt-2 border-t border-base-200">
                            <li class="flex items-center gap-1.5"><span class="text-emerald-500">✓</span> تا ۳ کاربر همزمان</li>
                            <li class="flex items-center gap-1.5"><span class="text-emerald-500">✓</span> ۳ شرکت + ۲ صنف فعال</li>
                            <li class="flex items-center gap-1.5 font-bold text-red-700"><span class="text-red-500">✓</span> چندارزی و دلاریابی روز</li>
                            <li class="flex items-center gap-1.5"><span class="text-emerald-500">✓</span> مراکز هزینه و پروژه‌ها</li>
                            <li class="flex items-center gap-1.5"><span class="text-emerald-500">✓</span> پیش‌فاکتور و سود فاکتور</li>
                            <li class="flex items-center gap-1.5"><span class="text-emerald-500">✓</span> مغایرت‌گیری هوشمند بانک</li>
                        </ul>
                    </div>
                    <button @click="openOrder('commercial')" class="btn btn-error text-white w-full rounded-2xl font-black text-xs shadow-md shadow-red-600/30">
                        خرید پکیج تجاری ⚡
                    </button>
                </div>

                <!-- 3. Distribution -->
                <div class="rounded-3xl bg-base-100 border border-base-300 p-6 flex flex-col justify-between hover:shadow-lg transition space-y-6">
                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <span class="badge badge-ghost font-bold text-xs">پکیج سوم</span>
                            <span class="text-xl">🚚</span>
                        </div>
                        <div>
                            <h3 class="text-xl font-black text-base-content">پخش مویرگی و ویزیتور</h3>
                            <p class="text-xs text-base-content/60 mt-1">شرکت‌های پخش مواد غذایی، دارویی و کالا</p>
                        </div>
                        <div class="pt-2">
                            <div class="text-2xl font-black text-red-600 font-mono">۳۵,۰۰۰,۰۰۰</div>
                            <div class="text-xs text-base-content/60">تومان (دائمی / مادام‌العمر)</div>
                        </div>
                        <ul class="text-xs space-y-2 text-base-content/80 pt-2 border-t border-base-200">
                            <li class="flex items-center gap-1.5"><span class="text-emerald-500">✓</span> ۵ کاربر دسکتاپ + تبلت‌ها</li>
                            <li class="flex items-center gap-1.5"><span class="text-emerald-500">✓</span> انبار ماشین و حواله بارگیری</li>
                            <li class="flex items-center gap-1.5"><span class="text-emerald-500">✓</span> مسیربندی و کاتالوگ تبلت</li>
                            <li class="flex items-center gap-1.5"><span class="text-emerald-500">✓</span> پورسانت ویزیتور و موزع</li>
                            <li class="flex items-center gap-1.5"><span class="text-emerald-500">✓</span> ۱۶ صنف فعال بدون محدودیت</li>
                        </ul>
                    </div>
                    <button @click="openOrder('distribution')" class="btn btn-outline btn-error w-full rounded-2xl font-bold text-xs">
                        انتخاب و خرید آنلاین
                    </button>
                </div>

                <!-- 4. Manufacturing -->
                <div class="rounded-3xl bg-base-100 border border-base-300 p-6 flex flex-col justify-between hover:shadow-lg transition space-y-6">
                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <span class="badge badge-ghost font-bold text-xs">پکیج چهارم</span>
                            <span class="text-xl">⚙️</span>
                        </div>
                        <div>
                            <h3 class="text-xl font-black text-base-content">تولیدی و صنعتی</h3>
                            <p class="text-xs text-base-content/60 mt-1">کارگاه‌ها، کارخانه‌ها و واحدهای مونتاژ</p>
                        </div>
                        <div class="pt-2">
                            <div class="text-2xl font-black text-red-600 font-mono">۵۰,۰۰۰,۰۰۰</div>
                            <div class="text-xs text-base-content/60">تومان (دائمی / مادام‌العمر)</div>
                        </div>
                        <ul class="text-xs space-y-2 text-base-content/80 pt-2 border-t border-base-200">
                            <li class="flex items-center gap-1.5"><span class="text-emerald-500">✓</span> تا ۸ کاربر همزمان</li>
                            <li class="flex items-center gap-1.5"><span class="text-emerald-500">✓</span> درخت محصول و فرمول BOM</li>
                            <li class="flex items-center gap-1.5 font-bold text-red-700"><span class="text-red-500">✓</span> محاسبه بهای تمام‌شده WAC</li>
                            <li class="flex items-center gap-1.5"><span class="text-emerald-500">✓</span> کسر خودکار مواد اولیه</li>
                            <li class="flex items-center gap-1.5"><span class="text-emerald-500">✓</span> سربار، دستمزد و ضایعات</li>
                        </ul>
                    </div>
                    <button @click="openOrder('manufacturing')" class="btn btn-outline btn-error w-full rounded-2xl font-bold text-xs">
                        انتخاب و خرید آنلاین
                    </button>
                </div>

                <!-- 5. Enterprise -->
                <div class="rounded-3xl bg-base-100 border border-base-300 p-6 flex flex-col justify-between hover:shadow-lg transition space-y-6">
                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <span class="badge badge-ghost font-bold text-xs">پکیج پنجم</span>
                            <span class="text-xl">🏛️</span>
                        </div>
                        <div>
                            <h3 class="text-xl font-black text-base-content">هلدینگ و چندشرکتی</h3>
                            <p class="text-xs text-base-content/60 mt-1">گروه شرکت‌ها، هلدینگ‌ها و سازمان‌ها</p>
                        </div>
                        <div class="pt-2">
                            <div class="text-2xl font-black text-red-600 font-mono">۸۵,۰۰۰,۰۰۰</div>
                            <div class="text-xs text-base-content/60">تومان (دائمی / نامحدود)</div>
                        </div>
                        <ul class="text-xs space-y-2 text-base-content/80 pt-2 border-t border-base-200">
                            <li class="flex items-center gap-1.5"><span class="text-emerald-500">✓</span> کاربران نامحدود در شبکه</li>
                            <li class="flex items-center gap-1.5"><span class="text-emerald-500">✓</span> شرکت‌ها و سال‌های مالی نامحدود</li>
                            <li class="flex items-center gap-1.5"><span class="text-emerald-500">✓</span> تراز تلفیقی هلدینگ</li>
                            <li class="flex items-center gap-1.5 font-bold text-red-700"><span class="text-red-500">✓</span> پشتیبانی اختصاصی VIP ۲۴/۷</li>
                            <li class="flex items-center gap-1.5"><span class="text-emerald-500">✓</span> استقرار حضوری و آموزش پرسنل</li>
                        </ul>
                    </div>
                    <button @click="openOrder('enterprise')" class="btn btn-outline btn-error w-full rounded-2xl font-bold text-xs">
                        انتخاب و خرید آنلاین
                    </button>
                </div>
            </div>
        </section>

        <!-- 11. 3-2-1 BACKUP ENGINE -->
        <section id="backup-engine" class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            <div class="text-center max-w-3xl mx-auto space-y-4">
                <span class="badge badge-error badge-outline text-xs font-bold px-3 py-1">آرامش خاطر ۱۰۰٪</span>
                <h2 class="text-3xl sm:text-4xl font-black tracking-tight text-base-content">
                    چگونه معماری ۳-۲-۱ نپتون، اسناد مالی شما را جاودانه می‌کند؟
                </h2>
                <p class="text-sm sm:text-base text-base-content/70">
                    برخلاف نرم‌افزارهای قدیمی که با یک خرابی هارد یا سرقت سیستم، حاصل سال‌ها زحمت حسابدار دود می‌شود:
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-right">
                <div class="p-6 rounded-3xl bg-base-100 border border-base-300 space-y-3">
                    <div class="w-10 h-10 rounded-xl bg-red-500/10 text-red-600 flex items-center justify-center font-black">۱</div>
                    <h4 class="font-black text-base text-base-content">نسخه محلی اول (روی سیستم)</h4>
                    <p class="text-xs text-base-content/70 leading-relaxed">
                        داده‌ها با بالاترین سرعت روی حافظه SSD سیستم شما ذخیره و پردازش می‌شوند. تمامی فیلدهای حساس با کلید محلی رمزنگاری شده‌اند.
                    </p>
                </div>
                <div class="p-6 rounded-3xl bg-base-100 border border-base-300 space-y-3">
                    <div class="w-10 h-10 rounded-xl bg-teal-500/10 text-teal-600 flex items-center justify-center font-black">۲</div>
                    <h4 class="font-black text-base text-base-content">کپی اتوماتیک به فلش (هنگام خروج)</h4>
                    <p class="text-xs text-base-content/70 leading-relaxed">
                        هر بار که دکمه خروج را می‌زنید، نپتون بدون معطلی یک پکیج جامع `.neptune` را روی فلش‌مموری متصل به سیستم کپی می‌کند تا همیشه یک نسخه فیزیکی همراه داشته باشید.
                    </p>
                </div>
                <div class="p-6 rounded-3xl bg-base-100 border border-base-300 space-y-3">
                    <div class="w-10 h-10 rounded-xl bg-cyan-500/10 text-cyan-600 flex items-center justify-center font-black">۳</div>
                    <h4 class="font-black text-base text-base-content">ارسال صفر-دانش به تلگرام مدیر</h4>
                    <p class="text-xs text-base-content/70 leading-relaxed">
                        نپتون نسخه فشرده پایگاه‌داده و اسناد را به چت تلگرام خصوصی شما دیسپچ می‌کند. حتی اگر مغازه یا دفتر کار دچار سرقت یا آتش‌سوزی شود، تمام اسناد در تلگرام شما محفوظ است.
                    </p>
                </div>
            </div>
        </section>

        <!-- 12. CUSTOMER TESTIMONIALS (بخش نظرات مشتریان الهام از هلو) -->
        <section id="testimonials" class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            <div class="text-center max-w-3xl mx-auto space-y-3">
                <span class="badge badge-error badge-outline text-xs font-bold px-3 py-1">صدای مشتریان نپتون</span>
                <h2 class="text-3xl sm:text-4xl font-black tracking-tight text-base-content">
                    نظرات اصناف و مدیران مالی
                </h2>
                <p class="text-sm sm:text-base text-base-content/70">
                    تجربه واقعی کسب‌وکارهایی که با نپتون خیالی آسوده از حساب‌وکتاب دارند:
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-right">
                <!-- Testimonial 1 -->
                <div class="card bg-base-100 border border-base-300 p-6 rounded-3xl shadow-sm hover:shadow-md transition space-y-4 relative overflow-hidden">
                    <div class="text-5xl font-serif text-red-500/30 font-black leading-none">”</div>
                    <p class="text-xs text-base-content/80 leading-relaxed font-medium">
                        «سامانه مودیان نپتون به شکل مستقیم و بدون شرکت معتمد سالانه بیش از ۴۰ میلیون تومان هزینه واسطه‌ها رو برای ما صفر کرد. ارسال فاکتورها فقط با یک کلیک انجام می‌شه و نیازی به هیچ دردسری نداریم.»
                    </p>
                    <div class="border-t border-base-200 pt-3 flex items-center justify-between">
                        <div>
                            <div class="font-black text-xs text-base-content">دکتر احسان شمس</div>
                            <div class="text-[11px] text-base-content/50">مدیر مالی هلدینگ بازرگانی پارس</div>
                        </div>
                        <span class="badge badge-sm badge-error badge-outline font-bold text-[10px]">بازرگانی</span>
                    </div>
                </div>

                <!-- Testimonial 2 -->
                <div class="card bg-base-100 border border-base-300 p-6 rounded-3xl shadow-sm hover:shadow-md transition space-y-4 relative overflow-hidden">
                    <div class="text-5xl font-serif text-red-500/30 font-black leading-none">”</div>
                    <p class="text-xs text-base-content/80 leading-relaxed font-medium">
                        «توی صنف طلا، فرمول‌های مظنه و عیار ۷۵۰ فوق‌العاده حساسه. نپتون از روز اول این استاندارد رو می‌شناخت. سرعت صندوق و بکاپ اتوماتیک به تلگرام هم آرامش خاطر کامل به ما داده.»
                    </p>
                    <div class="border-t border-base-200 pt-3 flex items-center justify-between">
                        <div>
                            <div class="font-black text-xs text-base-content">حاج مهدی رسولی</div>
                            <div class="text-[11px] text-base-content/50">گالری طلا و جواهر رسولی (بازار تهران)</div>
                        </div>
                        <span class="badge badge-sm badge-warning badge-outline font-bold text-[10px]">طلا و جواهر</span>
                    </div>
                </div>

                <!-- Testimonial 3 -->
                <div class="card bg-base-100 border border-base-300 p-6 rounded-3xl shadow-sm hover:shadow-md transition space-y-4 relative overflow-hidden">
                    <div class="text-5xl font-serif text-red-500/30 font-black leading-none">”</div>
                    <p class="text-xs text-base-content/80 leading-relaxed font-medium">
                        «ما ۵ شعبه فعال داریم؛ قابلیت انتقال کالا با مکانیزم رزرو و عدم پرداخت هزینه کاربر شبکه وب نپتون باعث شد هزینه‌های توسعه نرم‌افزار شعب جدید ما کاملاً صفر بشه.»
                    </p>
                    <div class="border-t border-base-200 pt-3 flex items-center justify-between">
                        <div>
                            <div class="font-black text-xs text-base-content">مهندس رضا اسدی</div>
                            <div class="text-[11px] text-base-content/50">فروشگاه‌های زنجیره‌ای برادران اسدی</div>
                        </div>
                        <span class="badge badge-sm badge-info badge-outline font-bold text-[10px]">چندشعبه‌ای</span>
                    </div>
                </div>
            </div>
        </section>

                <!-- 13. CUSTOMER SUPPORT & ADVISORY DESK (میز آموزش، استقرار و صدای مشتری نپتون) -->
        <section id="support-desk" class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="rounded-3xl bg-base-100 border border-base-300 p-6 sm:p-10 shadow-xl space-y-8 text-right">
                
                <!-- Section Header -->
                <div class="text-center space-y-2 max-w-2xl mx-auto">
                    <span class="badge badge-error text-white font-bold text-xs px-3.5 py-1.5 shadow-sm">
                        🎧 پشتیبانی و همراهی دائمی
                    </span>
                    <h2 class="text-2xl sm:text-4xl font-black text-base-content tracking-tight">
                        میز آموزش، استقرار و صدای مشتری نپتون
                    </h2>
                    <p class="text-xs sm:text-sm text-base-content/70 leading-relaxed max-w-xl mx-auto">
                        از اولین لحظه نصب و انتقال اطلاعات تا تنظیمات پیچیده مالیاتی و سامانه مودیان، تیمی از حسابداران خبره و مهندسان فنی نپتون در کنار شما هستند.
                    </p>
                </div>

                <!-- 2-Column Balanced Content: Left = Presenter Card, Right = 4 Action Cards -->
                <div class="flex flex-col lg:flex-row items-stretch gap-6">
                    
                    <!-- 4 Support Action Cards (Takes flexible remaining width) -->
                    <div class="flex-1 grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Card 1: Phone -->
                        <div class="p-5 rounded-2xl bg-base-200/40 border border-base-300 hover:border-red-500/50 hover:shadow-md transition flex flex-col justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-2xl bg-red-500/10 text-red-600 flex items-center justify-center text-xl font-bold shrink-0">
                                    📞
                                </div>
                                <div>
                                    <div class="font-black text-sm text-base-content">مرکز تماس و خط ویژه</div>
                                    <div class="text-[11px] text-base-content/60 mt-0.5">پاسخگویی سریع کمتر از ۳ دقیقه</div>
                                </div>
                            </div>
                            <p class="text-xs text-base-content/70 leading-relaxed">
                                پشتیبانی مستقیم تلفنی در ساعات کاری و ایام حساس ارسال اظهارنامه مالیاتی.
                            </p>
                            <a href="tel:02188884422" class="btn btn-outline btn-error btn-sm rounded-xl font-bold font-mono text-xs flex items-center justify-between" dir="ltr">
                                <span class="font-bold">۰۲۱ - ۹۱۰۰۰۰۰۰</span>
                                <span>📞 تماس مستقیم</span>
                            </a>
                        </div>

                        <!-- Card 2: Free Training -->
                        <div class="p-5 rounded-2xl bg-base-200/40 border border-base-300 hover:border-red-500/50 hover:shadow-md transition flex flex-col justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-2xl bg-emerald-500/10 text-emerald-600 flex items-center justify-center text-xl font-bold shrink-0">
                                    🎓
                                </div>
                                <div>
                                    <div class="font-black text-sm text-base-content">آموزش رایگان و فیلم‌ها</div>
                                    <div class="text-[11px] text-emerald-600 font-bold mt-0.5">۱۰۰٪ رایگان برای همه کاربران</div>
                                </div>
                            </div>
                            <p class="text-xs text-base-content/70 leading-relaxed">
                                دسترسی به ده‌ها ساعت ویدئوی آموزشی گام‌به‌گام از صفر تا صد صدور سند و بستن حساب‌ها.
                            </p>
                            <a href="{{ route('video.tour') }}" class="btn btn-ghost btn-sm text-red-600 hover:bg-red-50 rounded-xl font-bold text-xs flex items-center justify-between">
                                <span>مشاهده دوره‌های ویدیویی</span>
                                <span>←</span>
                            </a>
                        </div>

                        <!-- Card 3: Setup & Remote -->
                        <div class="p-5 rounded-2xl bg-base-200/40 border border-base-300 hover:border-red-500/50 hover:shadow-md transition flex flex-col justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-2xl bg-sky-500/10 text-sky-600 flex items-center justify-center text-xl font-bold shrink-0">
                                    💻
                                </div>
                                <div>
                                    <div class="font-black text-sm text-base-content">استقرار و نصب حضوری/آنلاین</div>
                                    <div class="text-[11px] text-sky-600 font-bold mt-0.5">ریموت با AnyDesk و RustDesk</div>
                                </div>
                            </div>
                            <p class="text-xs text-base-content/70 leading-relaxed">
                                راه‌اندازی کامل شبکه، اتصال بارکدخوان، فیش‌پرینتر و کارتخوان و انتقال مانده‌های گذشته.
                            </p>
                            <div class="text-[11px] font-bold text-emerald-600 bg-emerald-50 px-3 py-1.5 rounded-xl border border-emerald-200 text-center">
                                ✓ استقرار اولیه و ایمن‌سازی دیتابیس رایگان
                            </div>
                        </div>

                        <!-- Card 4: 30-Day Guarantee -->
                        <div class="p-5 rounded-2xl bg-base-200/40 border border-base-300 hover:border-red-500/50 hover:shadow-md transition flex flex-col justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-2xl bg-amber-500/10 text-amber-600 flex items-center justify-center text-xl font-bold shrink-0">
                                    🛡️
                                </div>
                                <div>
                                    <div class="font-black text-sm text-base-content">ضمانت بازگشت وجه ۳۰ روزه</div>
                                    <div class="text-[11px] text-amber-600 font-bold mt-0.5">گارانتی بی‌قیدوشرط رضایت</div>
                                </div>
                            </div>
                            <p class="text-xs text-base-content/70 leading-relaxed">
                                در صورت عدم رضایت یا عدم تطابق با صنف شما، تمامی وجه پرداختی لایسنس برگشت داده می‌شود.
                            </p>
                            <div class="text-[11px] font-bold text-amber-700 bg-amber-50 px-3 py-1.5 rounded-xl border border-amber-200 text-center">
                                ★ گارانتی طلایی بازگشت تمام وجه
                            </div>
                        </div>
                    </div>

                    <!-- Presenter Showcase Card (Fixed Width ~340px on desktop, full width on mobile) -->
                    <div class="w-full lg:w-80 shrink-0 bg-gradient-to-br from-red-600 via-rose-600 to-red-700 text-white rounded-3xl p-6 sm:p-7 shadow-xl shadow-red-500/25 flex flex-col items-center justify-between text-center relative overflow-hidden">
                        <!-- Top ambient decor -->
                        <div class="absolute -top-12 -right-12 w-32 h-32 bg-white/10 rounded-full blur-2xl pointer-events-none"></div>

                        <!-- Presenter Photo -->
                        <div class="relative w-36 h-36 sm:w-40 sm:h-40 rounded-full overflow-hidden border-4 border-white/30 shadow-2xl bg-white/10 shrink-0 mb-4">
                            <img src="/images/teaser/arash_presenter_cutout.png" alt="مشاور مالی نپتون" class="w-full h-full object-cover object-top filter brightness-105">
                        </div>

                        <div class="space-y-2">
                            <span class="inline-block px-3 py-1 rounded-full bg-amber-400 text-slate-900 font-black text-xs shadow-sm">
                                مشاوره تخصصی و رایگان
                            </span>
                            <h3 class="font-black text-lg sm:text-xl text-white">نیاز به راهنمایی دارید؟</h3>
                            <p class="text-xs text-white/85 leading-relaxed max-w-xs">
                                کارشناسان حسابداری نپتون همین حالا آماده پاسخگویی و ارائه دموی زنده به صنف شما هستند.
                            </p>
                        </div>

                        <div class="w-full pt-5">
                            <a href="tel:02188884422" class="btn bg-white hover:bg-amber-100 text-red-700 border-none w-full rounded-2xl font-black text-sm shadow-xl flex items-center justify-center gap-2 transition-transform hover:scale-105 active:scale-95">
                                <span>📞</span>
                                <span class="font-mono text-base font-bold" dir="ltr">۰۲۱ - ۹۱۰۰۰۰۰۰</span>
                            </a>
                            <span class="block text-[10px] text-white/70 mt-2">تماس بدون معطلی و مستقیم با مشاور</span>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- 14. INSTANT CALLBACK STRIP (نوار قرمز/نارنجی درخواست تماس مثل هلو) -->
        <section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="rounded-3xl bg-gradient-to-r from-red-600 via-rose-600 to-amber-600 text-white p-6 sm:p-8 shadow-xl flex flex-col md:flex-row items-center justify-between gap-6 text-right">
                <div class="space-y-1 max-w-xl">
                    <h3 class="text-xl sm:text-2xl font-black text-white">نیاز به مشاوره رایگان در انتخاب پکیج مناسب دارید؟</h3>
                    <p class="text-xs text-white/90">
                        شماره موبایل خود را وارد کنید؛ کارشناس صنف شما در کمتر از ۱۵ دقیقه با شما تماس می‌گیرد:
                    </p>
                </div>

                <div class="w-full md:w-auto shrink-0">
                    <template x-if="callbackSuccess">
                        <div class="bg-white/20 backdrop-blur-md px-6 py-3 rounded-2xl font-bold text-xs text-white border border-white/30 flex items-center gap-2">
                            <span>✓</span>
                            <span>درخواست تماس شما ثبت شد؛ کارشناسان ما تا دقایقی دیگر تماس خواهند گرفت.</span>
                        </div>
                    </template>
                    <template x-if="!callbackSuccess">
                        <form @submit.prevent="submitCallback()" class="flex flex-col sm:flex-row items-center gap-2 w-full max-w-md">
                            <input type="tel" x-model="callbackPhone" required placeholder="۰۹۱۲۳۴۵۶۷۸۹" class="input bg-white text-slate-900 rounded-2xl text-xs w-full sm:w-60 font-mono text-left focus:outline-none" dir="ltr" />
                            <button type="submit" :disabled="callbackLoading" class="btn bg-slate-950 hover:bg-slate-900 text-white border-0 rounded-2xl px-6 font-black text-xs w-full sm:w-auto shrink-0 shadow-md">
                                <span x-show="!callbackLoading">درخواست تماس فوری ⚡</span>
                                <span x-show="callbackLoading" class="loading loading-spinner loading-xs"></span>
                            </button>
                        </form>
                    </template>
                </div>
            </div>
        </section>

        <!-- 15. FAQ SECTION -->
        <section id="faq" class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <div class="text-center space-y-3">
                <span class="badge badge-error badge-outline text-xs font-bold px-3 py-1">پاسخ به ابهامات</span>
                <h2 class="text-2xl sm:text-3xl font-black text-base-content">پرسش‌های متداول خریداران</h2>
            </div>

            <div class="space-y-3">
                <div class="collapse collapse-plus bg-base-100 border border-base-300 rounded-2xl">
                    <input type="radio" name="faq-accordion" checked="checked" />
                    <div class="collapse-title text-sm sm:text-base font-bold text-base-content">
                        آیا نپتون برای ارسال به سامانه مودیان نیاز به پرداخت هزینه به شرکت‌های معتمد (TSP) دارد؟
                    </div>
                    <div class="collapse-content text-xs sm:text-sm text-base-content/70 leading-relaxed">
                        خیر! نپتون به طور مستقیم به سرورهای کارپوشه سازمان امور مالیاتی کشور متصل می‌شود و فاکتورها را با کلید اختصاصی مودی (CSR / Private Key) امضا و ارسال می‌کند. شما هیچ نیازی به پرداخت هزینه سالانه یا درصدی به شرکت‌های معتمد نخواهید داشت.
                    </div>
                </div>

                <div class="collapse collapse-plus bg-base-100 border border-base-300 rounded-2xl">
                    <input type="radio" name="faq-accordion" />
                    <div class="collapse-title text-sm sm:text-base font-bold text-base-content">
                        اگر کامپیوتر ما بسوزد یا عوض شود، تکلیف لایسنس نرم‌افزار چه می‌شود؟
                    </div>
                    <div class="collapse-content text-xs sm:text-sm text-base-content/70 leading-relaxed">
                        هیچ مشکلی پیش نمی‌آید! به لطف ساختار لایسنسینگ رمزنگاری‌شده نپتون، جابه‌جایی سیستم با صدور توکن ره‌بایند (Rebind) در چند ثانیه انجام می‌شود و نیازی به پرداخت هزینه جریمه یا خرید مجدد قفل سخت‌افزاری نخواهید داشت.
                    </div>
                </div>

                <div class="collapse collapse-plus bg-base-100 border border-base-300 rounded-2xl">
                    <input type="radio" name="faq-accordion" />
                    <div class="collapse-title text-sm sm:text-base font-bold text-base-content">
                        چگونه می‌توانم اطلاعات قبلی خود را از هلو یا سپیدار به نپتون منتقل کنم؟
                    </div>
                    <div class="collapse-content text-xs sm:text-sm text-base-content/70 leading-relaxed">
                        نپتون مجهز به موتور هوشمند مهاجرت است. شما خروجی اکسل اشخاص، کالاها و مانده‌ها را در پنل مهاجرت نپتون بارگذاری می‌کنید و نرم‌افزار به صورت خودکار تراز افتتاحیه و کارتکس کالاها را در کمتر از ۳ دقیقه تنظیم می‌کند.
                    </div>
                </div>

                <div class="collapse collapse-plus bg-base-100 border border-base-300 rounded-2xl">
                    <input type="radio" name="faq-accordion" />
                    <div class="collapse-title text-sm sm:text-base font-bold text-base-content">
                        آیا نپتون روی شبکه محلی، تبلت و لپ‌تاپ هم کار می‌کند؟
                    </div>
                    <div class="collapse-content text-xs sm:text-sm text-base-content/70 leading-relaxed">
                        بله! معماری مدرن وب و دسکتاپ نپتون به شما اجازه می‌دهد از هر دستگاهی درون شبکه (کامپیوتر صندوق، تبلت ویزیتور، گوشی همراه مدیر) به سیستم متصل شوید و نقش‌های کاربری با سطح دسترسی دقیق تعریف کنید بدون اینکه هزینه اضافی برای کاربر پرداخت کنید.
                    </div>
                </div>
            </div>
        </section>

        <!-- 16. BOTTOM CALL TO ACTION -->
        <section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="rounded-3xl bg-gradient-to-br from-red-700 via-rose-700 to-red-800 text-white p-8 sm:p-12 text-center space-y-6 shadow-2xl relative overflow-hidden">
                <div class="w-16 h-16 rounded-3xl bg-white/10 p-2 flex items-center justify-center mx-auto shadow-lg border border-white/20">
                    <img src="/images/neptune-logo.svg" alt="Neptune ERP" class="w-full h-full object-contain filter brightness-0 invert">
                </div>
                <div class="space-y-2">
                    <h2 class="text-2xl sm:text-4xl font-black text-white">آماده‌اید دخل و خرج کسب‌وکارتان را با نپتون متحول کنید؟</h2>
                    <p class="text-xs sm:text-sm text-white/90 max-w-xl mx-auto">
                        همین حالا فایل نصبی ویندوز را با یک کلیک دریافت کنید، بدون نیاز به کارت بانکی یا اینترنت لایسنس تستی ۱۴ روزه را فعال کنید و سرعت نسل نوین حسابداری را بچشید.
                    </p>
                </div>
                <div class="flex flex-wrap items-center justify-center gap-4 pt-2">
                    <a href="{{ route('download.installer') }}" class="btn btn-lg bg-amber-400 hover:bg-amber-300 text-slate-950 font-black rounded-2xl px-8 shadow-xl border-0 flex items-center gap-2 hover:scale-105 transition-all text-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                        <span>دانلود مستقیم فایل نصبی ویندوز (۲۱۷ مگابایت)</span>
                    </a>
                    <button @click="trialModalOpen = true" class="btn btn-outline border-white text-white hover:bg-white hover:text-red-700 btn-lg rounded-2xl px-6 font-bold text-sm">
                        دریافت فوری لایسنس آزمایشی ۱۴ روزه ⚡
                    </button>
                    <a href="tel:02188884422" class="btn btn-ghost btn-lg rounded-2xl px-4 font-bold text-xs text-amber-200">
                        <span>📞</span>
                        <span>تماس با مشاوره فروش</span>
                    </a>
                </div>
            </div>
        </section>

    </main>

    <!-- COMPREHENSIVE 4-COLUMN FOOTER (الهام گرفته از فوتر هلو) -->
    <footer class="bg-base-100 border-t border-base-300 pt-16 pb-10 text-xs text-base-content/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-8 text-right">
                <!-- Col 1: Brand & Contact (2 cols) -->
                <div class="lg:col-span-2 space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-gradient-to-br from-red-600 to-rose-700 p-2 shadow-md flex items-center justify-center">
                            <img src="/images/neptune-logo.svg" alt="Neptune ERP" class="w-full h-full object-contain filter brightness-0 invert">
                        </div>
                        <div>
                            <span class="font-black text-base-content text-base block">سامانه مالی و حسابداری نپتون (Neptune ERP)</span>
                            <span class="text-[11px] text-base-content/50">توسعه‌یافته مطابق قوانین مالیاتی و تجاری جمهوری اسلامی ایران</span>
                        </div>
                    </div>
                    <p class="text-xs text-base-content/70 leading-relaxed max-w-md">
                        نپتون نسل نو سیستم‌های مدیریت مالی، صندوق، انبار و سامانه مودیان برای اصناف، شرکت‌های تجاری، کارگاه‌های تولیدی و شبکه‌های پخش ایران است.
                    </p>
                    <div class="space-y-1.5 text-xs text-base-content/80 pt-2">
                        <div>📍 دفتر مرکزی: تهران، خیابان آزادی، مرکز نوآوری فناوری‌های مالی</div>
                        <div>📞 خط ویژه پشتیبانی و فروش: <span class="font-mono font-bold text-red-600" dir="ltr">۰۲۱ - ۹۱۰۰۰۰۰۰</span></div>
                        <div>✉️ ایمیل امور مشتریان: <span class="font-mono">support@neptuneerp.ir</span></div>
                    </div>
                </div>

                <!-- Col 2: Products -->
                <div class="space-y-3">
                    <h4 class="font-black text-sm text-base-content border-b border-base-200 pb-2">محصولات نپتون</h4>
                    <ul class="space-y-2 text-xs">
                        <li><a href="#products" class="hover:text-error transition">نسخه فروشگاهی و اصناف</a></li>
                        <li><a href="#products" class="hover:text-error transition">نسخه شرکتی و بازرگانی</a></li>
                        <li><a href="#products" class="hover:text-error transition">نسخه تولیدی و بهای تمام‌شده</a></li>
                        <li><a href="#products" class="hover:text-error transition">نسخه پخش مویرگی و ویزیتوری</a></li>
                        <li><a href="#pricing" class="hover:text-error transition">پکیج چندشرکتی هلدینگ</a></li>
                        <li><a href="{{ route('pricing') }}" class="hover:text-error transition text-error font-bold">⚡ محاسبه‌گر هوشمند قیمت</a></li>
                    </ul>
                </div>

                <!-- Col 3: Services & Portals -->
                <div class="space-y-3">
                    <h4 class="font-black text-sm text-base-content border-b border-base-200 pb-2">خدمات و سامانه‌ها</h4>
                    <ul class="space-y-2 text-xs">
                        <li><a href="#features-split" class="hover:text-error transition">سامانه مودیان مستقیم (CSR)</a></li>
                        <li><a href="#backup-engine" class="hover:text-error transition">موتور پشتیبان ۳-۲-۱ تلگرام</a></li>
                        <li><a href="#analytics" class="hover:text-error transition">داشبورد هوش تجاری و نمودارها</a></li>
                        <li><a href="#calculator" class="hover:text-error transition">محاسبه‌گر صرفه‌جویی سالانه</a></li>
                        <li><a href="{{ route('download.installer') }}" class="hover:text-error transition font-bold">دانلود فایل نصبی ویندوز</a></li>
                        <li><button @click="trialModalOpen = true" class="hover:text-error transition text-right">دریافت لایسنس آزمایشی ۱۴ روزه</button></li>
                    </ul>
                </div>

                <!-- Col 4: Resources & Media -->
                <div class="space-y-3">
                    <h4 class="font-black text-sm text-base-content border-b border-base-200 pb-2">رسانه‌ها و راهنما</h4>
                    <ul class="space-y-2 text-xs">
                        <li><a href="{{ route('tour') }}" class="hover:text-error transition flex items-center gap-1"><span>📸</span> <span>تور تصویری ۲۵ بخش</span></a></li>
                        <li><a href="{{ route('video.tour') }}" class="hover:text-error transition flex items-center gap-1"><span>🎬</span> <span>ویدئوی تعاملی گوینده‌دار</span></a></li>
                        <li><a href="{{ route('teaser') }}" class="hover:text-error transition flex items-center gap-1"><span>⚡</span> <span>تیزر سینمایی ۶۰ ثانیه‌ای</span></a></li>
                        <li><a href="#comparison" class="hover:text-error transition">مقایسه با هلو، سپیدار و دشت</a></li>
                        <li><a href="#faq" class="hover:text-error transition">پرسش‌های متداول خریداران</a></li>
                        <li><a href="{{ route('login') }}" class="hover:text-error transition font-bold text-base-content">ورود به پورتال مدیریت</a></li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-base-300 pt-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-[11px] text-base-content/50">
                <div>
                    © {{ date('Y') }} تمامی حقوق مادی و معنوی این وب‌سایت متعلق به نرم‌افزار حسابداری «نپتون» (Neptune ERP) است.
                </div>
                <div class="flex items-center gap-3">
                    <span>توسعه‌یافته با بالاترین استانداردهای امنیتی و حسابداری دوبل ایران</span>
                    <span>•</span>
                    <span class="font-mono">v2.6.0 Production Ready</span>
                </div>
            </div>
        </div>
    </footer>

    <!-- MODAL 1: INSTANT TRIAL REQUEST -->
    <div x-show="trialModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
        <div @click.away="trialModalOpen = false" class="card bg-base-100 border border-base-300 w-full max-w-lg rounded-3xl p-6 sm:p-8 shadow-2xl space-y-6 text-right">
            <div class="flex items-center justify-between border-b border-base-200 pb-4">
                <div class="flex items-center gap-2">
                    <span class="text-2xl">🎁</span>
                    <h3 class="font-black text-lg text-base-content">دریافت نسخه آزمایشی ۱۴ روزه رایگان</h3>
                </div>
                <button @click="trialModalOpen = false" class="btn btn-ghost btn-sm btn-circle text-lg">✕</button>
            </div>

            <template x-if="trialResult">
                <div class="space-y-4">
                    <div class="alert alert-success text-xs font-bold rounded-2xl">
                        <span>✓</span>
                        <span x-text="trialResult.message"></span>
                    </div>

                    <div class="p-4 rounded-2xl bg-base-200 border border-base-300 space-y-2">
                        <div class="text-xs text-base-content/60 font-bold">کلید فعال‌سازی آزمایشی شما:</div>
                        <div class="p-3 bg-base-100 rounded-xl border border-base-300 font-mono text-[11px] break-all select-all text-red-700 font-bold" x-text="trialResult.license_key"></div>
                        <div class="flex items-center justify-between text-[11px] text-base-content/50 pt-1">
                            <span>اعتبار: ۱۴ روز کامل</span>
                            <span>دسترسی به تمام ۱۶ صنف و ماژول‌ها</span>
                        </div>
                    </div>

                    <div class="text-xs text-base-content/70 leading-relaxed bg-info/10 p-3 rounded-xl border border-info/20">
                        📌 <strong>نحوه استفاده:</strong> وارد منوی «مدیریت لایسنس» در نرم‌افزار نپتون شوید و کلید بالا را در کادر فعال‌سازی الصاق کنید.
                    </div>

                    <button @click="navigator.clipboard.writeText(trialResult.license_key); alert('کد لایسنس با موفقیت کپی شد!')" class="btn btn-error text-white w-full rounded-2xl font-bold text-xs">
                        کپی کلید فعال‌سازی 📋
                    </button>

                    <a href="{{ route('download.installer') }}" class="btn btn-outline btn-error w-full rounded-2xl font-bold text-xs gap-1.5 flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                        <span>دانلود فایل نصبی ویندوز نپتون (۲۱۷ مگابایت)</span>
                    </a>
                </div>
            </template>

            <template x-if="!trialResult">
                <form @submit.prevent="submitTrial()" class="space-y-4">
                    <p class="text-xs text-base-content/70 leading-relaxed">
                        نام و شماره موبایل خود را وارد کنید تا لایسنس ۱۴ روزه نپتون با دسترسی نامحدود به تمامی ماژول‌ها و اصناف فوراً برای شما صادر شود:
                    </p>

                    <template x-if="trialError">
                        <div class="alert alert-error text-xs font-bold rounded-xl" x-text="trialError"></div>
                    </template>

                    <div class="space-y-1">
                        <label class="text-xs font-bold text-base-content/70">نام و نام خانوادگی / نام فروشگاه *</label>
                        <input type="text" x-model="trialForm.customer_name" required placeholder="مثال: فروشگاه برادران حسینی" class="input input-bordered w-full rounded-xl text-xs bg-base-200/50" />
                    </div>

                    <div class="space-y-1">
                        <label class="text-xs font-bold text-base-content/70">شماره موبایل جهت هماهنگی *</label>
                        <input type="tel" x-model="trialForm.phone" required placeholder="۰۹۱۲۳۴۵۶۷۸۹" class="input input-bordered w-full rounded-xl text-xs bg-base-200/50 text-left font-mono" dir="ltr" />
                    </div>

                    <div class="space-y-1">
                        <label class="text-xs font-bold text-base-content/70">صنف یا حوزه فعالیت</label>
                        <select x-model="trialForm.business_type" class="select select-bordered w-full rounded-xl text-xs bg-base-200/50">
                            <option value="طلا و جواهر">طلا و جواهر</option>
                            <option value="آهن و فولاد">آهن و فولاد</option>
                            <option value="رستوران و کافی‌شاپ">رستوران و کافی‌شاپ</option>
                            <option value="سوپرمارکت و مواد غذایی">سوپرمارکت و مواد غذایی</option>
                            <option value="داروخانه و پزشکی">داروخانه و پزشکی</option>
                            <option value="پوشاک و مد">پوشاک و مد</option>
                            <option value="قطعات خودرو">قطعات خودرو</option>
                            <option value="پخش مویرگی">پخش مویرگی</option>
                            <option value="تولیدی و صنعتی">تولیدی و صنعتی</option>
                            <option value="سایر اصناف">سایر اصناف</option>
                        </select>
                    </div>

                    <button type="submit" :disabled="trialLoading" class="btn btn-error text-white w-full rounded-2xl font-black text-xs shadow-md shadow-error/20 mt-2">
                        <span x-show="!trialLoading">دریافت فوری لایسنس آزمایشی ⚡</span>
                        <span x-show="trialLoading" class="loading loading-spinner loading-xs"></span>
                    </button>
                </form>
            </template>
        </div>
    </div>

    <!-- MODAL 2: ONLINE ORDER SUBMISSION -->
    <div x-show="orderModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
        <div @click.away="orderModalOpen = false" class="card bg-base-100 border border-base-300 w-full max-w-lg rounded-3xl p-6 sm:p-8 shadow-2xl space-y-6 text-right">
            <div class="flex items-center justify-between border-b border-base-200 pb-4">
                <div class="flex items-center gap-2">
                    <span class="text-2xl">⚡</span>
                    <h3 class="font-black text-lg text-base-content">ثبت سفارش آنلاین نرم‌افزار نپتون</h3>
                </div>
                <button @click="orderModalOpen = false" class="btn btn-ghost btn-sm btn-circle text-lg">✕</button>
            </div>

            <template x-if="orderResult">
                <div class="space-y-4">
                    <div class="alert alert-success text-xs font-bold rounded-2xl">
                        <span>✓</span>
                        <span x-text="orderResult.message"></span>
                    </div>

                    <div class="p-4 rounded-2xl bg-base-200 border border-base-300 space-y-3">
                        <div class="flex justify-between items-center text-xs">
                            <span class="text-base-content/60">شناسه پیگیری سفارش:</span>
                            <span class="font-mono font-bold text-red-600" x-text="orderResult.order_reference"></span>
                        </div>
                        <div class="flex justify-between items-center text-xs">
                            <span class="text-base-content/60">پکیج انتخابی:</span>
                            <span class="font-bold text-base-content" x-text="orderResult.plan_title"></span>
                        </div>
                        <div class="flex justify-between items-center text-xs border-t border-base-300 pt-2">
                            <span class="text-base-content/60">مبلغ نهایی:</span>
                            <span class="font-black text-red-600 text-sm font-mono" x-text="orderResult.total_price_formatted"></span>
                        </div>
                    </div>

                    <div class="text-xs text-base-content/70 leading-relaxed bg-red-500/10 p-3 rounded-xl border border-red-500/25 text-red-950">
                        📞 کارشناس صدور لایسنس نپتون تا دقایقی دیگر جهت ارائه فاکتور رسمی و کلید فعال‌سازی نهایی با شماره شما تماس خواهد گرفت.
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
                <form @submit.prevent="submitOrder()" class="space-y-4">
                    <div class="p-3 rounded-xl bg-red-500/10 border border-red-500/25 text-xs font-bold text-red-900 flex justify-between items-center">
                        <span>پکیج در حال خرید:</span>
                        <span class="badge badge-error text-white font-bold" x-text="plansData[selectedPlan] ? plansData[selectedPlan].title : selectedPlan"></span>
                    </div>

                    <template x-if="orderError">
                        <div class="alert alert-error text-xs font-bold rounded-xl" x-text="orderError"></div>
                    </template>

                    <div class="space-y-1">
                        <label class="text-xs font-bold text-base-content/70">نام و نام خانوادگی خریدار *</label>
                        <input type="text" x-model="orderForm.customer_name" required placeholder="مثال: علیرضا محمدی" class="input input-bordered w-full rounded-xl text-xs bg-base-200/50" />
                    </div>

                    <div class="space-y-1">
                        <label class="text-xs font-bold text-base-content/70">شماره موبایل جهت دریافت فاکتور و لایسنس *</label>
                        <input type="tel" x-model="orderForm.phone" required placeholder="۰۹۱۲۳۴۵۶۷۸۹" class="input input-bordered w-full rounded-xl text-xs bg-base-200/50 text-left font-mono" dir="ltr" />
                    </div>

                    <div class="space-y-1">
                        <label class="text-xs font-bold text-base-content/70">نام رسمی شرکت یا واحد تجاری (اختیاری)</label>
                        <input type="text" x-model="orderForm.company_name" placeholder="مثال: بازرگانی محمدی و شرکا" class="input input-bordered w-full rounded-xl text-xs bg-base-200/50" />
                    </div>

                    <div class="grid grid-cols-2 gap-3 pt-1">
                        <div class="space-y-1">
                            <label class="text-[11px] font-bold text-base-content/60">شرکت اضافه (+۱.۵ م.ت)</label>
                            <input type="number" min="0" max="20" x-model.number="orderForm.extra_companies" class="input input-bordered w-full rounded-xl text-xs bg-base-200/50 font-mono" />
                        </div>
                        <div class="space-y-1">
                            <label class="text-[11px] font-bold text-base-content/60">کاربر اضافه (+۱.۲ م.ت)</label>
                            <input type="number" min="0" max="50" x-model.number="orderForm.extra_users" class="input input-bordered w-full rounded-xl text-xs bg-base-200/50 font-mono" />
                        </div>
                    </div>

                    <button type="submit" :disabled="orderLoading" class="btn btn-error text-white w-full rounded-2xl font-black text-xs shadow-md shadow-error/20 mt-2">
                        <span x-show="!orderLoading">تایید و ثبت نهایی سفارش ⚡</span>
                        <span x-show="orderLoading" class="loading loading-spinner loading-xs"></span>
                    </button>
                </form>
            </template>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof Chart === 'undefined') return;

            const chartDataSets = {
                '3m': {
                    labels: ['تیر', 'مرداد', 'شهریور'],
                    revenue: [1840, 2190, 2485],
                    profit: [420, 510, 595],
                    channels: [45, 25, 20, 10]
                },
                '6m': {
                    labels: ['فروردین', 'اردیبهشت', 'خرداد', 'تیر', 'مرداد', 'شهریور'],
                    revenue: [1200, 1450, 1680, 1840, 2190, 2485],
                    profit: [280, 340, 390, 420, 510, 595],
                    channels: [42, 28, 18, 12]
                },
                '1y': {
                    labels: ['مهر', 'آبان', 'آذر', 'دی', 'بهمن', 'اسفند', 'فروردین', 'اردیبهشت', 'خرداد', 'تیر', 'مرداد', 'شهریور'],
                    revenue: [920, 980, 1150, 1050, 1380, 1720, 1200, 1450, 1680, 1840, 2190, 2485],
                    profit: [210, 230, 270, 245, 320, 410, 280, 340, 390, 420, 510, 595],
                    channels: [40, 30, 18, 12]
                }
            };

            const ctxRevenue = document.getElementById('neptuneRevenueChart');
            let revenueChart = null;

            if (ctxRevenue) {
                revenueChart = new Chart(ctxRevenue.getContext('2d'), {
                    type: 'bar',
                    data: {
                        labels: chartDataSets['6m'].labels,
                        datasets: [
                            {
                                type: 'line',
                                label: 'سود ناخالص عملیاتی (میلیون تومان)',
                                data: chartDataSets['6m'].profit,
                                borderColor: '#dc2626',
                                backgroundColor: 'rgba(220, 38, 38, 0.15)',
                                borderWidth: 3,
                                pointBackgroundColor: '#dc2626',
                                pointBorderColor: '#ffffff',
                                pointBorderWidth: 2,
                                pointRadius: 5,
                                fill: true,
                                tension: 0.35,
                                yAxisID: 'y1'
                            },
                            {
                                type: 'bar',
                                label: 'فروش کل (میلیون تومان)',
                                data: chartDataSets['6m'].revenue,
                                backgroundColor: 'rgba(245, 158, 11, 0.8)',
                                hoverBackgroundColor: 'rgba(245, 158, 11, 1)',
                                borderRadius: 8,
                                yAxisID: 'y'
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        interaction: {
                            mode: 'index',
                            intersect: false,
                        },
                        plugins: {
                            legend: {
                                position: 'top',
                                rtl: true,
                                labels: {
                                    font: { family: 'Vazirmatn', size: 12 },
                                    usePointStyle: true,
                                    boxWidth: 8
                                }
                            },
                            tooltip: {
                                rtl: true,
                                titleFont: { family: 'Vazirmatn' },
                                bodyFont: { family: 'Vazirmatn' },
                                callbacks: {
                                    label: function(context) {
                                        return context.dataset.label + ': ' + Number(context.raw).toLocaleString('fa-IR') + ' م.ت';
                                    }
                                }
                            }
                        },
                        scales: {
                            x: {
                                grid: { display: false },
                                ticks: { font: { family: 'Vazirmatn' } }
                            },
                            y: {
                                type: 'linear',
                                display: true,
                                position: 'right',
                                grid: { color: 'rgba(0,0,0,0.05)' },
                                ticks: {
                                    font: { family: 'Vazirmatn' },
                                    callback: v => Number(v).toLocaleString('fa-IR')
                                }
                            },
                            y1: {
                                type: 'linear',
                                display: false,
                                position: 'left',
                                grid: { drawOnChartArea: false }
                            }
                        }
                    }
                });
            }

            const ctxChannels = document.getElementById('neptuneChannelsChart');
            let channelsChart = null;

            if (ctxChannels) {
                channelsChart = new Chart(ctxChannels.getContext('2d'), {
                    type: 'doughnut',
                    data: {
                        labels: ['صندوق فروشگاهی', 'فروش آنلاین و سایت', 'ویزیتوری و پخش', 'چک‌های وصولی'],
                        datasets: [{
                            data: chartDataSets['6m'].channels,
                            backgroundColor: ['#dc2626', '#f59e0b', '#0d9488', '#6366f1'],
                            borderWidth: 2,
                            borderColor: '#ffffff'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'bottom',
                                rtl: true,
                                labels: {
                                    font: { family: 'Vazirmatn', size: 11 },
                                    boxWidth: 10,
                                    padding: 12
                                }
                            },
                            tooltip: {
                                rtl: true,
                                titleFont: { family: 'Vazirmatn' },
                                bodyFont: { family: 'Vazirmatn' },
                                callbacks: {
                                    label: function(context) {
                                        return context.label + ': ' + Number(context.raw).toLocaleString('fa-IR') + '٪';
                                    }
                                }
                            }
                        },
                        cutout: '68%'
                    }
                });
            }

            window.updateNeptuneCharts = function(tf) {
                if (!chartDataSets[tf]) return;
                if (revenueChart) {
                    revenueChart.data.labels = chartDataSets[tf].labels;
                    revenueChart.data.datasets[0].data = chartDataSets[tf].profit;
                    revenueChart.data.datasets[1].data = chartDataSets[tf].revenue;
                    revenueChart.update();
                }
                if (channelsChart) {
                    channelsChart.data.datasets[0].data = chartDataSets[tf].channels;
                    channelsChart.update();
                }
            };
        });
    </script>
</body>
</html>
