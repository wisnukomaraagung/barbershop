<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\JadwalKapster;
use App\Models\Kapster;
use App\Models\Layanan;
use App\Models\User;
use App\Services\BookingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoyaltyTest extends TestCase
{
    use RefreshDatabase;

    private function setupDasar(): array
    {
        $user = User::create([
            'name' => 'Pelanggan C',
            'email' => 'c@test.com',
            'password' => bcrypt('password'),
        ]);
        $user->assignRole('pelanggan');

        $customer = Customer::create([
            'user_id' => $user->id,
            'no_hp' => '0814',
            'total_kunjungan' => 0,
            'progres_kunjungan' => 0,
        ]);

        $layanan = Layanan::create([
            'nama' => 'Paket Lengkap',
            'harga' => 40000,
            'durasi_menit' => 60,
            'aktif' => true,
        ]);

        $kapster = Kapster::create(['nama' => 'Edo', 'aktif' => true]);
        JadwalKapster::create([
            'kapster_id' => $kapster->id,
            'hari' => now()->dayOfWeek,
            'jam_mulai' => '10:00:00',
            'jam_selesai' => '21:00:00',
            'aktif' => true,
        ]);

        return [$customer, $layanan, $kapster];
    }

    public function test_booking_tidak_memberikan_diskon_lama(): void
    {
        [$customer, $layanan, $kapster] = $this->setupDasar();

        $service = app(BookingService::class);
        $booking = $service->buatBooking($customer, $layanan, $kapster, now()->toDateString(), '10:00:00');

        $this->assertFalse((bool) $booking->pakai_diskon);
        $this->assertSame(0, (int) $booking->diskon_persen);
        $this->assertSame(0, $booking->diskon_nominal);
        $this->assertSame(40000, $booking->harga_akhir);
        $this->assertEquals(40000, $booking->harga_awal);
    }

    public function test_progres_bertanjak_setelah_selesai_tanpa_diskon(): void
    {
        [$customer, $layanan, $kapster] = $this->setupDasar();

        $service = app(BookingService::class);
        $booking = $service->buatBooking($customer, $layanan, $kapster, now()->toDateString(), '10:00:00');
        $service->konfirmasi($booking);

        $service->tandaiSelesai($booking);

        $customer = $customer->fresh();
        $this->assertEquals(1, $customer->total_kunjungan);
        $this->assertSame(1, $customer->loyalty_stamps);
        $this->assertSame(0, $customer->progres_kunjungan);
    }

    public function test_cap_loyalitas_bertambah_setelah_reservasi_selesai(): void
    {
        [$customer, $layanan, $kapster] = $this->setupDasar();

        $service = app(BookingService::class);
        $booking = $service->buatBooking($customer, $layanan, $kapster, now()->toDateString(), '10:00:00');
        $service->konfirmasi($booking);

        $service->tandaiSelesai($booking);

        $this->assertSame(1, $customer->fresh()->loyalty_stamps);
    }

    public function test_admin_dapat_mengklaim_hadiah_di_cap_3(): void
    {
        [$customer] = $this->setupDasar();
        $customer->update(['loyalty_stamps' => 3]);

        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin-loyalty@test.com',
            'password' => bcrypt('password'),
        ]);
        $admin->assignRole('admin');

        $this->actingAs($admin)
            ->post(route('admin.customers.loyalty.claim', $customer), ['milestone' => 3])
            ->assertSessionHas('success');

        $freshCustomer = $customer->fresh();
        $this->assertSame(3, $freshCustomer->loyalty_stamps);
        $this->assertSame([3], $freshCustomer->loyalty_claimed_milestones);
    }

    public function test_klaim_cap_8_memulai_siklus_baru(): void
    {
        [$customer] = $this->setupDasar();
        $customer->update([
            'loyalty_stamps' => 8,
            'loyalty_claimed_milestones' => [3, 6],
        ]);

        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin-loyalty-8@test.com',
            'password' => bcrypt('password'),
        ]);
        $admin->assignRole('admin');

        $this->actingAs($admin)
            ->post(route('admin.customers.loyalty.claim', $customer), ['milestone' => 8])
            ->assertSessionHas('success');

        $freshCustomer = $customer->fresh();
        $this->assertSame(0, $freshCustomer->loyalty_stamps);
        $this->assertSame([], $freshCustomer->loyalty_claimed_milestones);
    }
}
