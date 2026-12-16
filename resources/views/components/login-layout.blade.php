<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->isLocale('fa') ? 'rtl' : 'ltr' }}" data-theme="light">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script>
        try {
            document.documentElement.setAttribute('data-theme', localStorage.getItem('theme') === 'dark' ? 'dark' : 'light');
        } catch (error) {}
    </script>
    <title>{{ $title ?? 'سامانه مالی و حسابداری نپتون (Neptune ERP)' }}</title>
    <link rel="icon" type="image/svg+xml" href="/images/neptune-logo.svg">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: Vazirmatn, system-ui, -apple-system, "Segoe UI", Roboto, Tahoma, sans-serif !important; }
    </style>
</head>

<body class="bg-slate-50 dark:bg-slate-950 text-base-content min-h-screen flex flex-col justify-between selection:bg-red-500 selection:text-white">

    <!-- Top Red Announcement Ribbon (الهام از هلو) -->
    <div class="bg-gradient-to-r from-red-700 via-rose-700 to-amber-700 text-white text-[11px] sm:text-xs py-1.5 px-4 shadow-sm border-b border-red-800">
        <div class="max-w-6xl mx-auto flex flex-wrap items-center justify-between gap-2 font-bold">
            <div class="flex items-center gap-3">
                <span class="flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-white animate-pulse"></span>
                    <span>سامانه یکپارچه مالی، انبار، صندوق و مودیان نپتون</span>
                </span>
                <span class="hidden md:inline text-white/40">•</span>
                <span class="hidden md:inline text-amber-200">معماری آفلاین‌اول و امنیت فوق‌پیشرفته</span>
            </div>
            <div class="flex items-center gap-4">
                <a href="tel:02188884422" class="hover:text-amber-200 transition flex items-center gap-1">
                    <span>📞</span>
                    <span>پشتیبانی: <span class="font-mono" dir="ltr">۰۲۱-۸۸۸۸۴۴۲۲</span></span>
                </a>
            </div>
        </div>
    </div>

    <!-- Main Container -->
    <div class="flex-1 flex flex-col justify-center items-center px-4 py-8 relative overflow-hidden">
        <!-- Ambient background glow -->
        <div class="absolute -top-32 -left-32 w-96 h-96 bg-red-500/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-32 -right-32 w-96 h-96 bg-rose-500/10 rounded-full blur-3xl pointer-events-none"></div>

        <main class="w-full flex justify-center z-10">
            {{ $slot }}
        </main>
    </div>

    <!-- Minimal Modern Corporate Footer -->
    <footer class="py-4 border-t border-base-200/80 bg-base-100/60 backdrop-blur-sm text-center text-xs text-base-content/60">
        <div class="max-w-6xl mx-auto px-4 flex flex-col sm:flex-row items-center justify-between gap-3">
            <div class="flex items-center gap-2">
                <div class="w-5 h-5 rounded-md bg-gradient-to-br from-red-600 to-rose-700 p-0.5 flex items-center justify-center">
                    <img src="/images/neptune-logo.svg" alt="Neptune Logo" class="w-full h-full object-contain filter brightness-0 invert">
                </div>
                <span class="font-bold text-base-content/80">نرم‌افزار جامع مالی و حسابداری نپتون</span>
                <span class="text-base-content/40">•</span>
                <span class="font-mono text-[11px]">نسخه ۲.۶.۰</span>
            </div>

            <div class="flex items-center gap-4 text-[11px] font-medium">
                <a href="{{ route('landing') }}" class="hover:text-red-600 transition flex items-center gap-1">
                    <span>🏠</span> <span>معرفی و امکانات</span>
                </a>
                <span class="text-base-content/30">•</span>
                <a href="{{ route('pricing') }}" class="hover:text-red-600 transition flex items-center gap-1">
                    <span>⚡</span> <span>تعرفه‌ها و خرید اشتراک</span>
                </a>
                <span class="text-base-content/30">•</span>
                <a href="tel:02188884422" class="hover:text-red-600 transition flex items-center gap-1 font-bold text-red-600">
                    <span>📞</span> <span>۰۲۱-۸۸۸۸۴۴۲۲</span>
                </a>
            </div>

            <div class="text-[11px] text-base-content/50">
                © {{ date('Y') }} تمامی حقوق محفوظ است
            </div>
        </div>
    </footer>

</body>

</html>
