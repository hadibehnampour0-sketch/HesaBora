<!DOCTYPE html>
<html lang="fa" dir="rtl" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تعرفه‌ها و پکیج‌های لایسنس ماژولار | نرم‌افزار حسابداری و مالی نپتون</title>
    <meta name="description" content="تعرفه‌ها و پکیج‌های ماژولار نرم‌افزار حسابداری و مالی نپتون ERP برای اصناف، بازرگانی، پخش مویرگی و تولید.">
    <link rel="canonical" href="https://neptune-erp.vercel.app/pricing">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="fa_IR">
    <meta property="og:title" content="تعرفه‌ها و پکیج‌های لایسنس ماژولار | نرم‌افزار حسابداری نپتون">
    <meta property="og:description" content="مقایسه کامل پکیج‌های برنزی، نقره‌ای، طلایی، پلاتینیوم و الماس نپتون ERP به همراه ماژول‌های اختصاصی.">
    <meta property="og:url" content="https://neptune-erp.vercel.app/pricing">
    <meta name="twitter:card" content="summary_large_image">
    <script type="application/ld+json">
    {"@@context":"https://schema.org","@@type":"Product","name":"لایسنس نرم‌افزار حسابداری نپتون ERP","brand":{"@@type":"Brand","name":"نپتون"},"offers":{"@@type":"AggregateOffer","lowPrice":"5000000","highPrice":"80000000","priceCurrency":"IRR"}}
    </script>
    <link rel="icon" type="image/svg+xml" href="/images/neptune-logo.svg">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: Vazirmatn, system-ui, -apple-system, "Segoe UI", Roboto, Tahoma, sans-serif !important; }
    </style>
