<?php

namespace Tests\Feature;

use App\Enums\DailySettlementStatus;
use App\Enums\InvoiceStatus;
use App\Enums\InvoiceType;
use App\Enums\PromotionType;
use App\Models\Company;
use App\Models\Customer;
use App\Models\DailySettlement;
use App\Models\Invoice;
use App\Models\Product;
use App\Models\Promotion;
use App\Models\SalesRoute;
use App\Models\User;
use App\Models\VisitPlan;
use App\Models\Warehouse;
use App\Services\LicenseService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class AndroidBackendApiV1Test extends TestCase
{
    use RefreshDatabase;

    protected Company $company;

    protected Company $otherCompany;

    protected User $user;

    protected Customer $customer;

    protected Product $product;

    protected Warehouse $warehouse;

    protected string $token;

    protected function setUp(): void
    {
        parent::setUp();

        $this->company = Company::factory()->create(['name' => 'شرکت تست اندروید', 'currency' => 'تومان']);
        $this->otherCompany = Company::factory()->create(['name' => 'شرکت بیگانه']);
        config(['active-company-id' => $this->company->id]);

        $this->user = User::factory()->create(['email' => 'mobile@neptuneerp.ir', 'password' => bcrypt('Secret123!')]);
        $this->company->users()->syncWithoutDetaching($this->user);

        $perms = [
            'api.access', 'home', 'companies.index', 'products.index', 'products.edit',
            'customers.index', 'customers.store', 'invoices.index', 'invoices.approve',
            'cheques.index', 'copilot.chat', 'access-super-admin-panel',
        ];
        foreach ($perms as $perm) {
            $this->user->givePermissionTo(Permission::firstOrCreate(['name' => $perm]));
        }
        $this->token = $this->user->createToken('mobile-device', $perms)->plainTextToken;

        $this->customer = Customer::create(['company_id' => $this->company->id, 'name' => 'مشتری تستی موبایل', 'mobile' => '09120001122']);
        $this->product = Product::create(['company_id' => $this->company->id, 'name' => 'کالای بارکدی تست', 'code' => 'P-100', 'barcode' => '6261234567890', 'selling_price' => 50000, 'quantity' => 10]);
        $this->warehouse = Warehouse::create(['company_id' => $this->company->id, 'name' => 'انبار مرکزی', 'code' => 'WH-1']);

        app(LicenseService::class)->provisionFreeTierForCompany($this->company);
    }

    public function test_login_me_and_logout_flow(): void
    {
        $login = $this->postJson('/api/v1/auth/login', [
            'email' => 'mobile@neptuneerp.ir',
            'password' => 'Secret123!',
            'device_name' => 'pixel-test',
        ]);

        $login->assertOk()
            ->assertJsonStructure(['data' => ['token', 'token_type', 'user' => ['id', 'name', 'email']]]);

        $token = $login->json('data.token');

        $me = $this->withHeader('Authorization', 'Bearer '.$token)->getJson('/api/v1/auth/me');
        $me->assertOk()
            ->assertJsonPath('data.user.email', 'mobile@neptuneerp.ir')
            ->assertJsonPath('data.companies.0.id', $this->company->id)
            ->assertJsonPath('data.companies.0.tax_moadian_enabled', false);

        $logout = $this->withHeader('Authorization', 'Bearer '.$token)->postJson('/api/v1/auth/logout');
        $logout->assertOk()->assertJsonPath('data.logged_out', true);
    }

    public function test_batch_stocktake_updates_multiple_products_atomically(): void
    {
        $p2 = Product::create(['company_id' => $this->company->id, 'name' => 'کالای دوم', 'code' => 'P-200', 'selling_price' => 20000, 'quantity' => 5]);

        $response = $this->withToken($this->token)->postJson("/api/v1/companies/{$this->company->id}/mobile/stocktake/batch", [
            'items' => [
                ['product_id' => $this->product->id, 'warehouse_id' => $this->warehouse->id, 'counted_quantity' => 14],
                ['product_id' => $p2->id, 'warehouse_id' => $this->warehouse->id, 'counted_quantity' => 8],
            ],
        ]);

        $response->assertOk()
            ->assertJsonPath('data.count', 2);

        $this->assertEquals(14, (float) $this->product->fresh()->quantity);
        $this->assertEquals(8, (float) $p2->fresh()->quantity);
    }

    public function test_field_ops_routes_visits_checkins_settlements_and_delivery_proofs(): void
    {
        $route = SalesRoute::create(['company_id' => $this->company->id, 'title' => 'مسیر شمال تهران', 'code' => 'R-1', 'is_active' => true]);
        $route->customers()->attach($this->customer->id, ['visit_priority' => 1]);
        $plan = VisitPlan::create(['company_id' => $this->company->id, 'user_id' => $this->user->id, 'route_id' => $route->id, 'plan_date' => now()->toDateString()]);
        Promotion::create(['company_id' => $this->company->id, 'title' => 'اشانتیون تابستانه', 'type' => PromotionType::BONUS_GOODS, 'rules' => ['buy' => 10, 'free' => 1], 'is_active' => true]);

        $this->withToken($this->token)->getJson("/api/v1/companies/{$this->company->id}/field-ops/sales-routes")
            ->assertOk()->assertJsonPath('data.0.title', 'مسیر شمال تهران');

        $this->getJson("/api/v1/companies/{$this->company->id}/field-ops/visit-plans?mine=1")
            ->assertOk()->assertJsonPath('data.0.id', $plan->id);

        $this->getJson("/api/v1/companies/{$this->company->id}/field-ops/promotions")
            ->assertOk()->assertJsonPath('data.0.title', 'اشانتیون تابستانه');

        $checkin = $this->postJson("/api/v1/companies/{$this->company->id}/field-ops/visit-checkins", [
            'customer_id' => $this->customer->id,
            'visit_plan_id' => $plan->id,
            'latitude' => 35.7219,
            'longitude' => 51.3347,
            'status' => 'checked_in',
        ])->assertCreated();

        $checkinId = $checkin->json('data.id');
        $this->postJson("/api/v1/companies/{$this->company->id}/field-ops/visit-checkins/{$checkinId}/checkout", [
            'status' => 'no_order',
            'reason' => 'عدم نیاز فعلی فروشگاه',
        ])->assertOk()->assertJsonPath('data.status', 'no_order');

        $settlement = $this->postJson("/api/v1/companies/{$this->company->id}/field-ops/daily-settlements", [
            'settlement_date' => now()->toDateString(),
            'total_invoiced_amount' => 500000,
            'cash_collected' => 200000,
            'pos_collected' => 300000,
            'cheque_collected' => 0,
            'submit' => true,
        ])->assertCreated();

        $settlementId = $settlement->json('data.id');
        $this->assertSame(DailySettlementStatus::SUBMITTED, DailySettlement::find($settlementId)->status);

        $invoice = Invoice::create([
            'company_id' => $this->company->id,
            'customer_id' => $this->customer->id,
            'invoice_type' => InvoiceType::SELL,
            'status' => InvoiceStatus::APPROVED,
            'number' => 101,
            'date' => now()->toDateString(),
            'amount' => 500000,
            'vat' => 0,
            'subtraction' => 0,
            'creator_id' => $this->user->id,
        ]);

        $this->postJson("/api/v1/companies/{$this->company->id}/field-ops/delivery-proofs", [
            'invoice_id' => $invoice->id,
            'customer_id' => $this->customer->id,
            'recipient_name' => 'تحویل‌گیرنده تست',
            'latitude' => 35.7220,
            'longitude' => 51.3350,
        ])->assertCreated()->assertJsonPath('data.recipient_name', 'تحویل‌گیرنده تست');
    }

    public function test_approvals_inbox_moadian_gate_and_erp_resources(): void
    {
        $settlement = DailySettlement::create([
            'company_id' => $this->company->id,
            'user_id' => $this->user->id,
            'settlement_date' => now()->toDateString(),
            'total_invoiced_amount' => 100000,
            'cash_collected' => 100000,
            'pos_collected' => 0,
            'cheque_collected' => 0,
            'status' => DailySettlementStatus::SUBMITTED,
            'submitted_at' => now(),
        ]);

        $this->withToken($this->token)->getJson("/api/v1/companies/{$this->company->id}/approvals")
            ->assertOk()
            ->assertJsonPath('meta.count', 1);

        $this->postJson("/api/v1/companies/{$this->company->id}/approvals/daily_settlement/{$settlement->id}/decide", [
            'action' => 'approve',
        ])->assertOk()->assertJsonPath('data.status', 'approved');

        // Paid-only Moadian gate on free tier must return 403
        $this->getJson("/api/v1/companies/{$this->company->id}/moadian/status")
            ->assertForbidden();

        $this->getJson("/api/v1/companies/{$this->company->id}/customers?q=مشتری")
            ->assertOk()->assertJsonPath('meta.total', 1);

        $this->getJson("/api/v1/companies/{$this->company->id}/products?q=بارکدی")
            ->assertOk()->assertJsonPath('meta.total', 1);

        $this->getJson("/api/v1/companies/{$this->company->id}/reports/summary")
            ->assertOk()->assertJsonPath('data.customers_count', 1);

        // Cross-company isolation check
        $this->getJson("/api/v1/companies/{$this->otherCompany->id}/customers")
            ->assertForbidden();
    }
}
