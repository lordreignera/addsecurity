<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\StorefrontBanner;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class StorefrontRedesignTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_shows_live_inventory_price_and_shop_sections(): void
    {
        $category = ProductCategory::create(['name' => 'CCTV', 'slug' => 'cctv', 'is_active' => true]);
        Product::create([
            'product_category_id' => $category->id, 'name' => 'Security Camera',
            'slug' => 'security-camera', 'sku' => 'CAM-1', 'price' => 189000,
            'stock_quantity' => 3, 'is_active' => true, 'is_featured' => true,
        ]);

        $this->get(route('website.home'))->assertOk()
            ->assertSee('Explore AddTech and security products')
            ->assertSee('New Arrivals')
            ->assertSee('Featured Products')
            ->assertSee('Shop by Category')
            ->assertSee('Special Offers')
            ->assertSee('Security Camera')
            ->assertSee('UGX 189,000')
            ->assertSee('Add to cart')
            ->assertSee('Mobile quick navigation');
    }

    public function test_search_combines_category_and_stock_filter(): void
    {
        $cctv = ProductCategory::create(['name' => 'CCTV', 'slug' => 'cctv', 'is_active' => true]);
        $audio = ProductCategory::create(['name' => 'Audio', 'slug' => 'audio', 'is_active' => true]);
        foreach ([
            [$cctv, 'Camera Ready', 'camera-ready', 2],
            [$cctv, 'Camera Empty', 'camera-empty', 0],
            [$audio, 'Camera Audio', 'camera-audio', 2],
        ] as [$category, $name, $slug, $stock]) {
            Product::create(['product_category_id' => $category->id, 'name' => $name,
                'slug' => $slug, 'sku' => strtoupper($slug), 'price' => 1000,
                'stock_quantity' => $stock, 'is_active' => true]);
        }

        $this->get(route('website.products.index', ['search' => 'Camera', 'category' => 'cctv', 'availability' => 'in_stock']))
            ->assertOk()->assertSee('Camera Ready')->assertDontSee('Camera Empty')->assertDontSee('Camera Audio');
    }

    public function test_homepage_cart_button_uses_existing_cart_flow(): void
    {
        $product = Product::create(['name' => 'Ready Camera', 'slug' => 'ready-camera',
            'sku' => 'READY-CAM', 'price' => 99000, 'stock_quantity' => 4, 'is_active' => true]);

        $this->post(route('website.cart.store', $product), ['quantity' => 1])->assertRedirect();
        $this->assertSame(1, session('cart.'.$product->id));
        $this->get(route('website.home'))->assertOk()->assertSee('Cart, 1 items');
    }

    public function test_staff_can_create_scheduled_banner_and_only_live_banners_appear(): void
    {
        Storage::fake('public');
        Role::findOrCreate('super-admin');
        $admin = User::factory()->create();
        $admin->assignRole('super-admin');

        $this->actingAs($admin)->post(route('admin.storefront-banners.store'), [
            'placement' => 'hero', 'title' => 'New camera collection',
            'button_label' => 'Shop now', 'desktop_image' => UploadedFile::fake()->image('banner.jpg', 1200, 600),
            'target_type' => 'collection', 'collection' => 'new_arrivals',
            'sort_order' => 1, 'is_active' => 1, 'starts_at' => now()->addDay()->format('Y-m-d H:i:s'),
        ])->assertRedirect(route('admin.storefront-banners.index'));

        $banner = StorefrontBanner::firstOrFail();
        Storage::disk('public')->assertExists($banner->desktop_image_path);
        $this->actingAs($admin)->get(route('admin.storefront-banners.index'))->assertOk()->assertSee('New camera collection');
        $this->actingAs($admin)->put(route('admin.storefront-banners.update', $banner), [
            'placement' => 'hero', 'title' => 'Updated camera collection', 'button_label' => 'Explore',
            'mobile_image' => UploadedFile::fake()->image('mobile.jpg', 600, 800),
            'target_type' => 'collection', 'collection' => 'new_arrivals', 'sort_order' => 2,
            'is_active' => 1, 'starts_at' => now()->addDay()->format('Y-m-d H:i:s'),
        ])->assertRedirect(route('admin.storefront-banners.index'));
        $banner->refresh();
        Storage::disk('public')->assertExists($banner->mobile_image_path);
        $this->get(route('website.home'))->assertDontSee('New camera collection');

        $banner->update(['starts_at' => now()->subMinute()]);
        $this->get(route('website.home'))->assertSee('Updated camera collection');
        $this->actingAs($admin)->delete(route('admin.storefront-banners.destroy', $banner))
            ->assertRedirect(route('admin.storefront-banners.index'));
        $this->assertDatabaseMissing('storefront_banners', ['id' => $banner->id]);
        Storage::disk('public')->assertMissing($banner->desktop_image_path);
        Storage::disk('public')->assertMissing($banner->mobile_image_path);
    }

    public function test_invalid_banner_upload_is_rejected(): void
    {
        Storage::fake('public');
        Role::findOrCreate('super-admin');
        $admin = User::factory()->create();
        $admin->assignRole('super-admin');

        $this->actingAs($admin)->post(route('admin.storefront-banners.store'), [
            'placement' => 'hero', 'title' => 'Invalid image', 'button_label' => 'Shop',
            'desktop_image' => UploadedFile::fake()->create('banner.svg', 5, 'image/svg+xml'),
            'target_type' => 'collection', 'collection' => 'new_arrivals', 'sort_order' => 0,
        ])->assertSessionHasErrors('desktop_image');
        $this->assertDatabaseCount('storefront_banners', 0);
    }

    public function test_customer_cannot_manage_banners(): void
    {
        $customer = User::factory()->create();
        $this->actingAs($customer)->get(route('admin.storefront-banners.index'))->assertForbidden();
    }
}

