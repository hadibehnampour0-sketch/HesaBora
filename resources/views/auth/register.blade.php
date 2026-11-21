<x-login-layout>
    <div class="min-h-screen flex items-center justify-center p-4 bg-gradient-to-tr from-base-200 via-base-100 to-base-200/50">
        <div class="w-full max-w-md">
            <div class="card p-8 rounded-3xl border border-base-300 bg-base-100 shadow-2xl shadow-slate-900/10 transition-all">
                <div class="flex flex-col items-center mb-6 text-center">
                    <div class="w-20 h-20 rounded-2xl bg-[#090D16] p-2.5 shadow-xl shadow-cyan-500/20 border border-slate-800 mb-3 flex items-center justify-center">
                        <img src="/images/neptune-logo.svg" alt="{{ config('app.name') }}" class="w-full h-full object-contain drop-shadow-md">
                    </div>
                    <h1 class="font-black text-2xl tracking-tight text-base-content">{{ __('ثبت‌نام در سامانه نپتون') }}</h1>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-primary/10 text-primary text-xs font-semibold mt-2">
                        <span>✨</span> {{ __('ایجاد حساب کاربری جدید و راه‌اندازی شرکت') }}
                    </span>
                </div>

                <x-show-message-bags />

                @if ($errors->any())
                    <div class="alert alert-error text-xs rounded-2xl mb-4 font-medium flex items-center gap-2 shadow-sm">
                        <svg class="w-5 h-5 shrink-0 text-error-content" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        <div class="space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        </div>
                    </div>
                @endif

                <form method="POST" action="{{ route('register.email') }}" class="space-y-4">
                    @csrf
                    <div class="space-y-1">
                        <label for="name" class="block text-xs font-bold text-base-content/70">{{ __('نام و نام خانوادگی') }}</label>
                        <input type="text"
                               name="name"
                               id="name"
                               value="{{ old('name') }}"
                               placeholder="{{ __('نام خود را وارد کنید') }}"
                               required
                               autofocus
                               class="input input-bordered w-full rounded-xl text-sm focus:outline-primary bg-base-200/40" />
                    </div>

                    <div class="space-y-1">
                        <label for="email" class="block text-xs font-bold text-base-content/70">{{ __('پست الکترونیکی (ایمیل)') }}</label>
                        <input type="email"
                               name="email"
                               id="email"
                               value="{{ old('email') }}"
                               placeholder="{{ __('ایمیل فعال خود را وارد کنید') }}"
                               required
                               class="input input-bordered w-full rounded-xl text-sm focus:outline-primary bg-base-200/40 dir-ltr text-left" />
                    </div>

                    <div class="space-y-1">
                        <label for="password" class="block text-xs font-bold text-base-content/70">{{ __('کلمه عبور (حداقل ۸ کاراکتر)') }}</label>
                        <input type="password"
                               name="password"
                               id="password"
                               placeholder="{{ __('کلمه عبور امن انتخاب کنید') }}"
                               required
                               class="input input-bordered w-full rounded-xl text-sm focus:outline-primary bg-base-200/40" />
                    </div>

                    <div class="space-y-1">
                        <label for="password_confirmation" class="block text-xs font-bold text-base-content/70">{{ __('تکرار کلمه عبور') }}</label>
                        <input type="password"
                               name="password_confirmation"
                               id="password_confirmation"
                               placeholder="{{ __('کلمه عبور را مجدداً وارد کنید') }}"
                               required
                               class="input input-bordered w-full rounded-xl text-sm focus:outline-primary bg-base-200/40" />
                    </div>

                    <button type="submit" class="btn btn-primary w-full rounded-xl font-bold shadow-lg shadow-primary/25 mt-4 transition-all">
                        {{ __('ثبت‌نام و ارسال کد تأیید ایمیل') }}
                    </button>
                </form>

                <div class="mt-4 text-center">
                    <span class="text-xs text-base-content/70">{{ __('قبلاً ثبت‌نام کرده‌اید؟') }}</span>
                    <a href="{{ route('login') }}" class="text-xs font-bold text-primary hover:underline mr-1">{{ __('ورود به حساب کاربری') }}</a>
                </div>

                <div class="mt-6 pt-4 border-t border-base-200 text-center text-xs text-base-content/50">
                    {{ __('نسخه :version', ['version' => config('app.version', '1.0')]) }} • {{ __('دوبل و چندشرکتی') }}
                </div>
            </div>
        </div>
    </div>
</x-login-layout>
