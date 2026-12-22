<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RolesAndSuperAdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DemoAccountSeederSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_reseeding_does_not_reset_a_changed_demo_password(): void
    {
        config(['addsecurity.seed_demo_accounts' => true]);

        app(RolesAndSuperAdminSeeder::class)->run();
        $admin = User::where('email', 'superadmin@addsecurity.test')->firstOrFail();
        $admin->update([
            'password' => 'User-chosen-new-password-12345',
            'must_change_password' => false,
        ]);

        app(RolesAndSuperAdminSeeder::class)->run();

        $this->assertTrue(Hash::check('User-chosen-new-password-12345', $admin->fresh()->password));
        $this->assertFalse($admin->fresh()->must_change_password);
    }

    public function test_reseeding_reuses_the_demo_account_and_updates_its_temporary_password(): void
    {
        config(['addsecurity.seed_demo_accounts' => true]);
        $legacy = User::factory()->create([
            'email' => 'superadmin@addsecurity.test',
            'must_change_password' => true,
        ]);

        app(RolesAndSuperAdminSeeder::class)->run();

        $seeded = User::where('email', 'superadmin@addsecurity.test')->firstOrFail();
        $this->assertSame($legacy->id, $seeded->id);
        $this->assertDatabaseHas('users', ['email' => 'superadmin@addsecurity.test']);
        $this->assertTrue(Hash::check('AddSecurity@Super2026!Secure', $seeded->password));
    }

    public function test_bootstrap_configuration_is_handled_by_the_initial_admin_seeder(): void
    {
        config([
            'addsecurity.seed_demo_accounts' => true,
            'addsecurity.bootstrap_admin_email' => 'owner@example.test',
            'addsecurity.bootstrap_admin_password' => 'A-unique-setup-secret-12345',
        ]);

        app(RolesAndSuperAdminSeeder::class)->run();

        $this->assertDatabaseCount('users', 5);
        $this->assertDatabaseMissing('users', ['email' => 'owner@example.test']);
    }

    public function test_demo_accounts_require_local_opt_in(): void
    {
        config(['addsecurity.seed_demo_accounts' => false]);

        app(RolesAndSuperAdminSeeder::class)->run();

        $this->assertDatabaseCount('users', 0);
    }

    public function test_demo_credentials_cannot_sign_in_outside_local_or_testing_even_if_database_was_copied(): void
    {
        config(['addsecurity.seed_demo_accounts' => true]);
        app(RolesAndSuperAdminSeeder::class)->run();

        $this->app['env'] = 'production';
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);

        $this->post('/login', [
            'email' => 'superadmin@addsecurity.test',
            'password' => 'AddSecurity@Super2026!Secure',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();

        $demo = User::where('email', 'superadmin@addsecurity.test')->firstOrFail();
        $response = $this->actingAs($demo)->get(route('admin.dashboard'))
            ->assertRedirect(route('login'));

        $this->app['auth']->forgetGuards();
        $this->assertGuest();
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->assertStringContainsString('no-store', $response->headers->get('Cache-Control'));
    }

    public function test_demo_credentials_can_sign_in_online_when_explicitly_enabled(): void
    {
        config([
            'addsecurity.seed_demo_accounts' => true,
            'addsecurity.allow_demo_accounts_online' => true,
        ]);
        $this->app['env'] = 'production';
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);

        app(RolesAndSuperAdminSeeder::class)->run();

        $this->post('/login', [
            'email' => 'superadmin@addsecurity.test',
            'password' => 'AddSecurity@Super2026!Secure',
        ])->assertRedirect(route('admin.dashboard', absolute: false));

        $this->get(route('admin.dashboard'))->assertOk();
    }
}
