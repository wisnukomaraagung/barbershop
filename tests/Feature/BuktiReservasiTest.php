<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Customer;
use App\Models\JadwalKapster;
use App\Models\Kapster;
use App\Models\Layanan;
use App\Models\User;
use App\Services\BookingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class BuktiReservasiTest extends TestCase
{
    use RefreshDatabase;

    private function buatPihakDasar(): array
    {
        $user = User::create([
            'name' => 'Pelanggan Bukti',
            'email' => 'bukti@test.com',
            'password' => bcrypt('password'),
        ]);
        $user->assignRole('pelanggan');

        $customer = Customer::create([
            'user_id' => $user->id,
            'no_hp' => '081234500001',
            'total_kunjungan' => 0,
            'progres_kunjungan' => 0,
        ]);

        $layanan = Layanan::create([
            'nama' => 'Potong Rambut',
            'harga' => 25000,
            'durasi_menit' => 30,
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

        return [$user, $customer, $layanan, $kapster];
    }

    private function buatAdminUser(): User
    {
        $admin = User::create([
            'name' => 'Admin Bukti',
            'email' => 'admin-bukti@test.com',
            'password' => bcrypt('password'),
        ]);
        $admin->assignRole('admin');

        return $admin;
    }

    public function test_kode_booking_unik_dan_berformat_ep_tanggal_acak(): void
    {
        [$user, $customer, $layanan, $kapster] = $this->buatPihakDasar();

        $service = app(BookingService::class);
        $tanggal = now()->toDateString();

        $b1 = $service->buatBooking($customer, $layanan, $kapster, $tanggal, '10:00:00');
        $b2 = $service->buatBooking($customer, $layanan, $kapster, $tanggal, '11:00:00');

        // Format benar: EP-YYYYMMDD-XXXX (4 karakter alfanumerik)
        $regex = '/^EP-'.now()->format('Ymd').'-[A-Z0-9]{4}$/';
        $this->assertMatchesRegularExpression($regex, $b1->kode_booking);
        $this->assertMatchesRegularExpression($regex, $b2->kode_booking);

        // Kode harus unik antar booking
        $this->assertNotSame($b1->kode_booking, $b2->kode_booking);
        $this->assertSame(2, Booking::distinct('kode_booking')->count('kode_booking'));

        // Booking baru berikutnya tidak boleh bentrok kode dengan yang sudah ada
        $kodeBaru = $service->generateKodeBooking($tanggal);
        $this->assertNotSame($b1->kode_booking, $kodeBaru);
        $this->assertNotSame($b2->kode_booking, $kodeBaru);
    }

    public function test_admin_bisa_mencari_booking_berdasarkan_kode(): void
    {
        [$user, $customer, $layanan, $kapster] = $this->buatPihakDasar();
        $admin = $this->buatAdminUser();

        $service = app(BookingService::class);
        $tanggal = now()->toDateString();

        $target = $service->buatBooking($customer, $layanan, $kapster, $tanggal, '10:00:00');

        // Booking pembanding milik pelanggan lain
        $userLain = User::create([
            'name' => 'Zaki Pembanding',
            'email' => 'zaki@test.com',
            'password' => bcrypt('password'),
        ]);
        $userLain->assignRole('pelanggan');
        $customerLain = Customer::create([
            'user_id' => $userLain->id,
            'no_hp' => '089988776655',
            'total_kunjungan' => 0,
            'progres_kunjungan' => 0,
        ]);
        $service->buatBooking($customerLain, $layanan, $kapster, $tanggal, '12:00:00');

        $this->actingAs($admin);

        // Cari dengan kode booking lengkap
        $respon = $this->get('/admin/bookings?search='.$target->kode_booking);
        $respon->assertOk();
        $respon->assertSee($target->kode_booking);
        $respon->assertDontSee('Zaki Pembanding');

        // Cari dengan potongan kode (case-insensitive)
        $responParsial = $this->get('/admin/bookings?search='.Str::lower(Str::substr($target->kode_booking, 0, 8)));
        $responParsial->assertOk();
        $responParsial->assertSee($target->kode_booking);

        // Cari berdasarkan nama pelanggan tetap berfungsi
        $responNama = $this->get('/admin/bookings?search='.Str::lower('Pelanggan Bukti'));
        $responNama->assertOk();
        $responNama->assertSee($target->kode_booking);

        // Cari berdasarkan no HP pelanggan tetap berfungsi
        $responHp = $this->get('/admin/bookings?search=081234500001');
        $responHp->assertOk();
        $responHp->assertSee($target->kode_booking);

        // Filter status + pencarian kode dapat dipakai bersamaan
        $responGabung = $this->get('/admin/bookings?status=menunggu_konfirmasi&search='.$target->kode_booking);
        $responGabung->assertOk();
        $responGabung->assertSee($target->kode_booking);
    }

    public function test_bukti_reservasi_hanya_bisa_dilihat_pemilik(): void
    {
        [$user, $customer, $layanan, $kapster] = $this->buatPihakDasar();

        $service = app(BookingService::class);
        $booking = $service->buatBooking($customer, $layanan, $kapster, now()->toDateString(), '10:00:00');

        // Pelanggan lain tidak boleh melihat bukti
        $userLain = User::create([
            'name' => 'Penyusup',
            'email' => 'penyusup@test.com',
            'password' => bcrypt('password'),
        ]);
        $userLain->assignRole('pelanggan');
        Customer::create([
            'user_id' => $userLain->id,
            'no_hp' => null,
            'total_kunjungan' => 0,
            'progres_kunjungan' => 0,
        ]);

        $this->actingAs($userLain);
        $this->get('/pelanggan/riwayat-booking/'.$booking->id.'/bukti')->assertForbidden();

        // Pemilik boleh melihat bukti selama status belum dibatalkan
        $this->actingAs($user);
        $this->get('/pelanggan/riwayat-booking/'.$booking->id.'/bukti')
            ->assertOk()
            ->assertSee('Bukti Reservasi')
            ->assertSee($booking->kode_booking)
            ->assertSee('Tunjukkan bukti ini kepada kapster.')
            ->assertSee('Unduh PDF');

        // Setelah dibatalkan, halaman bukti tidak lagi tersedia (redirect)
        $booking->update(['status' => 'dibatalkan', 'dibatalkan_at' => now()]);
        $this->get('/pelanggan/riwayat-booking/'.$booking->id.'/bukti')->assertRedirect(route('customer.bookings.index'));
    }
}
