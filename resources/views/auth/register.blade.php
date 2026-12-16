<x-login-layout>
    <div class="w-full max-w-md">
        <div class="card rounded-3xl border border-base-300 bg-base-100 shadow-2xl shadow-red-950/10 overflow-hidden transition-all">
            <!-- Top Red/Rose Accent Bar -->
            <div class="h-2 bg-gradient-to-r from-red-600 via-rose-600 to-amber-500 w-full"></div>

            <div class="p-8 sm:p-10 space-y-6">
                <!-- Brand Header -->
                <div class="flex flex-col items-center text-center">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-red-600 to-rose-700 p-3 shadow-xl shadow-red-500/25 border border-red-500/30 mb-3 flex items-center justify-center transform hover:scale-105 transition-transform">
                        <img src="/images/neptune-logo.svg" alt="{{ config('app.name') }}" class="w-full h-full object-contain filter brightness-0 invert">
                    </div>
                    <h1 class="font-black text-2xl tracking-tight text-base-content">{{ __('ثبت‌نام در سامانه نپتون') }}</h1>
                    
                    <!-- Steps Indicator -->
                    <div class="flex items-center gap-2 mt-3 text-[11px] font-bold">
                        <span class="px-2.5 py-1 rounded-full bg-red-600 text-white">۱. ایجاد حساب</span>
                        <span class="text-base-content/30">←</span>
                        <span class="px-2.5 py-1 rounded-full bg-base-200 text-base-content/60">۲. تأیید ایمیل</span>
                        <span class="text-base-content/30">←</span>
                        <span class="px-2.5 py-1 rounded-full bg-base-200 text-base-content/60">۳. راه‌اندازی شرکت</span>
                    </div>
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

                <form method="POST" action="{{ route('register.email') }}" class="space-y-4">
                    @csrf
                    <div class="space-y-1.5">
                        <label for="name" class="block text-xs font-bold text-base-content/80">{{ __('نام و نام خانوادگی') }}</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-base-content/40">👤</span>
                            <input type="text"
                                   name="name"
                                   id="name"
                                   value="{{ old('name') }}"
                                   placeholder="{{ __('مثال: آرش بهنام‌پور') }}"
                                   required
                                   autofocus
                                   class="input input-bordered w-full pr-10 rounded-xl text-sm focus:border-red-600 focus:outline-none bg-base-200/40" />
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <label for="email" class="block text-xs font-bold text-base-content/80">{{ __('پست الکترونیکی (جهت دریافت کد تأیید)') }}</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-base-content/40">✉️</span>
                            <input type="email"
                                   name="email"
                                   id="email"
                                   value="{{ old('email') }}"
                                   placeholder="name@company.com"
                                   required
                                   class="input input-bordered w-full pr-10 rounded-xl text-sm focus:border-red-600 focus:outline-none bg-base-200/40 dir-ltr text-left" />
                        </div>
                        <p class="text-[10px] text-base-content/50">کد ورود ۶ رقمی به این آدرس ایمیل ارسال خواهد شد.</p>
                    </div>

                    <div class="space-y-1.5" x-data="{ show: false }">
                        <label for="password" class="block text-xs font-bold text-base-content/80">{{ __('کلمه عبور (حداقل ۸ کاراکتر)') }}</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-base-content/40">🔒</span>
                            <input :type="show ? 'text' : 'password'"
                                   name="password"
                                   id="password"
                                   placeholder="{{ __('کلمه عبور امن انتخاب کنید') }}"
                                   required
                                   class="input input-bordered w-full pr-10 pl-10 rounded-xl text-sm focus:border-red-600 focus:outline-none bg-base-200/40" />
                            <button type="button" @click="show = !show" class="absolute inset-y-0 left-0 flex items-center pl-3 text-base-content/40 hover:text-base-content transition">
                                <span x-text="show ? '👁️' : '🙈'"></span>
                            </button>
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <label for="password_confirmation" class="block text-xs font-bold text-base-content/80">{{ __('تکرار کلمه عبور') }}</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-base-content/40">🔒</span>
                            <input type="password"
                                   name="password_confirmation"
                                   id="password_confirmation"
                                   placeholder="{{ __('کلمه عبور را مجدداً وارد کنید') }}"
                                   required
                                   class="input input-bordered w-full pr-10 rounded-xl text-sm focus:border-red-600 focus:outline-none bg-base-200/40" />
                        </div>
                    </div>

                    <button type="submit" class="btn btn-error text-white w-full rounded-xl font-black text-sm shadow-lg shadow-red-500/25 mt-2 hover:scale-[1.02] active:scale-[0.98] transition-all">
                        {{ __('ثبت‌نام و دریافت کد تأیید ایمیل') }}
                    </button>
                </form>

                <div class="mt-4 text-center p-3 rounded-2xl bg-base-200/40 border border-base-200">
                    <span class="text-xs text-base-content/70">{{ __('قبلاً حساب باز کرده‌اید؟') }}</span>
                    <a href="{{ route('login') }}" class="text-xs font-bold text-red-600 hover:underline mr-1">{{ __('ورود به حساب کاربری') }}</a>
                </div>

                <div class="text-[11px] text-center text-base-content/50 leading-relaxed">
                    با ثبت‌نام در نپتون، تمامی قوانین استفاده و استانداردهای حسابداری را می‌پذیرید.
                </div>
            </div>
        </div>
    </div>
</x-login-layout>
