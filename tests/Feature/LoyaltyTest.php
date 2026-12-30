<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\JadwalKapster;
use App\Models\Kapster;
use App\Models\Layanan;
use App\Models\LoyaltySetting;
use App\Models\User;
use App\Services\BookingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoyaltyTest extends TestCase
{
    use RefreshDatabase;

    private function setupDasar(): array
    {
        LoyaltySetting::create(['kelipatan_kunjungan' => 5, 'persen_diskon' => 20]);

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

    public function test_pelanggan_eligible_mendapat_diskon_otomatis(): void
    {
        [$customer, $layanan, $kapster] = $this->setupDasar();

        // Progres sudah mencapai kelipatan → eligible
        $customer->update(['progres_kunjungan' => 5]);

        $service = app(BookingService::class);
        $booking = $service->buatBooking($customer, $layanan, $kapster, now()->toDateString(), '10:00:00');

        $this->assertTrue((bool) $booking->pakai_diskon);
        $this->assertEquals(20, (int) $booking->diskon_persen);
        $this->assertEquals(8000, $booking->diskon_nominal); // 20% dari 40000
        $this->assertEquals(32000, $booking->harga_akhir);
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
        $this->assertEquals(1, $customer->progres_kunjungan);
    }

    public function test_progres_reset_setelah_selesai_dengan_diskon(): void
    {
        [$customer, $layanan, $kapster] = $this->setupDasar();

        // Eligible → booking otomatis berdiskon
        $customer->update(['progres_kunjungan' => 5]);

        $service = app(BookingService::class);
        $booking = $service->buatBooking($customer, $layanan, $kapster, now()->toDateString(), '10:00:00');
        $this->assertTrue((bool) $booking->pakai_diskon);
        $service->konfirmasi($booking);

        $service->tandaiSelesai($booking);

        $customer = $customer->fresh();
        $this->assertEquals(1, $customer->total_kunjungan);
        $this->assertEquals(0, $customer->progres_kunjungan, 'Progres harus reset ke 0 setelah diskon dipakai.');
    }

    public function test_pelanggan_tidak_eligible_saat_ada_booking_aktif_berdiskon(): void
    {
        [$customer, $layanan, $kapster] = $this->setupDasar();

        $customer->update(['progres_kunjungan' => 5]);
        $this->assertTrue($customer->isEligibleDiskon());

        $service = app(BookingService::class);
        $booking = $service->buatBooking($customer, $layanan, $kapster, now()->toDateString(), '10:00:00');

        // Booking berdiskon masih aktif (menunggu_konfirmasi) → tidak eligible lagi
        $this->assertFalse($customer->fresh()->isEligibleDiskon());
    }
}