</head>
<body class="bg-base-200/50 text-base-content min-h-screen">

    <!-- Top Announcement Ribbon (الهام از نوار بالای هلو) -->
    <div class="bg-gradient-to-r from-red-700 via-rose-700 to-amber-700 text-white text-xs py-2 px-4 shadow-sm border-b border-red-800">
        <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-3 font-bold">
            <div class="flex items-center gap-4 text-[11px] sm:text-xs">
                <span class="flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-white animate-pulse"></span>
                    <span>اتصال مستقیم به سامانه مودیان (در پلن‌های تجاری پولی)</span>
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
                <a href="{{ route('landing') }}#pricing" class="hover:text-amber-200 transition underline underline-offset-4">
                    دریافت لایسنس آزمایشی ۱۴ روزه
                </a>
            </div>
        </div>
    </div>

    <!-- Top Navigation Header -->
    <header class="bg-base-100 border-b border-base-300 sticky top-0 z-50 shadow-sm backdrop-blur-md bg-base-100/90">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-red-600 to-rose-700 p-2 shadow-lg shadow-red-500/25 border border-red-500/30 flex items-center justify-center shrink-0">
                    <img src="/images/neptune-logo.svg" alt="Neptune ERP" class="w-full h-full object-contain filter brightness-0 invert">
                </div>
                <div>
                    <span class="text-xl font-black tracking-tight text-base-content flex items-center gap-1.5">
                        <span>نپتون</span>
                        <span class="badge badge-error badge-xs py-0.5 px-1.5 font-mono text-[10px] text-white">ERP v2.6.0</span>
                    </span>
                    <span class="text-[11px] text-base-content/60 block font-medium">سامانه یکپارچه مالی، حسابداری و مدیریت اصناف</span>
                </div>
            </div>

            <nav class="hidden md:flex items-center gap-6 text-xs font-bold text-base-content/80">
                <a href="{{ route('landing') }}" class="hover:text-error transition flex items-center gap-1">
                    <span>🏠</span> <span>{{ __('معرفی محصول') }}</span>
                </a>
                <a href="#plans" class="hover:text-error transition">{{ __('پکیج‌های تجاری') }}</a>
                <a href="#matrix" class="hover:text-error transition">{{ __('جدول مقایسه امکانات') }}</a>
                <a href="#industries" class="hover:text-error transition">{{ __('۱۶ صنف تخصصی') }}</a>
                <a href="#calculator" class="hover:text-error transition">{{ __('محاسبه‌گر لایسنس') }}</a>
                <a href="#modules" class="hover:text-error transition">{{ __('ماژول‌های سیستم') }}</a>
                <a href="#faq" class="hover:text-error transition">{{ __('پرسش‌های متداول') }}</a>
            </nav>

            <div class="flex items-center gap-2">
                <a href="{{ route('download.installer') }}" class="btn btn-error btn-sm rounded-xl px-3 font-bold text-white shadow-md shadow-error/25 text-xs flex items-center gap-1.5 hover:scale-105 active:scale-95 transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                    <span>{{ __('دانلود ویندوز') }}</span>
                </a>
                <a href="{{ route('login') }}" class="btn btn-outline btn-error btn-sm rounded-xl px-4 font-bold text-xs flex items-center gap-1.5 hover:scale-105 active:scale-95 transition-all">
                    <svg class="w-4 h-4 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path></svg>
                    <span>{{ __('ورود') }}</span>
                </a>
                @auth
                    <a href="{{ route('home') }}" class="btn btn-outline btn-primary btn-sm rounded-xl px-4 font-bold text-xs">
                        <span>{{ __('پیشخوان') }}</span>
                        <span>←</span>
                    </a>
                @else
                    <a href="#plans" class="btn btn-error btn-sm rounded-xl px-4 font-bold text-white text-xs hidden sm:inline-flex">
                        {{ __('خرید اشتراک') }}
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-24">

        <!-- Hero Section -->
        <section class="text-center max-w-3xl mx-auto space-y-6 pt-4">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-red-500/10 border border-red-500/25 text-red-700 text-xs font-bold">
                <span class="w-2 h-2 rounded-full bg-red-600 animate-ping"></span>
                <span>نسل نوین حسابداری ایران؛ ماژولار، ۱۰۰٪ آفلاین و هوشمند</span>
            </div>

            <h1 class="text-3xl sm:text-5xl font-black text-base-content tracking-tight leading-tight">
                فقط هزینه امکاناتی را بپردازید که <span class="text-transparent bg-clip-text bg-gradient-to-r from-red-600 to-rose-600">واقعاً نیاز دارید!</span>
            </h1>

            <p class="text-sm sm:text-base text-base-content/70 leading-relaxed max-w-2xl mx-auto">
                با معماری لایسنسینگ ماژولار «نپتون»، می‌توانید پکیج متناسب با صنف و ابعاد کسب‌وکارتان را انتخاب کرده و هر زمان که رشد کردید، تنها با وارد کردن یک کلید فعال‌سازی بدون نیاز به نصب مجدد، ظرفیت سیستم را ارتقا دهید.
            </p>

            <div class="flex flex-wrap justify-center gap-3 pt-2">
                <a href="{{ route('register') }}" class="btn btn-success rounded-2xl px-6 font-black text-white shadow-lg shadow-emerald-500/25 text-sm flex items-center gap-2 hover:scale-105 transition-transform"><span>🚀</span><span>شروع رایگان آنلاین (۵۰ فاکتور ماهانه • بدون نصب)</span></a>
                <a href="{{ route('download.installer') }}" class="btn btn-error rounded-2xl px-6 font-bold text-white shadow-lg shadow-red-500/25 text-sm flex items-center gap-2 hover:scale-105 transition-transform">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                    <span>دانلود فایل نصبی ویندوز (نسخه ۲.۶.۰)</span>
                </a>
                <a href="#plans" class="btn btn-outline btn-error rounded-2xl px-6 font-bold text-sm">
                    <span>مشاهده ۵ پکیج تجاری</span>
                    <span>⚡</span>
                </a>
                <a href="#calculator" class="btn btn-ghost rounded-2xl px-5 text-sm font-bold text-base-content/70">
                    <span>محاسبه‌گر آنلاین لایسنس</span>
                </a>
            </div>
        </section>

        <!-- 5 Commercial Plans Grid -->
        <section id="plans" class="space-y-8 scroll-mt-28">
            <div class="text-center space-y-2">
                <span class="badge badge-error text-white badge-sm font-bold">پلن‌های رسمی نپتون</span>
                <h2 class="text-2xl sm:text-4xl font-black text-base-content">پکیج‌های استاندارد متناسب با هر نوع کسب‌وکار</h2>
                <p class="text-xs sm:text-sm text-base-content/60">از فروشگاه‌ها و اصناف خرد تا شرکت‌های بزرگ بازرگانی، پخش مویرگی، کارخانجات و هلدینگ‌ها</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-5 items-stretch">
                <!-- 1. Retail / Shop Plan (Bronze) -->
                <div class="bg-base-100 border border-base-300 rounded-3xl p-6 shadow-sm hover:border-red-500/40 transition flex flex-col justify-between relative">
                    <div class="space-y-4">
                        <div class="flex justify-between items-center">
                            <span class="badge badge-ghost font-bold text-[11px]">اصناف و فروشگاهی</span>
                            <span class="text-xl">🥉</span>
                        </div>
                        <div>
                            <h3 class="text-lg font-black text-base-content">نسخه برنزی</h3>
                            <div class="text-xs text-red-600 font-bold mt-0.5">فروشگاهی و اصناف خرد</div>
                            <p class="text-[11px] text-base-content/60 mt-1 leading-relaxed">ویژه مغازه‌ها، بوتیک‌ها، خرده‌فروشی و اصناف خرد</p>
                        </div>
                        <div class="flex items-baseline gap-1 py-3 border-y border-base-200">
                            <span class="text-2xl font-black text-base-content font-mono">۵,۰۰۰,۰۰۰</span>
                            <span class="text-[10px] text-base-content/60">تومان/سالانه</span>
                        </div>
                        <ul class="space-y-2 text-xs text-base-content/80">
                            <li class="flex items-center gap-1.5"><span class="text-emerald-600 font-bold">✓</span> ۱ کاربر محلی LAN</li>
                            <li class="flex items-center gap-1.5"><span class="text-emerald-600 font-bold">✓</span> ۱ شرکت / سال مالی</li>
                            <li class="flex items-center gap-1.5 font-bold text-red-600"><span class="text-emerald-600 font-bold">✓</span> ۱ صنف تخصصی دلخواه</li>
                            <li class="flex items-center gap-1.5"><span class="text-emerald-600 font-bold">✓</span> سامانه مودیان مستقیم (با آپدیت مستمر)</li>
                            <li class="flex items-center gap-1.5"><span class="text-emerald-600 font-bold">✓</span> صندوق فروشگاهی POS</li>
                            <li class="flex items-center gap-1.5"><span class="text-emerald-600 font-bold">✓</span> لاگ‌بوک اموال و تعمیرات (TCO)</li>
                            <li class="flex items-center gap-1.5"><span class="text-emerald-600 font-bold">✓</span> مهاجرت هوشمند از هلو/سپیدار</li>
                        </ul>
                    </div>
                    <div class="pt-6">
                        <a href="tel:02188884422" class="btn btn-outline btn-error btn-block rounded-xl font-bold text-xs">سفارش نسخه فروشگاهی</a>
                    </div>
                </div>

                <!-- 2. Commercial Plan (Silver) -->
                <div class="bg-gradient-to-b from-base-100 to-red-50/50 dark:to-red-950/20 border-2 border-red-600 rounded-3xl p-6 shadow-xl shadow-red-500/15 flex flex-col justify-between relative scale-105 z-10">
                    <span class="badge badge-error text-white badge-xs font-bold absolute -top-3 left-1/2 -translate-x-1/2 shadow-md">
                        پرفروش‌ترین پکیج
                    </span>
                    <div class="space-y-4">
                        <div class="flex justify-between items-center">
                            <span class="badge badge-error badge-outline font-bold text-[11px]">بازرگانی و شرکتی</span>
                            <span class="text-xl">🥈</span>
                        </div>
                        <div>
                            <h3 class="text-lg font-black text-base-content">نسخه نقره‌ای</h3>
                            <div class="text-xs text-red-600 font-bold mt-0.5">بازرگانی و خدمات</div>
                            <p class="text-[11px] text-base-content/60 mt-1 leading-relaxed">ویژه دفاتر بازرگانی، واردات/صادرات و عمده‌فروشان</p>
                        </div>
                        <div class="flex items-baseline gap-1 py-3 border-y border-base-200">
                            <span class="text-2xl font-black text-red-600 font-mono">۱۵,۰۰۰,۰۰۰</span>
                            <span class="text-[10px] text-base-content/60">تومان/سالانه</span>
                        </div>
                        <ul class="space-y-2 text-xs text-base-content/90 font-medium">
                            <li class="flex items-center gap-1.5"><span class="text-emerald-600 font-bold">✓</span> ۳ کاربر محلی LAN</li>
                            <li class="flex items-center gap-1.5"><span class="text-emerald-600 font-bold">✓</span> ۳ شرکت / سال مالی</li>
                            <li class="flex items-center gap-1.5 font-bold text-red-600"><span class="text-emerald-600 font-bold">✓</span> ۲ صنف تخصصی فعال</li>
                            <li class="flex items-center gap-1.5"><span class="text-emerald-600 font-bold">✓</span> حسابداری چندارزی و تسعیر ارز</li>
                            <li class="flex items-center gap-1.5"><span class="text-emerald-600 font-bold">✓</span> مراکز هزینه و پروژه</li>
                            <li class="flex items-center gap-1.5"><span class="text-emerald-600 font-bold">✓</span> پیش‌فاکتور و رزرو کالا</li>
                            <li class="flex items-center gap-1.5"><span class="text-emerald-600 font-bold">✓</span> مغایرت‌گیری بانکی هوشمند</li>
                            <li class="flex items-center gap-1.5"><span class="text-emerald-600 font-bold">✓</span> حقوق و دستمزد تا ۵ پرسنل</li>
                        </ul>
                    </div>
                    <div class="pt-6">
                        <a href="tel:02188884422" class="btn btn-error text-white btn-block rounded-xl font-bold text-xs shadow-md shadow-red-500/20">سفارش نسخه بازرگانی</a>
                    </div>
                </div>

                <!-- 3. Distribution Plan -->
                <div class="bg-base-100 border border-base-300 rounded-3xl p-6 shadow-sm hover:border-red-500/40 transition flex flex-col justify-between relative">
                    <div class="space-y-4">
                        <div class="flex justify-between items-center">
                            <span class="badge badge-ghost font-bold text-[11px] text-red-600">پخش و توزیع</span>
                            <span class="text-xl">🚚</span>
                        </div>
                        <div>
                            <h3 class="text-lg font-black text-base-content">نسخه مویرگی</h3>
                            <div class="text-xs text-rose-600 font-bold mt-0.5">پخش و ویزیتوری</div>
                            <p class="text-[11px] text-base-content/60 mt-1 leading-relaxed">ویژه شرکت‌های توزیع، فروش گرم و سرد و بنکداری</p>
                        </div>
                        <div class="flex items-baseline gap-1 py-3 border-y border-base-200">
                            <span class="text-2xl font-black text-base-content font-mono">۳۵,۰۰۰,۰۰۰</span>
                            <span class="text-[10px] text-base-content/60">تومان/سالانه</span>
                        </div>
                        <ul class="space-y-2 text-xs text-base-content/80">
                            <li class="flex items-center gap-1.5"><span class="text-emerald-600 font-bold">✓</span> ۵ کاربر LAN + تبلت ویزیتورها</li>
                            <li class="flex items-center gap-1.5"><span class="text-emerald-600 font-bold">✓</span> ۵ شرکت / سال مالی</li>
                            <li class="flex items-center gap-1.5 font-bold text-red-600"><span class="text-emerald-600 font-bold">✓</span> ۱۶ صنف کامل و باز</li>
                            <li class="flex items-center gap-1.5 font-bold text-red-600"><span class="text-emerald-600 font-bold">✓</span> هسته تخصصی پخش مویرگی</li>
                            <li class="flex items-center gap-1.5"><span class="text-emerald-600 font-bold">✓</span> انبار ماشین (وان) و مسیربندی</li>
                            <li class="flex items-center gap-1.5"><span class="text-emerald-600 font-bold">✓</span> موتور پورسانت پلکانی بازاریاب‌ها</li>
                            <li class="flex items-center gap-1.5"><span class="text-emerald-600 font-bold">✓</span> همگام‌سازی نامحدود شعب و تبلت‌ها</li>
                            <li class="flex items-center gap-1.5"><span class="text-emerald-600 font-bold">✓</span> حقوق و دستمزد تا ۲۰ پرسنل</li>
                        </ul>
                    </div>
                    <div class="pt-6">
                        <a href="tel:02188884422" class="btn btn-outline btn-error btn-block rounded-xl font-bold text-xs">سفارش نسخه مویرگی</a>
                    </div>
                </div>

                <!-- 4. Manufacturing Plan -->
                <div class="bg-base-100 border border-base-300 rounded-3xl p-6 shadow-sm hover:border-red-500/40 transition flex flex-col justify-between relative">
                    <div class="space-y-4">
                        <div class="flex justify-between items-center">
                            <span class="badge badge-ghost font-bold text-[11px] text-amber-700">تولید و کارخانجات</span>
                            <span class="text-xl">⚙️</span>
                        </div>
                        <div>
                            <h3 class="text-lg font-black text-base-content">نسخه تولیدی</h3>
                            <div class="text-xs text-amber-600 font-bold mt-0.5">فرمول ساخت و بهای تمام‌شده</div>
                            <p class="text-[11px] text-base-content/60 mt-1 leading-relaxed">ویژه کارگاه‌ها، صنایع تبدیلی و کارخانه‌های تولیدی</p>
                        </div>
                        <div class="flex items-baseline gap-1 py-3 border-y border-base-200">
                            <span class="text-2xl font-black text-base-content font-mono">۵۰,۰۰۰,۰۰۰</span>
                            <span class="text-[10px] text-base-content/60">تومان/سالانه</span>
                        </div>
                        <ul class="space-y-2 text-xs text-base-content/80">
                            <li class="flex items-center gap-1.5"><span class="text-success font-bold">✓</span> ۵ کاربر محلی LAN</li>
                            <li class="flex items-center gap-1.5"><span class="text-success font-bold">✓</span> ۵ شرکت / سال مالی</li>
                            <li class="flex items-center gap-1.5 font-bold text-amber-600"><span class="text-success font-bold">✓</span> ۱۶ صنف کامل و باز</li>
                            <li class="flex items-center gap-1.5 font-bold text-amber-600"><span class="text-success font-bold">✓</span> فرمول ساخت (BOM) و سفارش تولید</li>
                            <li class="flex items-center gap-1.5"><span class="text-success font-bold">✓</span> بهای تمام‌شده محصول و سربار مستقیم</li>
                            <li class="flex items-center gap-1.5"><span class="text-success font-bold">✓</span> انبار مواد اولیه و کالای در جریان</li>
                            <li class="flex items-center gap-1.5"><span class="text-success font-bold">✓</span> مراکز هزینه خطوط تولید</li>
                            <li class="flex items-center gap-1.5"><span class="text-success font-bold">✓</span> حقوق و دستمزد پرسنل شیفت و کارگاهی</li>
                        </ul>
                    </div>
                    <div class="pt-6">
                        <a href="tel:02188884422" class="btn btn-outline btn-error btn-block rounded-xl font-bold text-xs">سفارش نسخه تولیدی</a>
                    </div>
                </div>

                <!-- 5. Enterprise Plan (Gold) -->
                <div class="bg-base-100 border border-base-300 rounded-3xl p-6 shadow-sm hover:border-red-500/40 transition flex flex-col justify-between relative">
                    <div class="space-y-4">
                        <div class="flex justify-between items-center">
                            <span class="badge badge-error text-white font-bold text-[11px]">هلدینگ‌ها و سازمان‌ها</span>
                            <span class="text-xl">🥇</span>
                        </div>
                        <div>
                            <h3 class="text-lg font-black text-base-content">نسخه طلایی</h3>
                            <div class="text-xs text-red-600 font-bold mt-0.5">جامع سازمانی و هلدینگ</div>
                            <p class="text-[11px] text-base-content/60 mt-1 leading-relaxed">دسترسی نامحدود به تمامی ماژول‌ها، شعبات و هوش مصنوعی</p>
                        </div>
                        <div class="flex items-baseline gap-1 py-3 border-y border-base-200">
                            <span class="text-2xl font-black text-base-content font-mono">۸۰,۰۰۰,۰۰۰</span>
                            <span class="text-[10px] text-base-content/60">تومان/سالانه</span>
                        </div>
                        <ul class="space-y-2 text-xs text-base-content/80">
                            <li class="flex items-center gap-1.5 font-bold text-red-600"><span class="text-emerald-600 font-bold">✓</span> کاربران محلی LAN نامحدود</li>
                            <li class="flex items-center gap-1.5 font-bold text-red-600"><span class="text-emerald-600 font-bold">✓</span> شرکت‌ها و سال‌های مالی نامحدود</li>
                            <li class="flex items-center gap-1.5 font-bold text-red-600"><span class="text-emerald-600 font-bold">✓</span> ۱۶ صنف کامل و باز</li>
                            <li class="flex items-center gap-1.5"><span class="text-emerald-600 font-bold">✓</span> تمامی ماژول‌های سیستم (*) باز</li>
                            <li class="flex items-center gap-1.5"><span class="text-emerald-600 font-bold">✓</span> پخش مویرگی + فرمول ساخت تولید</li>
                            <li class="flex items-center gap-1.5"><span class="text-emerald-600 font-bold">✓</span> دستیار هوش مصنوعی و ورود فاکتور با OCR</li>
                            <li class="flex items-center gap-1.5"><span class="text-emerald-600 font-bold">✓</span> تفکیک وظایف و کنترل داخلی (SoD)</li>
                            <li class="flex items-center gap-1.5"><span class="text-emerald-600 font-bold">✓</span> پشتیبانی VIP و خدمات سفارشی‌سازی</li>
                        </ul>
                    </div>
                    <div class="pt-6">
                        <a href="tel:02188884422" class="btn btn-error text-white btn-block rounded-xl font-bold text-xs shadow-md shadow-red-500/20">سفارش نسخه سازمانی</a>
                    </div>
                </div>
            </div>
        </section>

        <!-- 16 Specialized Industry Profiles Showcase -->
        <section id="industries" class="space-y-8 scroll-mt-28">
            <div class="text-center space-y-2 max-w-2xl mx-auto">
                <span class="badge badge-error text-white badge-sm font-bold">مزیت رقابتی بی‌نظیر</span>
                <h2 class="text-2xl sm:text-3xl font-black text-base-content">۱۶ صنف تخصصی بازار ایران با زبان و عرف همان صنف</h2>
                <p class="text-xs text-base-content/60">نیازی به خرید نرم‌افزارهای جداگانه نیست! نپتون با یک کلیک به زبان صنف شما صحبت می‌کند.</p>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-8 gap-3">
                @php
                    $trades = [
                        ['emoji' => '💎', 'name' => 'طلا و جواهر', 'badge' => 'عیار، مظنه و سود'],
                        ['emoji' => '🚗', 'name' => 'لوازم یدکی', 'badge' => 'پارت‌نامبر و سود اتحادیه'],
                        ['emoji' => '🔧', 'name' => 'تعمیرگاه خودرو', 'badge' => 'اجرت و پذیرش ماشین'],
                        ['emoji' => '📱', 'name' => 'موبایل و تبلت', 'badge' => 'ردیابی IMEI و ۴٪ سود'],
                        ['emoji' => '🏗️', 'name' => 'آهن‌آلات و فولاد', 'badge' => 'جدول اشتال و باسکول'],
                        ['emoji' => '👗', 'name' => 'پوشاک و کفش', 'badge' => 'ماتریس سایز و رنگ'],
                        ['emoji' => '🧁', 'name' => 'قنادی و خشکبار', 'badge' => 'خالص‌فروشی و کسر جعبه'],
                        ['emoji' => '🛒', 'name' => 'سوپرمارکت', 'badge' => 'بارکد سریع و انقضا FEFO'],
                        ['emoji' => '☕', 'name' => 'رستوران و کافه', 'badge' => 'فیش آشپزخانه و Food Cost'],
                        ['emoji' => '📺', 'name' => 'لوازم خانگی', 'badge' => 'شماره سریال و گارانتی'],
                        ['emoji' => '💊', 'name' => 'دارو و سلامت', 'badge' => 'کد IRC و سامانه تی‌تک'],
                        ['emoji' => '🧶', 'name' => 'فرش و نساجی', 'badge' => 'متراژ، شانه و تراکم'],
                        ['emoji' => '🧱', 'name' => 'مصالح ساختمانی', 'badge' => 'پاکت، تن و کرایه حمل'],
                        ['emoji' => '📚', 'name' => 'کتاب و تحریر', 'badge' => 'شابک ISBN و تخفیف ناشر'],
                        ['emoji' => '📊', 'name' => 'هوش تجاری', 'badge' => 'دوره گردش و سلامت مالی'],
                        ['emoji' => '🏬', 'name' => 'بازرگانی عمومی', 'badge' => 'فروشگاه‌های زنجیره‌ای'],
                    ];
                @endphp

                @foreach ($trades as $trade)
                    <div class="bg-base-100 border border-base-200 hover:border-primary rounded-2xl p-3 text-center transition shadow-xs flex flex-col justify-between items-center gap-1.5 group">
                        <div class="text-2xl group-hover:scale-125 transition-transform">{{ $trade['emoji'] }}</div>
                        <div class="text-xs font-bold text-base-content mt-1">{{ $trade['name'] }}</div>
                        <div class="text-[9px] text-base-content/50 leading-tight">{{ $trade['badge'] }}</div>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- Interactive Custom Configurator & Add-on Calculator -->
        <section id="calculator" class="bg-base-100 border border-base-300 rounded-3xl p-6 sm:p-10 shadow-sm scroll-mt-28" x-data="{
            basePlan: 'basic',
            basePrices: { basic: 5000000, professional: 15000000, distribution: 35000000, manufacturing: 50000000, enterprise: 80000000 },
            addonPrices: {
                pos_retail: 1500000,
                distribution: 4500000,
                production_bom: 5500000,
                hr_payroll: 2500000,
                sms_automation: 1200000,
                customer_loyalty: 1400000,
                telephony_voip: 1100000,
                official_inquiries: 800000,
                installment_financing: 1500000,
                ai_copilot: 3200000,
                migration_tools: 800000
            },
            selectedAddons: [],
            extraUsers: 0,
            userPrice: 750000,

            isAddonDisabled(key) {
                if (this.basePlan === 'enterprise') return true;
                if (this.basePlan === 'distribution' && key === 'distribution') return true;
                if (this.basePlan === 'manufacturing' && key === 'production_bom') return true;
                if (['professional', 'distribution', 'manufacturing'].includes(this.basePlan)) {
                    return ['pos_retail', 'customer_loyalty', 'sms_automation', 'hr_payroll', 'telephony_voip', 'official_inquiries', 'installment_financing', 'migration_tools'].includes(key);
                }
                return false;
            },

            calculateTotal() {
                if (this.basePlan === 'enterprise') return this.basePrices.enterprise + (this.extraUsers * this.userPrice);
                let sum = this.basePrices[this.basePlan] || 5000000;
                for (const key of this.selectedAddons) {
                    if (!this.isAddonDisabled(key) && this.addonPrices[key]) {
                        sum += this.addonPrices[key];
                    }
                }
                sum += (this.extraUsers * this.userPrice);
                return sum;
            }
        }">
            <div class="max-w-3xl mb-8">
                <span class="badge badge-error text-white badge-sm font-bold mb-2">محاسبه‌گر هوشمند</span>
                <h2 class="text-2xl sm:text-3xl font-black text-base-content">محاسبه آنلاین قیمت لایسنس و افزودنی‌ها</h2>
                <p class="text-xs text-base-content/60 mt-1">پکیج پایه را انتخاب کنید و ماژول‌ها یا کاربران دلخواهتان را اضافه کنید تا هزینه سالانه دقیق محاسبه شود.</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Selectors Left Column -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Base Plan Radio -->
                    <div class="space-y-2">
                        <label class="text-xs font-bold text-base-content/80">۱. نگارش مد نظر خود را انتخاب کنید:</label>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                            <label class="flex items-center justify-between p-3 rounded-2xl border cursor-pointer transition text-xs"
                                   :class="basePlan === 'basic' ? 'border-red-600 bg-red-500/10 font-bold text-red-600' : 'border-base-200 bg-base-200/40'">
                                <div class="flex items-center gap-1.5">
                                    <input type="radio" x-model="basePlan" value="basic" class="radio radio-error radio-xs" />
                                    <span>فروشگاهی (برنزی)</span>
                                </div>
                                <span class="font-mono text-[10px] text-red-600">۵.۰ م</span>
                            </label>

                            <label class="flex items-center justify-between p-3 rounded-2xl border cursor-pointer transition text-xs"
                                   :class="basePlan === 'professional' ? 'border-red-600 bg-red-500/10 font-bold text-red-600' : 'border-base-200 bg-base-200/40'">
                                <div class="flex items-center gap-1.5">
                                    <input type="radio" x-model="basePlan" value="professional" class="radio radio-error radio-xs" />
                                    <span>بازرگانی (نقره‌ای)</span>
                                </div>
                                <span class="font-mono text-[10px] text-red-600">۱۵.۰ م</span>
                            </label>

                            <label class="flex items-center justify-between p-3 rounded-2xl border cursor-pointer transition text-xs"
                                   :class="basePlan === 'distribution' ? 'border-red-600 bg-red-500/10 font-bold text-red-600' : 'border-base-200 bg-base-200/40'">
                                <div class="flex items-center gap-1.5">
                                    <input type="radio" x-model="basePlan" value="distribution" class="radio radio-error radio-xs" />
                                    <span>پخش مویرگی</span>
                                </div>
                                <span class="font-mono text-[10px] text-rose-600">۳۵.۰ م</span>
                            </label>

                            <label class="flex items-center justify-between p-3 rounded-2xl border cursor-pointer transition text-xs"
                                   :class="basePlan === 'manufacturing' ? 'border-red-600 bg-red-500/10 font-bold text-red-600' : 'border-base-200 bg-base-200/40'">
                                <div class="flex items-center gap-1.5">
                                    <input type="radio" x-model="basePlan" value="manufacturing" class="radio radio-error radio-xs" />
                                    <span>تولیدی و صنعتی</span>
                                </div>
                                <span class="font-mono text-[10px] text-amber-600">۵۰.۰ م</span>
                            </label>

                            <label class="flex items-center justify-between p-3 rounded-2xl border cursor-pointer transition text-xs sm:col-span-2"
                                   :class="basePlan === 'enterprise' ? 'border-red-600 bg-red-500/10 font-bold text-red-600' : 'border-base-200 bg-base-200/40'">
                                <div class="flex items-center gap-1.5">
                                    <input type="radio" x-model="basePlan" value="enterprise" class="radio radio-error radio-xs" />
                                    <span>جامع سازمانی و هلدینگ (طلایی)</span>
                                </div>
                                <span class="font-mono text-[10px] text-red-600 font-bold">۸۰.۰ م (همه امکانات باز)</span>
                            </label>
                        </div>
                    </div>

                    <!-- Addon Modules Checkboxes -->
                    <div class="space-y-2" x-show="basePlan !== 'enterprise'">
                        <label class="text-xs font-bold text-base-content/80">۲. ماژول‌های افزونه مورد نیاز را تیک بزنید:</label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                            <template x-for="(price, key) in addonPrices" :key="key">
                                <label class="flex items-center justify-between p-2.5 rounded-xl border border-base-200 bg-base-200/30 hover:bg-base-200/70 transition cursor-pointer text-xs"
                                       :class="isAddonDisabled(key) ? 'opacity-50 cursor-not-allowed bg-base-200/10' : ''">
                                    <div class="flex items-center gap-2">
                                        <input type="checkbox" :value="key" x-model="selectedAddons" :disabled="isAddonDisabled(key)" class="checkbox checkbox-error checkbox-xs rounded" />
                                        <span x-text="key.replaceAll('_', ' ').toUpperCase()"></span>
                                        <span x-show="isAddonDisabled(key)" class="badge badge-xs text-[9px]">شامل در نگارش</span>
                                    </div>
                                    <span class="font-mono text-[11px] text-base-content/70" x-text="(price / 1000000) + ' م تومان'"></span>
                                </label>
                            </template>
                        </div>
                    </div>

                    <!-- Extra Users Slider -->
                    <div class="p-4 bg-base-200/40 rounded-2xl border border-base-200 flex items-center justify-between gap-4">
                        <div>
                            <div class="text-xs font-bold text-base-content">کاربران مازاد همزمان شبکه (LAN):</div>
                            <div class="text-[11px] text-base-content/60">هر کاربر اضافه: ۷۵۰,۰۰۰ تومان / سالانه</div>
                        </div>
                        <div class="flex items-center gap-3">
                            <button type="button" @click="extraUsers = Math.max(0, extraUsers - 1)" class="btn btn-sm btn-circle btn-ghost border border-base-300">-</button>
                            <span class="font-mono font-bold text-base tabular-nums" x-text="extraUsers"></span>
                            <button type="button" @click="extraUsers++" class="btn btn-sm btn-circle btn-ghost border border-base-300">+</button>
                        </div>
                    </div>
                </div>

                <!-- Live Price Calculation Card -->
                <div class="bg-gradient-to-br from-base-100 to-red-500/10 border-2 border-red-500/30 rounded-3xl p-6 flex flex-col justify-between shadow-xl">
                    <div class="space-y-4">
                        <div class="text-xs font-bold uppercase tracking-wider text-red-600">پیش‌فاکتور آنلاین لایسنس</div>
                        <div>
                            <div class="text-xs text-base-content/60">مجموع سرمایه‌گذاری سالانه:</div>
                            <div class="text-3xl font-black text-red-600 font-mono mt-1" x-text="new Intl.NumberFormat('fa-IR').format(calculateTotal()) + ' تومان'"></div>
                        </div>

                        <div class="divider my-2"></div>

                        <div class="space-y-2 text-xs">
                            <div class="flex justify-between">
                                <span class="text-base-content/60">پکیج پایه انتخابی:</span>
                                <span class="font-bold" x-text="basePlan === 'basic' ? 'فروشگاهی (برنزی)' : (basePlan === 'professional' ? 'بازرگانی (نقره‌ای)' : (basePlan === 'distribution' ? 'پخش مویرگی' : (basePlan === 'manufacturing' ? 'تولیدی' : 'سازمانی (طلایی)')))"></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-base-content/60">ماژول‌های اضافه:</span>
                                <span class="font-mono font-bold" x-text="selectedAddons.length + ' ماژول'"></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-base-content/60">کاربران مازاد:</span>
                                <span class="font-mono font-bold" x-text="extraUsers + ' کاربر'"></span>
                            </div>
                            <div class="flex justify-between text-emerald-600">
                                <span>پشتیبانی و آپدیت:</span>
                                <span class="font-bold">رایگان (۱ سال)</span>
                            </div>
                        </div>
                    </div>

                    <div class="pt-6 space-y-2">
                        <a href="tel:02188884422" class="btn btn-error text-white btn-block rounded-xl font-bold shadow-md shadow-red-500/25 text-xs hover:scale-105 transition-transform">
                            ثبت سفارش تلفنی و دریافت فوری کد
                        </a>
                        <div class="text-[10px] text-center text-base-content/50">فعال‌سازی آنی پس از پرداخت با امضای رمزنگاری‌شده</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 16 Modules Showcase -->
        <section id="modules" class="space-y-8 scroll-mt-28">
            <div class="text-center space-y-2 max-w-2xl mx-auto">
                <span class="badge badge-error text-white font-bold text-xs">زیرسیستم‌های یکپارچه</span>
                <h2 class="text-2xl sm:text-3xl font-black text-base-content">۱۶ ماژول قدرتمند نپتون</h2>
                <p class="text-xs text-base-content/60">هر آنچه یک بنگاه اقتصادی مدرن از یک سیستم یکپارچه انتظار دارد</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach ($modules as $mod)
                    <div class="bg-base-100 border border-base-300 rounded-2xl p-5 hover:border-red-500/50 transition space-y-3 shadow-sm">
                        <div class="flex items-center justify-between">
                            <div class="w-10 h-10 rounded-xl bg-red-500/10 text-red-600 flex items-center justify-center text-xl">
                                {{ $mod['icon'] }}
                            </div>
                            <span class="badge badge-ghost badge-xs">{{ $mod['category'] }}</span>
                        </div>
                        <div>
                            <h4 class="font-bold text-sm text-base-content">{{ $mod['title'] }}</h4>
                            <p class="text-xs text-base-content/60 mt-1 leading-relaxed">{{ $mod['description'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

                <!-- Support & Advisory Desk (الهام از میز پشتیبانی هلو) -->
        <section id="support-desk" class="bg-base-100 border border-base-300 rounded-3xl p-6 sm:p-10 shadow-xl space-y-8 text-right">
            <!-- Section Header -->
            <div class="text-center space-y-2 max-w-2xl mx-auto">
                <span class="badge badge-error text-white font-bold text-xs px-3.5 py-1.5 shadow-sm">
                    🎧 پشتیبانی و همراهی دائمی
                </span>
                <h2 class="text-2xl sm:text-4xl font-black text-base-content tracking-tight">
                    میز آموزش، استقرار و پشتیبانی نپتون
                </h2>
                <p class="text-xs sm:text-sm text-base-content/70 leading-relaxed max-w-xl mx-auto">
                    تیم متخصصان حسابداری و نرم‌افزار نپتون در تمام مراحل خرید، نصب و کار با سیستم در کنار شماست.
                </p>
            </div>

            <!-- 2-Column Balanced Content: Left = Presenter Card, Right = 4 Action Cards -->
            <div class="flex flex-col lg:flex-row items-stretch gap-6">
                <!-- 4 Support Action Cards -->
                <div class="flex-1 grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="p-5 rounded-2xl bg-base-200/40 border border-base-300 hover:border-red-500/50 hover:shadow-md transition flex flex-col justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-2xl bg-red-500/10 text-red-600 flex items-center justify-center text-xl font-bold shrink-0">
                                📞
                            </div>
                            <div>
                                <div class="font-black text-sm text-base-content">مرکز تماس و خط ویژه</div>
                                <div class="text-[11px] text-base-content/60 mt-0.5">پاسخگویی کمتر از ۳ دقیقه</div>
                            </div>
                        </div>
                        <p class="text-xs text-base-content/70 leading-relaxed">
                            پاسخگویی سریع کارشناسان در ساعات اداری و ایام حساس اظهارنامه مالیاتی.
                        </p>
                        <a href="tel:02188884422" class="btn btn-outline btn-error btn-sm rounded-xl font-bold font-mono text-xs flex items-center justify-between" dir="ltr">
                            <span class="font-bold">۰۲۱ - ۹۱۰۰۰۰۰۰</span>
                            <span>📞 تماس مستقیم</span>
                        </a>
                    </div>

                    <div class="p-5 rounded-2xl bg-base-200/40 border border-base-300 hover:border-red-500/50 hover:shadow-md transition flex flex-col justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-2xl bg-emerald-500/10 text-emerald-600 flex items-center justify-center text-xl font-bold shrink-0">
                                🎓
                            </div>
                            <div>
                                <div class="font-black text-sm text-base-content">آموزش رایگان و فیلم‌ها</div>
                                <div class="text-[11px] text-emerald-600 font-bold mt-0.5">۱۰۰٪ رایگان و جامع</div>
                            </div>
                        </div>
                        <p class="text-xs text-base-content/70 leading-relaxed">
                            دسترسی به ده‌ها ساعت ویدئوی آموزشی گام‌به‌گام از صفر تا صد صدور سند و بستن حساب‌ها.
                        </p>
                        <a href="/video-tour.html" class="btn btn-ghost btn-sm text-red-600 hover:bg-red-50 rounded-xl font-bold text-xs flex items-center justify-between">
                            <span>ورود به دوره ویدیویی</span>
                            <span>←</span>
                        </a>
                    </div>

                    <div class="p-5 rounded-2xl bg-base-200/40 border border-base-300 hover:border-red-500/50 hover:shadow-md transition flex flex-col justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-2xl bg-sky-500/10 text-sky-600 flex items-center justify-center text-xl font-bold shrink-0">
                                💻
                            </div>
                            <div>
                                <div class="font-black text-sm text-base-content">استقرار و نصب حضوری/آنلاین</div>
                                <div class="text-[11px] text-sky-600 font-bold mt-0.5">راه‌اندازی شبکه و سخت‌افزار</div>
                            </div>
                        </div>
                        <p class="text-xs text-base-content/70 leading-relaxed">
                            راه‌اندازی کامل شبکه، اتصال بارکدخوان، فیش‌پرینتر و پوز، و واردسازی اطلاعات گذشته.
                        </p>
                        <div class="text-[11px] font-bold text-emerald-600 bg-emerald-50 px-3 py-1.5 rounded-xl border border-emerald-200 text-center">
                            ✓ نصب و راه‌اندازی اولیه رایگان
                        </div>
                    </div>

                    <div class="p-5 rounded-2xl bg-base-200/40 border border-base-300 hover:border-red-500/50 hover:shadow-md transition flex flex-col justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-2xl bg-amber-500/10 text-amber-600 flex items-center justify-center text-xl font-bold shrink-0">
                                🛡️
                            </div>
                            <div>
                                <div class="font-black text-sm text-base-content">ضمانت بازگشت وجه ۳۰ روزه</div>
                                <div class="text-[11px] text-amber-600 font-bold mt-0.5">گارانتی بی‌قیدوشرط</div>
                            </div>
                        </div>
                        <p class="text-xs text-base-content/70 leading-relaxed">
                            در صورت عدم رضایت یا عدم تطابق با نیاز کسب‌وکار شما، هزینه لایسنس بازگردانده می‌شود.
                        </p>
                        <div class="text-[11px] font-bold text-amber-700 bg-amber-50 px-3 py-1.5 rounded-xl border border-amber-200 text-center">
                            ★ گارانتی طلایی رضایت مشتری
                        </div>
                    </div>
                </div>

                <!-- Presenter Showcase Card -->
                <div class="w-full lg:w-80 shrink-0 bg-gradient-to-br from-red-600 via-rose-600 to-red-700 text-white rounded-3xl p-6 sm:p-7 shadow-xl shadow-red-500/25 flex flex-col items-center justify-between text-center relative overflow-hidden">
                    <div class="relative w-36 h-36 sm:w-40 sm:h-40 rounded-full overflow-hidden border-4 border-white/30 shadow-2xl bg-white/10 shrink-0 mb-4">
                        <img src="/images/teaser/arash_presenter_cutout.png" alt="مشاور مالی نپتون" class="w-full h-full object-cover object-top filter brightness-105">
                    </div>
                    <div class="space-y-2">
                        <span class="inline-block px-3 py-1 rounded-full bg-amber-400 text-slate-900 font-black text-xs shadow-sm">
                            مشاوره تخصصی و رایگان
                        </span>
                        <h3 class="font-black text-lg sm:text-xl text-white">نیاز به راهنمایی در انتخاب پکیج دارید؟</h3>
                        <p class="text-xs text-white/85 leading-relaxed max-w-xs">
                            همین حالا با کارشناسان رسمی نپتون تماس بگیرید تا مناسب‌ترین نگارش را متناسب با صنف‌تان معرفی کنند.
                        </p>
                    </div>
                    <div class="w-full pt-5">
                        <a href="tel:02188884422" class="btn bg-white hover:bg-amber-100 text-red-700 border-none w-full rounded-2xl font-black text-sm shadow-xl flex items-center justify-center gap-2 transition-transform hover:scale-105 active:scale-95">
                            <span>📞</span>
                            <span class="font-mono text-base font-bold" dir="ltr">۰۲۱ - ۹۱۰۰۰۰۰۰</span>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- FAQ Section -->
        <section id="faq" class="max-w-3xl mx-auto space-y-6 scroll-mt-28">
            <div class="text-center space-y-2 mb-8">
                <h2 class="text-2xl font-black text-base-content">پرسش‌های متداول مشتریان</h2>
                <p class="text-xs text-base-content/60">پاسخ به سوالات پرتکرار پیرامون لایسنس و فعال‌سازی</p>
            </div>

            <div class="space-y-3">
                <div class="collapse collapse-plus bg-base-100 border border-base-300 rounded-2xl">
                    <input type="radio" name="faq-accordion" checked="checked" />
                    <div class="collapse-title text-sm font-bold text-base-content">
                        آیا نرم‌افزار نپتون بدون اینترنت هم کار می‌کند؟
                    </div>
                    <div class="collapse-content text-xs text-base-content/70 leading-relaxed">
                        بله، ۱۰۰٪! هسته نرم‌افزار، حسابداری، انبارداری، صدور فاکتور و کارتخوان‌ها به صورت کاملاً آفلاین و محلی (Offline-First) اجرا می‌شوند و لایسنس شما نیز به صورت ریاضی و بدون نیاز به اینترنت اعتبارسنجی می‌گردد.
                    </div>
                </div>

                <div class="collapse collapse-plus bg-base-100 border border-base-300 rounded-2xl">
                    <input type="radio" name="faq-accordion" />
                    <div class="collapse-title text-sm font-bold text-base-content">
                        اگر لایسنس سالانه منقضی شود، آیا اطلاعات من پاک خواهد شد؟
                    </div>
                    <div class="collapse-content text-xs text-base-content/70 leading-relaxed">
                        خیر، به هیچ وجه! دیتابیس مالی شما همیشه در اختیارتان باقی می‌ماند. پس از پایان اعتبار، سیستم یک مهلت ۱۴ روزه کاری داده و سپس به حالت فقط-خواندنی (Read-Only) می‌رود تا بتوانید گزارشات و اسناد گذشته را مشاهده و چاپ کنید.
                    </div>
                </div>

                <div class="collapse collapse-plus bg-base-100 border border-base-300 rounded-2xl">
                    <input type="radio" name="faq-accordion" />
                    <div class="collapse-title text-sm font-bold text-base-content">
                        چگونه می‌توانم بعداً ماژول‌های جدید مثل سامانه مودیان یا اصناف دیگر را اضافه کنم؟
                    </div>
                    <div class="collapse-content text-xs text-base-content/70 leading-relaxed">
                        خیلی ساده؛ نیازی به نصب مجدد یا پاک کردن برنامه ندارید. کافیست کد فعال‌سازی افزونه را از واحد فروش دریافت کنید و در منوی مدیریت لایسنس وارد نمایید تا ماژول در همان لحظه برایتان باز شود.
                    </div>
                </div>
            </div>
        </section>

    </main>

    <!-- COMPREHENSIVE 4-COLUMN FOOTER (الهام گرفته از فوتر هلو) -->
    <footer class="bg-base-100 border-t border-base-300 mt-20 pt-16 pb-10 text-xs text-base-content/70">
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
                    <h4 class="font-black text-sm text-base-content border-b border-base-200 pb-2">پکیج‌های نپتون</h4>
                    <ul class="space-y-2 text-xs">
                        <li><a href="#plans" class="hover:text-error transition">اصناف و فروشگاهی</a></li>
                        <li><a href="#plans" class="hover:text-error transition">تجاری و شرکتی</a></li>
                        <li><a href="#plans" class="hover:text-error transition">پخش مویرگی و ویزیتوری</a></li>
                        <li><a href="#plans" class="hover:text-error transition">تولیدی و صنعتی</a></li>
                        <li><a href="#plans" class="hover:text-error transition">هلدینگ و چندشرکتی</a></li>
                    </ul>
                </div>

                <!-- Col 3: Services & Portals -->
                <div class="space-y-3">
                    <h4 class="font-black text-sm text-base-content border-b border-base-200 pb-2">خدمات و سامانه‌ها</h4>
                    <ul class="space-y-2 text-xs">
                        <li><a href="{{ route('landing') }}#features-split" class="hover:text-error transition">سامانه مودیان مستقیم (CSR)</a></li>
                        <li><a href="{{ route('landing') }}#backup-engine" class="hover:text-error transition">موتور پشتیبان ۳-۲-۱ تلگرام</a></li>
                        <li><a href="{{ route('landing') }}#analytics" class="hover:text-error transition">داشبورد هوش تجاری و نمودارها</a></li>
                        <li><a href="{{ route('landing') }}#calculator" class="hover:text-error transition">محاسبه‌گر صرفه‌جویی سالانه</a></li>
                        <li><a href="{{ route('download.installer') }}" class="hover:text-error transition font-bold">دانلود فایل نصبی ویندوز</a></li>
                    </ul>
                </div>

                <!-- Col 4: Resources & Media -->
                <div class="space-y-3">
                    <h4 class="font-black text-sm text-base-content border-b border-base-200 pb-2">رسانه‌ها و راهنما</h4>
                    <ul class="space-y-2 text-xs">
                        <li><a href="{{ route('tour') }}" class="hover:text-error transition flex items-center gap-1"><span>📸</span> <span>تور تصویری ۲۵ بخش</span></a></li>
                        <li><a href="{{ route('video.tour') }}" class="hover:text-error transition flex items-center gap-1"><span>🎬</span> <span>ویدئوی تعاملی گوینده‌دار</span></a></li>
                        <li><a href="{{ route('teaser') }}" class="hover:text-error transition flex items-center gap-1"><span>⚡</span> <span>تیزر سینمایی ۶۰ ثانیه‌ای</span></a></li>
                        <li><a href="{{ route('landing') }}#comparison" class="hover:text-error transition">مقایسه با هلو، سپیدار و دشت</a></li>
                        <li><a href="#faq" class="hover:text-error transition">پرسش‌های متداول</a></li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-base-300 pt-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-[11px] text-base-content/50">
                <div>
                    © {{ date('Y') }} تمامی حقوق مادی و معنوی متعلق به نرم‌افزار حسابداری «نپتون» است.
                </div>
                <div class="flex items-center gap-3">
                    <span>توسعه‌یافته با استانداردهای حسابداری دوبل و قوانین مالیاتی ایران</span>
                    <span>•</span>
                    <span class="font-mono">v2.6.0 Production Ready</span>
                </div>
            </div>
        </div>
    </footer>

</body>
</html>
