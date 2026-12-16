<x-login-layout>
    <div class="w-full max-w-md">
        <div class="card rounded-3xl border border-base-300 bg-base-100 shadow-2xl shadow-red-950/10 overflow-hidden transition-all">
            <!-- Top Red/Rose Accent Bar -->
            <div class="h-2 bg-gradient-to-r from-red-600 via-rose-600 to-amber-500 w-full"></div>

            <div class="p-8 sm:p-10 space-y-6">
                <!-- Brand Header -->
                <div class="flex flex-col items-center text-center">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-red-600 to-rose-700 p-3 shadow-xl shadow-red-500/25 border border-red-500/30 mb-3 flex items-center justify-center text-2xl text-white">
                        ✉️
                    </div>
                    <h1 class="font-black text-2xl tracking-tight text-base-content">{{ __('تأیید ایمیل حساب کاربری') }}</h1>
                    
                    <!-- Steps Indicator -->
                    <div class="flex items-center gap-2 mt-3 text-[11px] font-bold">
                        <span class="px-2.5 py-1 rounded-full bg-emerald-600 text-white">✓ حساب ایجاد شد</span>
                        <span class="text-base-content/30">←</span>
                        <span class="px-2.5 py-1 rounded-full bg-red-600 text-white">۲. تأیید ایمیل</span>
                        <span class="text-base-content/30">←</span>
                        <span class="px-2.5 py-1 rounded-full bg-base-200 text-base-content/60">۳. راه‌اندازی شرکت</span>
                    </div>

                    <p class="text-xs text-base-content/70 mt-4 leading-relaxed">
                        {{ __('کد تأیید ۶ رقمی به آدرس ایمیل زیر ارسال گردید:') }}
                    </p>
                    <span class="inline-block mt-1 font-mono font-bold text-sm text-red-600 px-3 py-1 bg-red-50 border border-red-200 rounded-lg dir-ltr">
                        {{ auth()->user()?->email }}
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

                <form method="POST" action="{{ route('verification.otp') }}" class="space-y-4">
                    @csrf
                    @php($oldOtp = is_string(old('otp')) ? old('otp') : '')
                    <div x-data="{ otp: @js(toEnglish($oldOtp)) }" class="space-y-2">
                        <label for="otp" class="block text-xs font-bold text-center text-base-content/80">{{ __('کد ۶ رقمی دریافتی را وارد کنید') }}</label>
                        <input type="text"
                               name="otp"
                               id="otp"
                               x-model="otp"
                               value="{{ $oldOtp }}"
                               placeholder="------"
                               inputmode="numeric"
                               autocomplete="one-time-code"
                               maxlength="6"
                               autofocus
                               x-on:input="otp = ($event.target.value).replace(/\D/g, '').slice(0, 6)"
                               class="input input-bordered w-full rounded-2xl text-center font-mono text-3xl font-black tracking-[0.5em] focus:border-red-600 focus:outline-none bg-base-200/40 dir-ltr text-red-600" />
                        <p class="text-xs text-center text-base-content/50">
                            {{ __('این کد به مدت :minutes دقیقه معتبر است.', ['minutes' => config('app.verification_expire', 30)]) }}
                        </p>
                    </div>

                    <button type="submit" class="btn btn-error text-white w-full rounded-xl font-black text-sm shadow-lg shadow-red-500/25 mt-2 hover:scale-[1.02] active:scale-[0.98] transition-all">
                        {{ __('تأیید کد و ورود به سامانه') }}
                    </button>
                </form>

                <div class="p-3 bg-base-200/40 rounded-2xl text-center text-xs text-base-content/70 leading-relaxed border border-base-200">
                    💡 {{ __('همچنین می‌توانید مستقیماً بر روی دکمه یا لینک ارسال‌شده در متن ایمیل کلیک فرمایید.') }}
                </div>

                <div class="flex items-center justify-between text-xs pt-2 border-t border-base-200">
                    <form method="POST" action="{{ route('verification.send') }}">
                        @csrf
                        <button type="submit" class="btn btn-ghost btn-sm text-red-600 hover:bg-red-50 font-bold">
                            🔄 {{ __('ارسال مجدد ایمیل') }}
                        </button>
                    </form>
                    <a href="{{ route('login') }}" class="btn btn-ghost btn-sm text-base-content/70 hover:bg-base-200">
                        {{ __('خروج و تغییر حساب') }}
                    </a>
                </div>

                <div class="text-[11px] text-center text-base-content/40">
                    ایمیل را در پوشه Spam یا Junk نیز بررسی نمایید.
                </div>
            </div>
        </div>
    </div>
</x-login-layout>
