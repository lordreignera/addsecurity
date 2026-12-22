<?php

namespace Tests\Feature;

use App\Models\District;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\InitialAdminSeeder;
use Database\Seeders\RolesAndSuperAdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use RuntimeException;
use Tests\TestCase;

class InitialAdminSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_fresh_seed_creates_usable_super_admin_and_catalogue(): void
    {
        config([
            'addsecurity.seed_demo_accounts' => false,
            'addsecurity.bootstrap_admin_email' => 'owner@example.com',
            'addsecurity.bootstrap_admin_password' => 'A-unique-setup-secret-12345',
        ]);

        $this->seed(DatabaseSeeder::class);

        $admin = User::where('email', 'owner@example.com')->firstOrFail();
        $this->assertTrue($admin->hasRole('super-admin'));
        $this->assertTrue($admin->is_active);
        $this->assertTrue($admin->must_change_password);
        $this->assertNotNull($admin->email_verified_at);
        $this->assertTrue(Hash::check('A-unique-setup-secret-12345', $admin->password));
        $this->assertGreaterThan(0, Product::active()->count());

        $this->post('/login', ['email' => 'owner@example.com', 'password' => 'A-unique-setup-secret-12345'])
            ->assertRedirect(route('admin.dashboard', absolute: false));
        $this->get(route('admin.dashboard'))->assertOk();
    }

    public function test_production_bootstrap_accepts_an_eight_character_password_and_normal_email(): void
    {
        config([
            'addsecurity.seed_demo_accounts' => false,
            'addsecurity.bootstrap_admin_email' => 'security.manager@example.com',
            'addsecurity.bootstrap_admin_password' => 'Secure8!',
        ]);
        $this->app['env'] = 'production';

        app(RolesAndSuperAdminSeeder::class)->run();
        app(InitialAdminSeeder::class)->run();

        $this->assertDatabaseHas('users', [
            'email' => 'security.manager@example.com',
            'is_active' => true,
            'must_change_password' => true,
        ]);
    }

    public function test_reseeding_preserves_admin_password_and_product_edits(): void
    {
        config([
            'addsecurity.seed_demo_accounts' => false,
            'addsecurity.bootstrap_admin_email' => 'owner@example.com',
            'addsecurity.bootstrap_admin_password' => 'A-unique-setup-secret-12345',
        ]);

        $this->seed(DatabaseSeeder::class);
        $admin = User::where('email', 'owner@example.com')->firstOrFail();
        $admin->update(['password' => 'The-owner-changed-this-password-123', 'must_change_password' => false]);
        $product = Product::active()->firstOrFail();
        $product->update(['price' => 190000, 'stock_quantity' => 3, 'is_featured' => true]);
        $category = ProductCategory::where('slug', 'cctv-surveillance')->firstOrFail();
        $category->update(['is_active' => false]);
        $district = District::where('name', 'Kampala')->firstOrFail();
        $district->update(['is_active' => false]);
        $count = Product::count();

        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseCount('users', 1);
        $this->assertSame($count, Product::count());
        $this->assertTrue(Hash::check('The-owner-changed-this-password-123', $admin->fresh()->password));
        $this->assertFalse($admin->fresh()->must_change_password);
        $this->assertSame(190000, (int) $product->fresh()->price);
        $this->assertSame(3, $product->fresh()->stock_quantity);
        $this->assertTrue($product->fresh()->is_featured);
        $this->assertFalse($category->fresh()->is_active);
        $this->assertFalse($district->fresh()->is_active);
    }

    public function test_production_seed_fails_without_usable_admin_credentials(): void
    {
        config([
            'addsecurity.seed_demo_accounts' => false,
            'addsecurity.bootstrap_admin_email' => null,
            'addsecurity.bootstrap_admin_password' => null,
        ]);
        $this->app['env'] = 'production';
        app(RolesAndSuperAdminSeeder::class)->run();

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('No usable super administrator exists');
        app(InitialAdminSeeder::class)->run();
    }

    public function test_production_bootstrap_admin_can_sign_in_while_demo_accounts_remain_blocked(): void
    {
        config([
            'addsecurity.seed_demo_accounts' => false,
            'addsecurity.bootstrap_admin_email' => 'owner@example.com',
            'addsecurity.bootstrap_admin_password' => 'A-unique-setup-secret-12345',
        ]);
        $this->app['env'] = 'production';
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);
        $this->artisan('db:seed', ['--force' => true])->assertExitCode(0);

        $this->assertDatabaseMissing('users', ['email' => 'superadmin@addsecurity.test']);
        $this->assertGreaterThan(0, Product::active()->count());
        $this->post('/login', ['email' => 'owner@example.com', 'password' => 'A-unique-setup-secret-12345'])
            ->assertRedirect(route('admin.dashboard', absolute: false));
        $this->get(route('admin.dashboard'))->assertOk();
    }

    public function test_existing_customer_email_is_not_promoted_to_super_admin(): void
    {
        config([
            'addsecurity.bootstrap_admin_email' => 'customer@example.com',
            'addsecurity.bootstrap_admin_password' => 'A-unique-setup-secret-12345',
        ]);
        User::factory()->create(['email' => 'customer@example.com']);
        $this->seed(RolesAndSuperAdminSeeder::class);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('cannot be promoted automatically');
        $this->seed(InitialAdminSeeder::class);
    }
}

