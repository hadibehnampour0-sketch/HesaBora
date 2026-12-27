<x-login-layout>
    <div class="w-full max-w-lg">
        <div class="card rounded-3xl border border-base-300 bg-base-100 shadow-2xl shadow-red-950/10 overflow-hidden transition-all">
            <!-- Top Red/Rose Accent Bar -->
            <div class="h-2 bg-gradient-to-r from-red-600 via-rose-600 to-amber-500 w-full"></div>

            <div class="p-8 sm:p-10 space-y-6">
                <!-- Brand Header -->
                <div class="flex flex-col items-center text-center">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-red-600 to-rose-700 p-3 shadow-xl shadow-red-500/25 border border-red-500/30 mb-3 flex items-center justify-center text-2xl text-white">
                        🏢
                    </div>
                    <h1 class="font-black text-2xl tracking-tight text-base-content">{{ __('راه‌اندازی شرکت و دوره مالی') }}</h1>
                    
                    <!-- Steps Indicator -->
                    <div class="flex items-center gap-2 mt-3 text-[11px] font-bold">
                        <span class="px-2.5 py-1 rounded-full bg-emerald-600 text-white">✓ حساب کاربری</span>
                        <span class="text-base-content/30">←</span>
                        <span class="px-2.5 py-1 rounded-full bg-emerald-600 text-white">✓ تأیید ایمیل</span>
                        <span class="text-base-content/30">←</span>
                        <span class="px-2.5 py-1 rounded-full bg-red-600 text-white">۳. راه‌اندازی شرکت</span>
                    </div>

                    <p class="text-xs text-base-content/70 mt-3 leading-relaxed">
                        {{ __('اطلاعات نخستین شرکت یا فروشگاه خود را وارد کنید. سرفصل‌های استاندارد حسابداری به طور خودکار آماده‌سازی می‌شوند.') }}
                    </p>
                </div>

                <x-show-message-bags />

                @if ($errors->any())
                    <div class="alert alert-error text-xs rounded-2xl font-medium flex items-center gap-2 shadow-sm text-white">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        <div class="space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        </div>
                    </div>
                @endif

                <form method="POST" action="{{ route('registered-user.company.store') }}" class="space-y-4">
                    @csrf

                    <div class="space-y-1.5">
                        <label for="name" class="block text-xs font-bold text-base-content/80">{{ __('نام شرکت / فروشگاه / واحد تجاری') }}</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-base-content/40">🏢</span>
                            <input type="text"
                                   name="name"
                                   id="name"
                                   value="{{ old('name') }}"
                                   placeholder="{{ __('مثال: شرکت بازرگانی نپتون یا فروشگاه نمونه پارس') }}"
                                   required
                                   autofocus
                                   class="input input-bordered w-full pr-10 rounded-xl text-sm focus:border-red-600 focus:outline-none bg-base-200/40" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="space-y-1.5">
                            <label for="fiscal_year" class="block text-xs font-bold text-base-content/80">{{ __('سال مالی اولیه') }}</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-base-content/40">📅</span>
                                <input type="text"
                                       name="fiscal_year"
                                       id="fiscal_year"
                                       value="{{ old('fiscal_year', toEnglish(jdate('Y'))) }}"
                                       placeholder="{{ __('سال مالی') }}"
                                       required
                                       class="input input-bordered w-full pr-10 rounded-xl text-sm focus:border-red-600 focus:outline-none bg-base-200/40 font-mono" />
                            </div>
                        </div>

                        <div class="space-y-1.5">
                            <label for="currency" class="block text-xs font-bold text-base-content/80">{{ __('واحد پول پیش‌فرض') }}</label>
                            <select name="currency" id="currency" class="select select-bordered w-full rounded-xl text-sm focus:border-red-600 focus:outline-none bg-base-200/40">
                                <option value="Rial" @selected(old('currency', 'Rial') === 'Rial')>ریال (IRR)</option>
                                <option value="Toman" @selected(old('currency') === 'Toman')>تومان (IRT)</option>
                            </select>
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <label for="phone_number" class="block text-xs font-bold text-base-content/80">{{ __('شماره تماس دفتر یا فروشگاه') }}</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-base-content/40">📞</span>
                            <input type="text"
                                   name="phone_number"
                                   id="phone_number"
                                   value="{{ old('phone_number') }}"
                                   placeholder="{{ __('مثال: ۰۲۱-۹۱۰۰۰۰۰۰ یا شماره همراه') }}"
                                   class="input input-bordered w-full pr-10 rounded-xl text-sm focus:border-red-600 focus:outline-none bg-base-200/40 dir-ltr text-left" />
                        </div>
                    </div>

                    <div class="p-3 bg-red-50/50 border border-red-200/70 rounded-2xl text-[11px] text-red-800 leading-relaxed">
                        ✨ <strong>راه‌اندازی خودکار:</strong> جدول سرفصل‌های کدینگ حسابداری (دارایی‌ها، بدهی‌ها، درآمدها و هزینه‌ها) متناسب با قوانین ایران بلافاصله در دیتابیس ساخته خواهند شد.
                    </div>

                    <button type="submit" class="btn btn-error text-white w-full rounded-xl font-black text-sm shadow-lg shadow-red-500/25 mt-2 hover:scale-[1.02] active:scale-[0.98] transition-all">
                        {{ __('راه‌اندازی شرکت و ورود به پیشخوان') }}
                    </button>
                </form>

                <div class="pt-4 border-t border-base-200 text-center text-xs">
                    <a href="{{ route('home') }}" class="text-base-content/70 hover:text-red-600 font-semibold transition">
                        {{ __('صرف‌نظر و ورود مستقیم') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-login-layout>
