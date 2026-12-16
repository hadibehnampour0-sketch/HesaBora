<x-login-layout>
    <div class="w-full max-w-md">
        <div class="card rounded-3xl border border-base-300 bg-base-100 shadow-2xl shadow-red-950/10 overflow-hidden transition-all">
            <!-- Top Red/Rose Accent Bar -->
            <div class="h-2 bg-gradient-to-r from-red-600 via-rose-600 to-amber-500 w-full"></div>

            <div class="p-8 sm:p-10 space-y-6">
                <!-- Brand Header -->
                <div class="flex flex-col items-center text-center">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-red-600 to-rose-700 p-3 shadow-xl shadow-red-500/25 border border-red-500/30 mb-3 flex items-center justify-center text-2xl text-white">
                        🔑
                    </div>
                    <h1 class="font-black text-2xl tracking-tight text-base-content">{{ __('بازیابی کلمه عبور') }}</h1>
                    <p class="text-xs text-base-content/70 mt-2 leading-relaxed">
                        {{ __('ایمیل حساب کاربری خود را وارد کنید تا لینک و دستورالعمل بازنشانی رمز عبور برای شما ارسال شود.') }}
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

                <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
                    @csrf
                    <div class="space-y-1.5">
                        <label for="email" class="block text-xs font-bold text-base-content/80">{{ __('پست الکترونیکی (ایمیل)') }}</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-base-content/40">✉️</span>
                            <input type="email"
                                   name="email"
                                   id="email"
                                   value="{{ old('email') }}"
                                   placeholder="name@company.com"
                                   required
                                   autofocus
                                   class="input input-bordered w-full pr-10 rounded-xl text-sm focus:border-red-600 focus:outline-none bg-base-200/40 dir-ltr text-left" />
                        </div>
                    </div>

                    <button type="submit" class="btn btn-error text-white w-full rounded-xl font-black text-sm shadow-lg shadow-red-500/25 mt-2 hover:scale-[1.02] active:scale-[0.98] transition-all">
                        {{ __('ارسال لینک بازیابی کلمه عبور') }}
                    </button>
                </form>

                <div class="pt-4 border-t border-base-200 flex items-center justify-between text-xs">
                    <a href="{{ route('login') }}" class="text-base-content/70 hover:text-red-600 font-semibold transition flex items-center gap-1">
                        <span>←</span> <span>{{ __('بازگشت به صفحه ورود') }}</span>
                    </a>
                    @if(config('app.registration'))
                        <a href="{{ route('register') }}" class="text-red-600 font-bold hover:underline">
                            {{ __('ثبت‌نام کاربر جدید') }}
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-login-layout>
