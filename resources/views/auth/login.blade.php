<x-login-layout>
    <div class="w-full max-w-md">
        <div class="card rounded-3xl border border-base-300 bg-base-100 shadow-2xl shadow-red-950/10 overflow-hidden transition-all">
            <!-- Top Red/Rose Accent Bar -->
            <div class="h-2 bg-gradient-to-r from-red-600 via-rose-600 to-amber-500 w-full"></div>

            <div class="p-8 sm:p-10 space-y-6">
                <!-- Brand Header -->
                <div class="flex flex-col items-center text-center">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-red-600 to-rose-700 p-3 shadow-xl shadow-red-500/25 border border-red-500/30 mb-4 flex items-center justify-center transform hover:scale-105 transition-transform">
                        <img src="/images/neptune-logo.svg" alt="{{ config('app.name') }}" class="w-full h-full object-contain filter brightness-0 invert">
                    </div>
                    <h1 class="font-black text-2xl tracking-tight text-base-content">{{ __('ورود به سامانه حسابداری نپتون') }}</h1>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-red-50 text-red-700 border border-red-200 text-xs font-bold mt-2">
                        <span class="w-2 h-2 rounded-full bg-red-600 animate-pulse"></span>
                        <span>{{ __('سیستم‌عامل جامع مالی، انبار و سامانه مودیان') }}</span>
                    </span>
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

                <form method="POST" action="{{ route('login') }}" autocomplete="on" class="space-y-4">
                    @csrf
                    <div class="space-y-1.5">
                        <label class="block text-xs font-bold text-base-content/80" for="username">{{ __('نام کاربری یا ایمیل') }}</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-base-content/40">
                                👤
                            </span>
                            <input type="text"
                                   name="username"
                                   id="username"
                                   value="{{ old('username') }}"
                                   placeholder="{{ __('نام کاربری خود را وارد کنید') }}"
                                   autocomplete="username"
                                   required
                                   autofocus
                                   class="input input-bordered w-full pr-10 rounded-xl text-sm focus:border-red-600 focus:outline-none bg-base-200/40" />
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <div class="flex items-center justify-between">
                            <label class="block text-xs font-bold text-base-content/80" for="password">{{ __('کلمه عبور') }}</label>
                            <a href="{{ route('password.request') }}" class="text-[11px] text-red-600 font-semibold hover:underline">
                                {{ __('فراموشی رمز عبور؟') }}
                            </a>
                        </div>
                        <div class="relative" x-data="{ show: false }">
                            <span class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-base-content/40">
                                🔒
                            </span>
                            <input type="password"
                                   :type="show ? 'text' : 'password'"
                                   name="password"
                                   id="password"
                                   placeholder="{{ __('کلمه عبور ورود') }}"
                                   autocomplete="current-password"
                                   required
                                   class="input input-bordered w-full pr-10 pl-10 rounded-xl text-sm focus:border-red-600 focus:outline-none bg-base-200/40" />
                            <button type="button" @click="show = !show" class="absolute inset-y-0 left-0 flex items-center pl-3 text-base-content/40 hover:text-base-content transition">
                                <span x-text="show ? '👁️' : '🙈'"></span>
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-1 text-xs">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="remember" class="checkbox checkbox-error checkbox-xs rounded" />
                            <span class="text-base-content/70">{{ __('مرا به خاطر بسپار') }}</span>
                        </label>
                    </div>

                    <button type="submit" class="btn btn-error text-white w-full rounded-xl font-black text-sm shadow-lg shadow-red-500/25 mt-2 hover:scale-[1.02] active:scale-[0.98] transition-all">
                        {{ __('ورود به پیشخوان مالی') }}
                    </button>
                </form>

                @if(config('app.registration'))
                    <div class="mt-4 text-center p-3 rounded-2xl bg-base-200/40 border border-base-200">
                        <span class="text-xs text-base-content/70">{{ __('هنوز ثبت‌نام نکرده‌اید؟') }}</span>
                        <a href="{{ route('register') }}" class="text-xs font-bold text-red-600 hover:underline mr-1">{{ __('ثبت‌نام کاربر جدید') }}</a>
                    </div>
                @endif

                <!-- Navigation Quick Links -->
                <div class="flex items-center justify-between text-xs text-base-content/70 pt-2 border-t border-base-200">
                    <a href="{{ route('landing') }}" class="hover:text-red-600 transition flex items-center gap-1 font-semibold">
                        <span>🌐</span> <span>{{ __('معرفی ۱۶ صنف تخصصی') }}</span>
                    </a>
                    <a href="{{ route('pricing') }}" class="hover:text-red-600 transition flex items-center gap-1 font-semibold text-red-600">
                        <span>⚡</span> <span>{{ __('تعرفه‌ها و خرید لایسنس') }}</span>
                    </a>
                </div>

                <!-- Trust Badges -->
                <div class="grid grid-cols-3 gap-2 pt-2 text-center text-[10px] text-base-content/50">
                    <div class="p-2 rounded-xl bg-base-200/30">
                        <div>🛡️</div>
                        <div class="font-medium mt-1">رمزنگاری SSL</div>
                    </div>
                    <div class="p-2 rounded-xl bg-base-200/30">
                        <div>⚡</div>
                        <div class="font-medium mt-1">۱۰۰٪ آفلاین اول</div>
                    </div>
                    <div class="p-2 rounded-xl bg-base-200/30">
                        <div>🏛️</div>
                        <div class="font-medium mt-1">سامانه مودیان</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-login-layout>
