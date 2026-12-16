<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Product;
use App\Models\ProductGroup;
use App\Models\User;
use App\Models\Warehouse;
use App\Models\WarehouseProductStock;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Laravel\Sanctum\Sanctum;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class MobileApiV1Test extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private Company $company;

    private Company $otherCompany;

    private string $token;

    protected function setUp(): void
    {
        parent::setUp();

        $this->company = Company::factory()->create(['name' => 'Mobile Test Co']);
        $this->otherCompany = Company::factory()->create(['name' => 'Other Co']);

        $this->user = User::factory()->create();
        $this->company->users()->attach($this->user);

        $permissions = ['api.access', 'home', 'products.index', 'products.edit'];
        foreach ($permissions as $perm) {
            $this->user->givePermissionTo(Permission::firstOrCreate(['name' => $perm]));
        }

        $this->token = $this->user->createToken('mobile-device', $permissions)->plainTextToken;
    }

    public function test_mobile_dashboard_returns_company_metrics_and_quota(): void
    {

        $group = ProductGroup::factory()->create(['company_id' => $this->company->id]);
        Product::factory()->create([
            'company_id' => $this->company->id,
            'group' => $group->id,
            'quantity' => 2,
            'quantity_warning' => 5,
        ]);

        $response = $this->withToken($this->token)->getJson("/api/v1/companies/{$this->company->id}/mobile/dashboard");

        $response->assertOk()
            ->assertJsonPath('data.company_id', $this->company->id)
            ->assertJsonPath('data.total_products', 1)
            ->assertJsonPath('data.low_stock_count', 1)
            ->assertJsonStructure(['data' => ['sales_today_count', 'sales_month_count', 'upcoming_cheques_7d_count', 'quota']]);
    }

    public function test_mobile_barcode_lookup_is_company_scoped(): void
    {

        $group = ProductGroup::factory()->create(['company_id' => $this->company->id]);
        $product = Product::factory()->create([
            'company_id' => $this->company->id,
            'group' => $group->id,
            'code' => 'P-100',
            'barcode' => '6260000111222',
            'quantity' => 10,
        ]);

        $otherGroup = ProductGroup::factory()->create(['company_id' => $this->otherCompany->id]);
        Product::factory()->create([
            'company_id' => $this->otherCompany->id,
            'group' => $otherGroup->id,
            'barcode' => '9999999999999',
        ]);

        $this->withToken($this->token)->getJson("/api/v1/companies/{$this->company->id}/mobile/products/barcode/6260000111222")
            ->assertOk()
            ->assertJsonPath('data.id', $product->id);

        // Cross-company barcode must not leak
        $this->withToken($this->token)->getJson("/api/v1/companies/{$this->company->id}/mobile/products/barcode/9999999999999")
            ->assertNotFound();
    }

    public function test_mobile_stocktake_updates_warehouse_stock_and_calculates_variance(): void
    {

        $warehouse = Warehouse::create(['company_id' => $this->company->id, 'name' => 'Main']);
        $group = ProductGroup::factory()->create(['company_id' => $this->company->id]);
        $product = Product::factory()->create([
            'company_id' => $this->company->id,
            'group' => $group->id,
            'quantity' => 10,
        ]);

        WarehouseProductStock::create([
            'warehouse_id' => $warehouse->id,
            'product_id' => $product->id,
            'quantity' => 10,
            'average_cost' => 1000,
        ]);

        $response = $this->withToken($this->token)
            ->withHeaders(['Idempotency-Key' => (string) Str::uuid()])
            ->postJson("/api/v1/companies/{$this->company->id}/mobile/stocktake", [
                'product_id' => $product->id,
                'warehouse_id' => $warehouse->id,
                'counted_quantity' => 7,
            ]);

        $response->assertOk()
            ->assertJsonPath('data.system_quantity', 10)
            ->assertJsonPath('data.counted_quantity', 7)
            ->assertJsonPath('data.variance', -3)
            ->assertJsonPath('data.total_company_quantity', 7);

        $this->assertEquals(7, (float) $product->fresh()->quantity);
    }
}
