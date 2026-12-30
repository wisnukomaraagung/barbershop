<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\JadwalKapster;
use App\Models\Kapster;
use App\Models\Keuangan;
use App\Models\Layanan;
use App\Models\User;
use App\Services\BookingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAndSlotOptimizationTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        return $admin;
    }

    public function test_slot_tersedia_menandai_slot_bentrok_dan_slot_lewat_tidak_tersedia(): void
    {
        $user = User::factory()->create();
        $user->assignRole('pelanggan');
        $customer = Customer::create([
            'user_id' => $user->id,
            'no_hp' => '081234567890',
            'total_kunjungan' => 0,
            'progres_kunjungan' => 0,
        ]);

        $layanan = Layanan::create([
            'nama' => 'Paket Spesial',
            'harga' => 30000,
            'durasi_menit' => 60,
            'aktif' => true,
        ]);

        $kapster = Kapster::create(['nama' => 'Mr. Edo', 'aktif' => true]);
        JadwalKapster::create([
            'kapster_id' => $kapster->id,
            'hari' => now()->dayOfWeek,
            'jam_mulai' => '10:00:00',
            'jam_selesai' => '13:00:00',
            'aktif' => true,
        ]);

        $service = app(BookingService::class);
        $service->buatBooking($customer, $layanan, $kapster, now()->toDateString(), '11:00:00');

        $slots = collect($service->getSlotTersedia(now()->toDateString(), 60, $kapster->id))
            ->keyBy('jam_mulai');

        $this->assertTrue($slots['10:00']['is_available']);
        $this->assertFalse($slots['10:30']['is_available']);
        $this->assertFalse($slots['11:00']['is_available']);
        $this->assertFalse($slots['11:30']['is_available']);
        $this->assertTrue($slots['12:00']['is_available']);
    }

    public function test_admin_bisa_menonaktifkan_kapster_dan_layanan_saat_update(): void
    {
        $admin = $this->createAdmin();
        $kapster = Kapster::create(['nama' => 'Mr. Tedy', 'aktif' => true]);
        $layanan = Layanan::create([
            'nama' => 'Pangkas Rambut',
            'harga' => 20000,
            'durasi_menit' => 30,
            'aktif' => true,
        ]);

        $this->actingAs($admin);

        $this->put(route('admin.kapsters.update', $kapster), [
            'nama' => 'Mr. Tedy',
            'aktif' => '0',
        ])->assertRedirect(route('admin.kapsters.index'));

        $this->assertFalse($kapster->fresh()->aktif);

        $this->put(route('admin.layanans.update', $layanan), [
            'nama' => 'Pangkas Rambut',
            'harga' => 20000,
            'durasi_menit' => 30,
            'aktif' => '0',
        ])->assertRedirect(route('admin.layanans.index'));

        $this->assertFalse($layanan->fresh()->aktif);
    }

    public function test_admin_pencarian_pelanggan_dan_dashboard_berjalan_normal(): void
    {
        $admin = $this->createAdmin();

        $user = User::factory()->create(['name' => 'Budi Santoso', 'email' => 'budi@example.com']);
        $user->assignRole('pelanggan');
        Customer::create([
            'user_id' => $user->id,
            'no_hp' => '081299998888',
            'total_kunjungan' => 5,
            'progres_kunjungan' => 5,
        ]);

        Keuangan::create([
            'tanggal' => now()->toDateString(),
            'tipe' => 'pemasukan',
            'kategori' => 'Layanan',
            'jumlah' => 50000,
            'sumber' => 'manual',
        ]);
        Keuangan::create([
            'tanggal' => now()->toDateString(),
            'tipe' => 'pengeluaran',
            'kategori' => 'Operasional',
            'jumlah' => 15000,
            'sumber' => 'manual',
        ]);

        $this->actingAs($admin);

        $this->get(route('admin.customers.index', ['search' => 'BUDI']))
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertSee('Ya');

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertViewHas('pemasukanHariIni', 50000)
            ->assertViewHas('pemasukanBulanIni', 50000)
            ->assertViewHas('pengeluaranBulanIni', 15000)
            ->assertViewHas('labaBersihBulanIni', 35000);
    }
}
