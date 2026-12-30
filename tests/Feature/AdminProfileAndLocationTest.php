<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminProfileAndLocationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_bisa_mengakses_dan_memperbarui_profil_serta_password(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin Lama',
            'email' => 'admin-lama@edoparas.com',
            'no_hp' => '0811111111',
            'password' => Hash::make('password-lama'),
        ]);
        $admin->assignRole('admin');

        $this->actingAs($admin);

        $this->get(route('admin.profile.edit'))
            ->assertOk()
            ->assertSee('Profil Admin')
            ->assertSee('admin-lama@edoparas.com');

        $this->patch(route('admin.profile.update'), [
            'name' => 'Admin Baru',
            'email' => 'admin-baru@edoparas.com',
            'no_hp' => '089512345678',
            'password' => 'password-baru-123',
            'password_confirmation' => 'password-baru-123',
        ])->assertRedirect(route('admin.profile.edit'));

        $admin->refresh();
        $this->assertSame('Admin Baru', $admin->name);
        $this->assertSame('admin-baru@edoparas.com', $admin->email);
        $this->assertSame('089512345678', $admin->no_hp);
        $this->assertTrue(Hash::check('password-baru-123', $admin->password));
    }

    public function test_admin_bisa_memperbarui_profil_tanpa_mengubah_password(): void
    {
        $admin = User::factory()->create([
            'password' => Hash::make('tetap-sama'),
        ]);
        $admin->assignRole('admin');

        $this->actingAs($admin);

        $this->patch(route('admin.profile.update'), [
            'name' => 'Admin Update Nama',
            'email' => $admin->email,
            'no_hp' => '08123456789',
            'password' => '',
            'password_confirmation' => '',
        ])->assertRedirect(route('admin.profile.edit'));

        $admin->refresh();
        $this->assertSame('Admin Update Nama', $admin->name);
        $this->assertSame('08123456789', $admin->no_hp);
        $this->assertTrue(Hash::check('tetap-sama', $admin->password));
    }

    public function test_pelanggan_tidak_bisa_mengakses_profil_admin(): void
    {
        $customerUser = User::factory()->create();
        $customerUser->assignRole('pelanggan');

        $this->actingAs($customerUser);
        $this->get(route('admin.profile.edit'))->assertForbidden();
        $this->patch(route('admin.profile.update'), [
            'name' => 'Hack',
            'email' => $customerUser->email,
        ])->assertForbidden();
    }

    public function test_lokasi_baru_dan_background_login_tampil(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Jl. Teratai Raya Kav Liga Bumi No.122 F, Rancaekek Wetan, Kec. Rancaekek, Kabupaten Bandung, Jawa Barat 40394')
            ->assertSee('https://share.google/WHqVLAxGByP6Vo9VO');

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('images/barbershop-hero.jpg');
    }
}
