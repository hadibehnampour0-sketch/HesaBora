<x-login-layout>
    <div class="min-h-screen flex items-center justify-center p-4 bg-gradient-to-tr from-base-200 via-base-100 to-base-200/50">
        <div class="w-full max-w-md">
            <div class="card p-8 rounded-3xl border border-base-300 bg-base-100 shadow-2xl shadow-slate-900/10 transition-all">
                <div class="flex flex-col items-center mb-6 text-center">
                    <div class="w-20 h-20 rounded-2xl bg-primary/10 p-2.5 text-primary mb-3 flex items-center justify-center text-3xl shadow-inner">
                        ✉️
                    </div>
                    <h1 class="font-black text-2xl tracking-tight text-base-content">{{ __('تأیید ایمیل حساب کاربری') }}</h1>
                    <p class="text-xs text-base-content/70 mt-2 leading-relaxed">
                        {{ __('کد تأیید ۶ رقمی و لینک ورود به آدرس ایمیل زیر ارسال گردید:') }}
                    </p>
                    <span class="inline-block mt-1 font-mono font-bold text-sm text-primary px-3 py-1 bg-primary/5 rounded-lg dir-ltr">
                        {{ auth()->user()?->email }}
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

                <form method="POST" action="{{ route('verification.otp') }}" class="space-y-4">
                    @csrf
                    @php($oldOtp = is_string(old('otp')) ? old('otp') : '')
                    <div x-data="{ otp: @js(toEnglish($oldOtp)) }" class="space-y-2">
                        <label for="otp" class="block text-xs font-bold text-center text-base-content/70">{{ __('کد ۶ رقمی دریافتی را وارد کنید') }}</label>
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
                               class="input input-bordered w-full rounded-2xl text-center font-mono text-2xl font-bold tracking-[0.5em] focus:outline-primary bg-base-200/40 dir-ltr" />
                        <p class="text-xs text-center text-base-content/50">
                            {{ __('این کد به مدت :minutes دقیقه معتبر است.', ['minutes' => config('app.verification_expire', 15)]) }}
                        </p>
                    </div>

                    <button type="submit" class="btn btn-primary w-full rounded-xl font-bold shadow-lg shadow-primary/25 mt-2 transition-all">
                        {{ __('تأیید کد و فعال‌سازی حساب') }}
                    </button>
                </form>

                <div class="mt-4 p-3 bg-base-200/50 rounded-2xl text-center text-xs text-base-content/70 leading-relaxed">
                    {{ __('همچنین می‌توانید مستقیماً بر روی لینک ارسال‌شده در متن ایمیل کلیک فرمایید.') }}
                </div>

                <div class="mt-4 flex items-center justify-between text-xs pt-2">
                    <form method="POST" action="{{ route('verification.send') }}">
                        @csrf
                        <button type="submit" class="btn btn-ghost btn-sm text-primary hover:bg-primary/10">
                            🔄 {{ __('ارسال مجدد ایمیل') }}
                        </button>
                    </form>
                    <a href="{{ route('login') }}" class="btn btn-ghost btn-sm text-base-content/70 hover:bg-base-200">
                        {{ __('بازگشت به صفحه ورود') }}
                    </a>
                </div>

                <div class="mt-6 pt-4 border-t border-base-200 text-center text-xs text-base-content/50">
                    {{ __('نسخه :version', ['version' => config('app.version', '1.0')]) }} • {{ __('دوبل و چندشرکتی') }}
                </div>
            </div>
        </div>
    </div>
</x-login-layout>
