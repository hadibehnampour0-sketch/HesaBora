<header class="bg-base-100/90 backdrop-blur-md border-b border-base-200 py-3 px-6 flex items-center justify-between shadow-xs">
    <div class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-red-600 to-rose-700 p-2 shadow-md shadow-red-500/20 flex items-center justify-center">
            <img src="/images/neptune-logo.svg" alt="Neptune Logo" class="w-full h-full object-contain filter brightness-0 invert">
        </div>
        <div>
            <h1 class="font-black text-sm text-base-content">{{ __('سامانه مالی و حسابداری نپتون') }}</h1>
            <span class="text-[10px] text-base-content/50">سامانه جامع مدیریت مالی و مودیان</span>
        </div>
    </div>
    <div class="flex items-center gap-3">
        <a href="tel:02188884422" class="hidden sm:flex items-center gap-1 text-xs text-red-600 font-bold hover:underline">
            <span>📞</span> <span>۰۲۱ - ۹۱۰۰۰۰۰۰</span>
        </a>
        <form method="POST" action="{{ route('locale') }}" class="language-picker__form">
            @csrf
            <label for="auth-locale" class="sr-only">{{ __('Language') }}</label>
            <select id="auth-locale" name="locale" class="locale select select-bordered select-xs rounded-lg text-xs" onchange="this.form.submit()">
                <option lang="fa" value="fa" @selected(app()->isLocale('fa'))>{{ __('فارسی') }}</option>
                <option lang="en" value="en" @selected(app()->isLocale('en'))>{{ __('English') }}</option>
            </select>
        </form>
    </div>
</header>
