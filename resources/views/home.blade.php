<x-app-layout :title="__('Home')">
    @php
        $availableQuickLinks = collect([
            ['permission' => 'invoices.index', 'area' => 'sell-invoices-link', 'label' => __('Sell Invoices'), 'href' => route('invoices.index', ['invoice_type' => 'sell']), 'style' => 'border-base-300 bg-base-100 text-base-content hover:border-primary/40 hover:bg-primary/5'],
            ['permission' => 'invoices.index', 'area' => 'buy-invoices-link', 'label' => __('Buy Invoices'), 'href' => route('invoices.index', ['invoice_type' => 'buy']), 'style' => 'border-base-300 bg-base-100 text-base-content hover:border-primary/40 hover:bg-primary/5'],
            ['permission' => 'invoices.create', 'area' => 'create-sell-invoice-link', 'label' => __('Create Sell Invoice'), 'href' => route('invoices.create', ['invoice_type' => 'sell']), 'style' => 'border-base-300 bg-base-100 text-base-content hover:border-primary/40 hover:bg-primary/5'],
            ['permission' => 'customers.create', 'area' => 'create-customer-link', 'label' => __('Create Customer'), 'href' => route('customers.create'), 'style' => 'border-base-300 bg-base-100 text-base-content hover:border-primary/40 hover:bg-primary/5'],
            ['permission' => 'crm.dashboard', 'area' => 'crm-dashboard', 'label' => __('CRM Dashboard'), 'href' => route('crm.dashboard'), 'style' => 'border-base-300 bg-base-100 text-base-content hover:border-primary/40 hover:bg-primary/5'],
            ['permission' => 'ancillary-costs.index', 'area' => 'ancillary-costs', 'label' => __('Ancillary Costs'), 'href' => route('ancillary-costs.index'), 'style' => 'border-base-300 bg-base-100 text-base-content hover:border-primary/40 hover:bg-primary/5'],
            ['permission' => 'services.create', 'area' => 'create-service-link', 'label' => __('Add Service'), 'href' => route('services.create'), 'style' => 'border-base-300 bg-base-100 text-base-content hover:border-primary/40 hover:bg-primary/5'],
            ['permission' => 'products.create', 'area' => 'create-product-link', 'label' => __('Create Product'), 'href' => route('products.create'), 'style' => 'border-base-300 bg-base-100 text-base-content hover:border-primary/40 hover:bg-primary/5'],
            ['permission' => 'warehouse.dashboard', 'area' => 'warehouse-dashboard', 'label' => __('Warehouse Dashboard'), 'href' => route('warehouse.dashboard'), 'style' => 'border-base-300 bg-base-100 text-base-content hover:border-primary/40 hover:bg-primary/5'],
            ['permission' => 'products.report', 'area' => 'inventory-report', 'label' => __('Warehouse Report'), 'href' => route('products.report'), 'style' => 'border-base-300 bg-base-100 text-base-content hover:border-primary/40 hover:bg-primary/5'],
            ['permission' => 'products.import', 'area' => 'import-products-link', 'label' => __('Import Products'), 'href' => route('products.import'), 'style' => 'border-base-300 bg-base-100 text-base-content hover:border-primary/40 hover:bg-primary/5'],
            ['permission' => 'products.export', 'area' => 'export-products-link', 'label' => __('Receive Products Report'), 'href' => route('products.export'), 'style' => 'border-base-300 bg-base-100 text-base-content hover:border-primary/40 hover:bg-primary/5'],
            ['permission' => 'employee-portal.dashboard', 'area' => 'employee-overview', 'label' => __('My Portal'), 'href' => route('employee-portal.dashboard'), 'style' => 'border-base-300 bg-base-100 text-base-content hover:border-primary/40 hover:bg-primary/5'],
            ['permission' => 'employee-portal.employee.show', 'area' => 'employee-profile', 'label' => __('Employment Profile'), 'href' => route('employee-portal.employee.show'), 'style' => 'border-base-300 bg-base-100 text-base-content hover:border-primary/40 hover:bg-primary/5'],
            ['permission' => 'employee-portal.attendance-logs', 'area' => 'employee-attendance', 'label' => __('Attendance'), 'href' => route('employee-portal.attendance-logs'), 'style' => 'border-base-300 bg-base-100 text-base-content hover:border-primary/40 hover:bg-primary/5'],
            ['permission' => 'employee-portal.monthly-attendances', 'area' => 'employee-monthly-attendance', 'label' => __('Monthly Attendance'), 'href' => route('employee-portal.monthly-attendances'), 'style' => 'border-base-300 bg-base-100 text-base-content hover:border-primary/40 hover:bg-primary/5'],
            ['permission' => 'employee-portal.payrolls', 'area' => 'employee-payroll', 'label' => __('Payroll'), 'href' => route('employee-portal.payrolls'), 'style' => 'border-base-300 bg-base-100 text-base-content hover:border-primary/40 hover:bg-primary/5'],
            ['permission' => 'employee-portal.personnel-requests.index', 'area' => 'employee-requests', 'label' => __('Personnel Requests'), 'href' => route('employee-portal.personnel-requests.index'), 'style' => 'border-base-300 bg-base-100 text-base-content hover:border-primary/40 hover:bg-primary/5'],
        ])->filter(fn (array $link) => auth()->user()->can($link['permission']))->values();
    
        $quickLinks = $availableQuickLinks->take(12);
        $standaloneLinks = collect([
            'create-product-link',
            'warehouse-dashboard',
            'create-service-link',
            'ancillary-costs',
            'create-customer-link',
            'crm-dashboard',
        ])->map(fn (string $area) => $availableQuickLinks->firstWhere('area', $area))->filter();
    
        $businessGridClass = $canSales ? 'md:grid-cols-2 xl:grid-cols-4' : 'lg:max-w-2xl';
        $businessCardClass = $canSales ? 'xl:col-span-2' : '';
    @endphp

    <x-show-message-bags />

    <div class="home-dashboard pb-6 space-y-4">
        @include('home._header', compact('homeVariant'))

        @php
            $quotaSummary = app(\App\Services\LicenseService::class)->getUsageQuotaSummary();
        @endphp
        @if (($quotaSummary['invoices']['limit'] ?? -1) !== -1 || ($quotaSummary['products']['limit'] ?? -1) !== -1)
            <div class="rounded-2xl border border-warning/40 bg-warning/10 px-4 py-3 flex flex-wrap items-center justify-between gap-3 text-xs">
                <div class="flex flex-wrap items-center gap-4">
                    <span class="font-black text-warning-content">⚡ پلن رایگان فعال:</span>
                    @if (($quotaSummary['invoices']['limit'] ?? -1) !== -1)
                        <span>فاکتور این ماه: <strong>{{ $quotaSummary['invoices']['used'] }}</strong> از <strong>{{ $quotaSummary['invoices']['limit'] }}</strong></span>
                    @endif
                    @if (($quotaSummary['products']['limit'] ?? -1) !== -1)
                        <span>کالاهای انبار: <strong>{{ $quotaSummary['products']['used'] }}</strong> از <strong>{{ $quotaSummary['products']['limit'] }}</strong></span>
                    @endif
                </div>
                <a href="{{ route('license.index') }}" class="btn btn-xs btn-warning font-bold rounded-xl">ارتقا به نسخه نامحدود ←</a>
            </div>
        @endif

        @include('home._market-ticker')

        @if ($hasBusinessPerms)
            @include('home._today')
        @else
            @include('home._financial-values')
        @endif

        <div class="pt-4 space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 px-1">
                <div class="flex items-center gap-2.5">
                    <span class="text-xl">📂</span>
                    <div>
                        <h3 class="font-black text-sm text-base-content">{{ __('کارپوشه‌های اصلی و دفاتر کلیدی دَخل') }}</h3>
                        <p class="text-xs text-base-content/60">{{ __('دسترسی جامع به ماژول‌های حسابداری، فاکتورها، انبارداری و CRM') }}</p>
                    </div>
                </div>
                <span class="badge badge-sm badge-ghost font-mono text-[10px]">ERP Workspaces</span>
            </div>
            @include('home._access-sections')
        </div>
    </div>

    @push('scripts')
        <script>
            window.privateHomeMetric = function (url) {
                return {
                    revealed: false,
                    loaded: false,
                    loading: false,
                    error: false,
                    formattedValue: '',
                    unit: '',

                    async toggle() {
                        if (this.revealed) {
                            this.revealed = false;
                            return;
                        }

                        this.revealed = true;
                        if (!this.loaded && !this.loading) {
                            await this.load();
                        }
                    },

                    async load() {
                        this.loading = true;
                        this.error = false;

                        try {
                            const response = await fetch(url, {
                                cache: 'no-store',
                                headers: {
                                    'Accept': 'application/json',
                                    'X-Requested-With': 'XMLHttpRequest',
                                },
                            });

                            if (!response.ok) {
                                throw new Error(`Metric request failed with status ${response.status}`);
                            }

                            const data = await response.json();
                            this.formattedValue = data.formattedValue;
                            this.unit = data.unit;
                            this.loaded = true;
                        } catch (error) {
                            this.error = true;
                        } finally {
                            this.loading = false;
                        }
                    },

                    async retry() {
                        await this.load();
                    },

                    reset() {
                        this.revealed = false;
                        this.loaded = false;
                        this.loading = false;
                        this.error = false;
                        this.formattedValue = '';
                        this.unit = '';
                    },
                };
            };

            window.addEventListener('pageshow', (event) => {
                if (event.persisted) {
                    window.dispatchEvent(new CustomEvent('home-private-reset'));
                }
            });
        </script>
    @endpush
</x-app-layout>
