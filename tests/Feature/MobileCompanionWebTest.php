<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Product;
use App\Models\ProductGroup;
use App\Models\User;
use App\Models\Warehouse;
use App\Models\WarehouseProductStock;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Cookie;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class MobileCompanionWebTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private Company $company;

    protected function setUp(): void
    {
        parent::setUp();

        $this->company = Company::factory()->create(['name' => 'PWA Test Co']);
        Cache::forever('active_company_id', $this->company->id);
        Cookie::queue('active-company-id', (string) $this->company->id);
        $_COOKIE['active-company-id'] = (string) $this->company->id;

        $this->user = User::factory()->create();
        $this->company->users()->attach($this->user);
        $this->user->givePermissionTo(Permission::firstOrCreate(['name' => 'home']));
        $this->user->givePermissionTo(Permission::firstOrCreate(['name' => 'products.index']));
        $this->user->givePermissionTo(Permission::firstOrCreate(['name' => 'products.edit']));
        $this->actingAs($this->user);
    }

    public function test_mobile_pwa_page_renders_and_supports_barcode_and_stocktake(): void
    {
        $warehouse = Warehouse::create(['company_id' => $this->company->id, 'name' => 'انبار مرکزی']);
        $group = ProductGroup::factory()->create(['company_id' => $this->company->id]);
        $product = Product::factory()->create([
            'company_id' => $this->company->id,
            'group' => $group->id,
            'code' => 'MOB-1',
            'barcode' => '6261234567890',
            'quantity' => 12,
        ]);

        WarehouseProductStock::create([
            'warehouse_id' => $warehouse->id,
            'product_id' => $product->id,
            'quantity' => 12,
            'average_cost' => 5000,
        ]);

        $this->get(route('mobile.app'))
            ->assertOk()
            ->assertSee('نپتون موبایل', false)
            ->assertSee('manifest.webmanifest', false);

        $this->getJson(route('mobile.dashboard-data'))
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.total_products', 1);

        $this->getJson(route('mobile.barcode', ['barcode' => '6261234567890']))
            ->assertOk()
            ->assertJsonPath('data.id', $product->id);

        $this->postJson(route('mobile.stocktake'), [
            'product_id' => $product->id,
            'warehouse_id' => $warehouse->id,
            'counted_quantity' => 9,
        ])->assertOk()
            ->assertJsonPath('data.variance', -3)
            ->assertJsonPath('data.total_company_quantity', 9);

        $this->assertEquals(9, (float) $product->fresh()->quantity);
    }
}
