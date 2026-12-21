<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_page_redirects_to_staff_access(): void
    {
        $this->get('/register')->assertRedirect(route('website.join'));

        $this->get(route('website.join'))
            ->assertOk()
            ->assertSee('Staff workspace')
            ->assertSee('Staff sign in')
            ->assertSee('Request an assessment');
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
