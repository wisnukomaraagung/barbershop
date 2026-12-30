<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_new_users_can_register(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('customer.bookings.index', absolute: false));

        // Role pelanggan dan baris customer otomatis dibuat
        $this->assertDatabaseHas('customers', [
            'user_id' => auth()->id(),
        ]);
        $this->assertTrue(auth()->user()->hasRole('pelanggan'));
    }

    public function test_new_users_can_register_when_pelanggan_role_is_missing(): void
    {
        Role::where('name', 'pelanggan')
            ->where('guard_name', 'web')
            ->delete();

        $response = $this->post('/register', [
            'name' => 'User Tanpa Seeder',
            'email' => 'tanpa-seeder@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertRedirect(route('customer.bookings.index', absolute: false));
        $this->assertAuthenticated();
        $this->assertTrue(auth()->user()->hasRole('pelanggan'));
        $this->assertDatabaseHas('roles', [
            'name' => 'pelanggan',
            'guard_name' => 'web',
        ]);
    }
}
