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
use Tests\TestCase;

class BookingConflictTest extends TestCase
{
    use RefreshDatabase;

    public function test_booking_bentrok_ditolak_server(): void
    {
        // Setup dasar
        $user = User::create([
            'name' => 'Pelanggan A',
            'email' => 'a@test.com',
            'password' => bcrypt('password'),
        ]);
        $user->assignRole('pelanggan');

        $customer = Customer::create([
            'user_id' => $user->id,
            'no_hp' => '0812',
            'total_kunjungan' => 0,
            'progres_kunjungan' => 0,
        ]);

        $layanan = Layanan::create([
            'nama' => 'Potong Rambut',
            'deskripsi' => null,
            'harga' => 25000,
            'durasi_menit' => 30,
            'aktif' => true,
        ]);

        $kapster = Kapster::create([
            'nama' => 'Edo',
            'spesialisasi' => null,
            'aktif' => true,
        ]);

        // Jadwal kerja hari ini aktif 10:00-21:00 (0=Minggu..6=Sabtu)
        JadwalKapster::create([
            'kapster_id' => $kapster->id,
            'hari' => now()->dayOfWeek,
            'jam_mulai' => '10:00:00',
            'jam_selesai' => '21:00:00',
            'aktif' => true,
        ]);

        $service = app(BookingService::class);
        $tanggal = now()->toDateString();

        // Booking pertama: berhasil
        $booking1 = $service->buatBooking($customer, $layanan, $kapster, $tanggal, '11:00:00');
        $this->assertDatabaseHas('bookings', ['id' => $booking1->id, 'status' => 'menunggu_konfirmasi']);

        // Booking kedua pada jam sama harus DITOLAK
        $ditolak = false;
        try {
            $service->buatBooking($customer, $layanan, $kapster, $tanggal, '11:00:00');
        } catch (\RuntimeException $e) {
            $ditolak = true;
        }
        $this->assertTrue($ditolak, 'Booking bentrok seharusnya ditolak server.');

        // Booking menimpa sebagian durasi (mulai sebelum booking1 selesai) juga ditolak
        $ditolak2 = false;
        try {
            $service->buatBooking($customer, $layanan, $kapster, $tanggal, '10:45:00');
        } catch (\RuntimeException $e) {
            $ditolak2 = true;
        }
        $this->assertTrue($ditolak2, 'Booking yang menimpa durasi booking lain harus ditolak.');

        // Tetap hanya ada 1 booking tersimpan
        $this->assertSame(1, Booking::count());
    }

    public function test_layanan_dan_kapster_inaktif_tidak_bisa_dibooking(): void
    {
        $user = User::create([
            'name' => 'Pelanggan Inaktif',
            'email' => 'inaktif@test.com',
            'password' => bcrypt('password'),
        ]);
        $user->assignRole('pelanggan');

        $customer = Customer::create([
            'user_id' => $user->id,
            'no_hp' => '0812',
            'total_kunjungan' => 0,
            'progres_kunjungan' => 0,
        ]);

        $layanan = Layanan::create([
            'nama' => 'Layanan Nonaktif',
            'harga' => 25000,
            'durasi_menit' => 30,
            'aktif' => false,
        ]);

        $kapster = Kapster::create([
            'nama' => 'Kapster Nonaktif',
            'spesialisasi' => null,
            'aktif' => false,
        ]);

        $service = app(BookingService::class);

        $this->expectException(\RuntimeException::class);
        $service->buatBooking(
            $customer,
            $layanan,
            $kapster,
            now()->toDateString(),
            '11:00:00'
        );
    }

    public function test_booking_tidak_bisa_ditandai_selesai_sebelum_dikonfirmasi(): void
    {
        $user = User::create([
            'name' => 'Pelanggan Status',
            'email' => 'status@test.com',
            'password' => bcrypt('password'),
        ]);
        $user->assignRole('pelanggan');

        $customer = Customer::create([
            'user_id' => $user->id,
            'no_hp' => '0812',
            'total_kunjungan' => 0,
            'progres_kunjungan' => 0,
        ]);

        $layanan = Layanan::create([
            'nama' => 'Potong Status',
            'harga' => 25000,
            'durasi_menit' => 30,
            'aktif' => true,
        ]);

        $kapster = Kapster::create([
            'nama' => 'Kapster Status',
            'aktif' => true,
        ]);

        JadwalKapster::create([
            'kapster_id' => $kapster->id,
            'hari' => now()->dayOfWeek,
            'jam_mulai' => '10:00:00',
            'jam_selesai' => '21:00:00',
            'aktif' => true,
        ]);

        $service = app(BookingService::class);
        $booking = $service->buatBooking(
            $customer,
            $layanan,
            $kapster,
            now()->toDateString(),
            '11:00:00'
        );

        $this->expectException(\RuntimeException::class);
        $service->tandaiSelesai($booking);
    }
}
