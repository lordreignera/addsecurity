<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_page_redirects_to_shared_sign_in_and_partner_page_has_no_staff_login_copy(): void
    {
        $this->get('/register')->assertRedirect(route('login'));

        $this->get(route('website.home'))
            ->assertOk()
            ->assertDontSee('Staff sign in')
            ->assertDontSee('Admin dashboard')
            ->assertDontSee('Account and staff sign in');

        $this->get(route('login'))
            ->assertOk()
            ->assertDontSee('admins and super admins')
            ->assertDontSee('Staff use this same sign-in page');

        $this->get(route('website.join'))
            ->assertOk()
            ->assertSee('Partner with us')
            ->assertSee('Contact our team')
            ->assertDontSee('Staff sign in')
            ->assertDontSee('Admin dashboard');
    }

    public function test_public_registration_cannot_create_an_account(): void
    {
        $this->post('/register', [
            'name' => 'Unapproved User',
            'email' => 'unapproved@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ])->assertStatus(405);

        $this->assertDatabaseMissing('users', ['email' => 'unapproved@example.com']);
    }
}
