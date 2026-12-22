<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Supplier;
use App\Models\SupplierOffer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class PricingSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_can_apply_markup_to_all_product_and_supplier_wholesale_prices(): void
    {
        $admin = $this->superAdmin();
        $product = Product::create([
            'name' => 'Demo phone', 'slug' => 'demo-phone', 'sku' => 'ADS-PHONE-1',
            'cost_price' => 120000, 'price' => 130000, 'is_active' => true,
        ]);
        $supplier = Supplier::create(['business_name' => 'Example supplier']);
        $offer = SupplierOffer::create([
            'supplier_id' => $supplier->id,
            'product_id' => $product->id,
            'submitted_name' => 'Demo phone supplier offer',
            'supplier_price' => 50000,
            'customer_price' => 55000,
            'quantity_submitted' => 2,
        ]);

        $this->actingAs($admin)->put(route('admin.settings.pricing.update'), [
            'customer_markup_percentage' => 12,
        ])->assertRedirect()->assertSessionHas('status');

        $this->assertSame(134400, (int) $product->fresh()->price);
        $this->assertSame(56000, (int) $offer->fresh()->customer_price);
        $this->assertDatabaseHas('app_settings', [
            'key' => 'customer_markup_percentage',
            'value' => '12',
        ]);
    }

    public function test_product_list_has_quick_prices_and_staff_can_save_them_without_changing_stock(): void
    {
        $admin = $this->superAdmin();
        $product = Product::create([
            'name' => 'Demo camera', 'slug' => 'demo-camera', 'sku' => 'ADS-CAM-1',
            'cost_price' => 100000, 'price' => 112000,
            'stock_quantity' => 7, 'warehouse_stock_quantity' => 12, 'is_active' => true,
        ]);

        $this->actingAs($admin)->get(route('admin.products.index'))
            ->assertOk()
            ->assertSee('Quick price edit')
            ->assertSee('Wholesale UGX')
            ->assertSee('Customer UGX');

        $this->patch(route('admin.products.pricing.update', $product), [
            'cost_price' => 125000,
            'price' => 140000,
        ])->assertRedirect();

        $this->assertSame(125000, (int) $product->fresh()->cost_price);
        $this->assertSame(140000, (int) $product->fresh()->price);
        $this->assertSame(7, (int) $product->fresh()->stock_quantity);
        $this->assertSame(12, (int) $product->fresh()->warehouse_stock_quantity);
    }

    private function superAdmin(): User
    {
        Role::findOrCreate('super-admin', 'web');
        $user = User::factory()->create();
        $user->assignRole('super-admin');

        return $user;
    }
}
