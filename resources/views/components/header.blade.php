<header class="sticky top-0 z-30 w-full border-b border-base-300 bg-base-100/90 backdrop-blur-md">
    <div class="flex min-h-14 items-center justify-between gap-3 px-4 lg:px-6">
        <div class="flex min-w-0 items-center gap-2">
            <label for="app-drawer" class="btn btn-ghost btn-square btn-sm lg:hidden" aria-label="{{ __('Main navigation') }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" /></svg>
            </label>
            <a href="/" class="flex items-center gap-2 lg:hidden" aria-label="{{ config('app.name') }}">
                <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-slate-900 border border-slate-800 p-1 shadow-xs">
                    <img src="/images/logo.svg" alt="" class="h-full w-full object-contain">
                </div>
            </a>
        </div>

        <!-- Command Palette Quick Search Trigger -->
        <button type="button"
                onclick="window.openCommandPalette && window.openCommandPalette()"
                class="hidden md:flex items-center gap-2 px-3.5 py-1.5 rounded-xl border border-base-300 bg-base-200/50 hover:bg-base-200 text-xs text-base-content/60 hover:text-base-content transition cursor-pointer shadow-xs">
            <svg class="w-3.5 h-3.5 text-base-content/40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <span>{{ __('جستجوی سریع...') }}</span>
            <kbd class="px-1.5 py-0.5 rounded bg-base-300 text-base-content/80 text-[10px] font-mono font-bold">Ctrl + K</kbd>
        </button>

        <!-- Accounting Hotkeys Trigger Badge -->
        <button type="button"
                onclick="window.dispatchEvent(new KeyboardEvent('keydown', { key: 'F1' }))"
                class="hidden lg:flex items-center gap-1.5 px-2.5 py-1.5 rounded-xl border border-base-300 bg-base-200/40 hover:bg-base-200 text-xs text-base-content/70 hover:text-primary transition cursor-pointer shadow-xs"
                title="{{ __('راهنمای کلیدهای میانبر حسابداری') }}">
            <span>⌨️</span>
            <span class="text-[11px] font-medium">{{ __('کلیدها') }}</span>
            <kbd class="px-1.5 py-0.5 rounded bg-base-300 text-primary text-[10px] font-mono font-bold">F1</kbd>
        </button>

        <!-- Fast Theme Switcher Dropdown -->
        <div class="dropdown dropdown-end" x-data="{
            current: localStorage.getItem('ui_theme') || 'flow',
            setTheme(t) {
                this.current = t;
                localStorage.setItem('ui_theme', t);
                document.documentElement.setAttribute('data-ui-theme', t);
                if (t === 'linear' && (!localStorage.getItem('dakhl_accent_color') || localStorage.getItem('dakhl_accent_color') === 'cyan')) {
                    localStorage.setItem('dakhl_accent_color', 'indigo');
                    document.documentElement.setAttribute('data-accent', 'indigo');
                } else if (t === 'stripe' && (!localStorage.getItem('dakhl_accent_color') || localStorage.getItem('dakhl_accent_color') === 'cyan')) {
                    localStorage.setItem('dakhl_accent_color', 'violet');
                    document.documentElement.setAttribute('data-accent', 'violet');
                } else if (t === 'flow' && (localStorage.getItem('dakhl_accent_color') === 'indigo' || localStorage.getItem('dakhl_accent_color') === 'violet')) {
                    localStorage.setItem('dakhl_accent_color', 'cyan');
                    document.documentElement.setAttribute('data-accent', 'cyan');
                }
            }
        }">
            <button type="button" role="button" tabindex="0" class="btn btn-ghost btn-sm rounded-xl px-2.5 flex items-center gap-1.5 text-xs text-base-content/70 hover:text-base-content" title="{{ __('تغییر پوسته نرم‌افزار') }}">
                <span class="text-sm">🎨</span>
                <span class="hidden sm:inline font-medium" x-text="current === 'flow' ? 'Google Flow' : (current === 'linear' ? 'Linear' : 'Stripe')"></span>
                <svg class="w-3 h-3 text-base-content/40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
            </button>
            <ul tabindex="0" class="dropdown-content z-50 menu p-2 shadow-2xl bg-base-100 rounded-2xl w-52 border border-base-300 mt-2 space-y-1 text-xs">
                <li class="menu-title text-[10px] text-base-content/40 font-bold px-2 py-1">{{ __('انتخاب پوسته سیستم') }}</li>
                <li>
                    <button type="button" @click="setTheme('flow')" :class="current === 'flow' ? 'active font-bold text-cyan-500' : ''" class="flex items-center justify-between rounded-xl">
                        <span class="flex items-center gap-2"><span>✨</span> Google Flow</span>
                        <span x-show="current === 'flow'">✓</span>
                    </button>
                </li>
                <li>
                    <button type="button" @click="setTheme('linear')" :class="current === 'linear' ? 'active font-bold text-indigo-500' : ''" class="flex items-center justify-between rounded-xl">
                        <span class="flex items-center gap-2"><span>📐</span> Linear Obsidian</span>
                        <span x-show="current === 'linear'">✓</span>
                    </button>
                </li>
                <li>
                    <button type="button" @click="setTheme('stripe')" :class="current === 'stripe' ? 'active font-bold text-violet-500' : ''" class="flex items-center justify-between rounded-xl">
                        <span class="flex items-center gap-2"><span>💎</span> Stripe Glass</span>
                        <span x-show="current === 'stripe'">✓</span>
                    </button>
                </li>
                <div class="divider my-1"></div>
                <li>
                    <a href="{{ route('settings.appearance') }}" class="text-[11px] text-primary flex items-center justify-between rounded-xl font-bold">
                        <span>{{ __('تنظیمات پیشرفته پوسته...') }}</span>
                        <span>⚙️</span>
                    </a>
                </li>
            </ul>
        </div>

        <!-- Mobile Companion Quick Link -->
        <a href="{{ route('mobile.index') }}"
           target="_blank"
           class="btn btn-ghost btn-sm text-cyan-500 hover:text-cyan-400 rounded-xl px-2.5 flex items-center gap-1.5 text-xs bg-cyan-500/10 border border-cyan-500/20"
           title="{{ __('نسخه همراه موبایل (پخش مویرگی و بارکدخوان انبار)') }}">
            <span class="text-sm">📱</span>
            <span class="hidden sm:inline font-bold">{{ __('نسخه همراه') }}</span>
        </a>

        <!-- Help & Guide Quick Link -->
        <a href="{{ route('guide.index') }}"
           class="btn btn-ghost btn-square btn-sm text-base-content/70 hover:text-primary rounded-xl"
           title="{{ __('راهنمای جامع و مصور نرم‌افزار') }}"
           aria-label="{{ __('راهنما') }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" width="16" height="16" style="width: 16px; height: 16px;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        </a>

        <nav aria-label="{{ __('User menu') }}">
            <ul class="app-main-menu flex shrink-0 items-center menu menu-horizontal px-1" data-main-menu>
                @can('access-super-admin-panel')
                    <li>
                        <a href="{{ route('management.dashboard') }}" class="btn btn-ghost btn-sm">
                            {{ __('Admin panel') }}
                        </a>
                    </li>
                @endcan
                @can('tax-alerts.index')
                    <x-tax-alert-bell />
                @endcan
                @auth
                    <li>
                        {{-- Always-visible display-mode indicator: checked = Simple mode, unchecked = Advanced. --}}
                        <form method="POST" action="{{ route('account.update-ui-mode') }}" class="m-0 p-0">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="return" value="back">
                            <input type="hidden" name="ui_mode" value="{{ auth()->user()->isSimpleMode() ? 'advanced' : 'simple' }}">
                            <label class="flex cursor-pointer items-center gap-2 rounded-full border border-base-300 bg-base-100 px-3 py-1 text-xs font-medium" data-ui-mode-toggle title="{{ __('Switch between Simple and Advanced mode') }}">
                                <input type="checkbox" class="checkbox checkbox-primary checkbox-xs" @checked(auth()->user()->isSimpleMode()) onchange="this.form.submit()" aria-label="{{ __('Simple mode') }}">
                                <span>{{ auth()->user()->isSimpleMode() ? __('Simple mode') : __('Advanced mode') }}</span>
                            </label>
                        </form>
                    </li>
                @endauth
                <li>
                    <label class="swap swap-rotate btn btn-ghost btn-square btn-sm" aria-label="{{ __('Dark mode') }}">
                        <input type="checkbox" value="dark" class="theme-controller" />

                        <svg class="swap-off h-5 w-5 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                            <path
                                d="M5.64,17l-.71.71a1,1,0,0,0,0,1.41,1,1,0,0,0,1.41,0l.71-.71A1,1,0,0,0,5.64,17ZM5,12a1,1,0,0,0-1-1H3a1,1,0,0,0,0,2H4A1,1,0,0,0,5,12Zm7-7a1,1,0,0,0,1-1V3a1,1,0,0,0-2,0V4A1,1,0,0,0,12,5ZM5.64,7.05a1,1,0,0,0,.7.29,1,1,0,0,0,.71-.29,1,1,0,0,0,0-1.41l-.71-.71A1,1,0,0,0,4.93,6.34Zm12,.29a1,1,0,0,0,.7-.29l.71-.71a1,1,0,1,0-1.41-1.41L17,5.64a1,1,0,0,0,0,1.41A1,1,0,0,0,17.66,7.34ZM21,11H20a1,1,0,0,0,0,2h1a1,1,0,0,0,0-2Zm-9,8a1,1,0,0,0-1,1v1a1,1,0,0,0,2,0V20A1,1,0,0,0,12,19ZM18.36,17A1,1,0,0,0,17,18.36l.71.71a1,1,0,0,0,1.41,0,1,1,0,0,0,0-1.41ZM12,6.5A5.5,5.5,0,1,0,17.5,12,5.51,5.51,0,0,0,12,6.5Zm0,9A3.5,3.5,0,1,1,15.5,12,3.5,3.5,0,0,1,12,15.5Z" />
                        </svg>

                        <svg class="swap-on h-5 w-5 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                            <path
                                d="M21.64,13a1,1,0,0,0-1.05-.14,8.05,8.05,0,0,1-3.37.73A8.15,8.15,0,0,1,9.08,5.49a8.59,8.59,0,0,1,.25-2A1,1,0,0,0,8,2.36,10.14,10.14,0,1,0,22,14.05,1,1,0,0,0,21.64,13Zm-9.5,6.69A8.14,8.14,0,0,1,7.08,5.22v.27A10.15,10.15,0,0,0,17.22,15.63a9.79,9.79,0,0,0,2.1-.22A8.11,8.11,0,0,1,12.14,19.73Z" />
                        </svg>
                    </label>
                </li>
                <li>
                    <details class="app-main-menu-dropdown" data-main-menu-dropdown>
                        <summary class="text-sm">
                            {{ app()->isLocale('fa') ? __('Farsi') : __('English') }}
                        </summary>
                        <form id="locale-fa-form" method="POST" action="{{ route('locale') }}" class="hidden">
                            @csrf
                            <input type="hidden" name="locale" value="fa">
                        </form>
                        <form id="locale-en-form" method="POST" action="{{ route('locale') }}" class="hidden">
                            @csrf
                            <input type="hidden" name="locale" value="en">
                        </form>
                        <ul class="app-main-menu-panel z-50 w-52">
                            <li>
                                <button type="submit" form="locale-fa-form" lang="fa">{{ __('Farsi') }}</button>
                            </li>
                            <li>
                                <button type="submit" form="locale-en-form" lang="en">{{ __('English') }}</button>
                            </li>
                        </ul>
                    </details>
                </li>
                <li>
                    <details class="app-main-menu-dropdown" data-main-menu-dropdown>
                        <summary class="text-sm">
                            {{ cookie('active-company-id') ? config('active-company-name') . ' - ' . config('active-company-fiscal-year') : __('Please Select a Company') }}
                        </summary>
                        <ul class="app-main-menu-panel z-50 w-52">
                            @foreach (auth()->user()->companies as $company)
                                <li>
                                    <a href="{{ route('change-company', ['company' => $company]) }}">
                                        {{ $company->name . ' - ' . $company->fiscal_year }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </details>
                </li>
                <li>
                    <details class="app-main-menu-dropdown" data-main-menu-dropdown>
                        <summary class="font-medium text-sm">{{ Auth::user()->name }}</summary>
                        <ul class="app-main-menu-panel z-50 w-52">
                            <li><a href="{{ route('account.edit') }}">{{ __('Account Settings') }}</a></li>
                            @can('api-tokens.index')
                                <li><a href="{{ route('api-tokens.index') }}">{{ __('API Tokens') }}</a></li>
                            @endcan
                            @if (Auth::user()->employee && Auth::user()->can('employee-portal.dashboard'))
                                <li><a href="{{ route('employee-portal.employee.show') }}">{{ __('My Information') }}</a></li>
                            @endif
                            <li><a href="/logout">{{ __('Logout') }}</a></li>
                        </ul>
                    </details>
                </li>
            </ul>
        </nav>
    </div>

    <x-impersonation-banner within-sticky-header />
</header>
