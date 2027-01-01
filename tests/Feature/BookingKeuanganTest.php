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

class BookingKeuanganTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dapat_menyimpan_transaksi_manual_dengan_kategori_yg_valid(): void
    {
        $admin = User::create([
            'name' => 'Admin Keuangan',
            'email' => 'admin-keuangan@test.com',
            'password' => bcrypt('password'),
        ]);
        $admin->assignRole('admin');

        $this->actingAs($admin)
            ->post(route('admin.keuangan.store'), [
                'tipe' => 'pengeluaran',
                'kategori' => 'Bahan & Produk',
                'keterangan' => 'Beli shampoo',
                'jumlah' => 150000,
                'tanggal' => now()->toDateString(),
            ])
            ->assertRedirect(route('admin.keuangan.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('keuangans', [
            'tipe' => 'pengeluaran',
            'kategori' => 'Bahan & Produk',
            'keterangan' => 'Beli shampoo',
            'jumlah' => 150000,
            'sumber' => 'manual',
        ]);
    }

    public function test_transaksi_manual_menolak_kategori_diluar_tipe(): void
    {
        $admin = User::create([
            'name' => 'Admin Keuangan',
            'email' => 'admin-keuangan-invalid@test.com',
            'password' => bcrypt('password'),
        ]);
        $admin->assignRole('admin');

        $this->actingAs($admin)
            ->from(route('admin.keuangan.index'))
            ->post(route('admin.keuangan.store'), [
                'tipe' => 'pemasukan',
                'kategori' => 'Sewa Tempat',
                'keterangan' => 'Kategori tidak sesuai',
                'jumlah' => 100000,
                'tanggal' => now()->toDateString(),
            ])
            ->assertRedirect(route('admin.keuangan.index'))
            ->assertSessionHasErrors('kategori');

        $this->assertSame(0, Keuangan::count());
    }

    public function test_reservasi_selesai_membuat_pemasukan_tepat_satu_kali(): void
    {
        // Setup dasar
        $user = User::create([
            'name' => 'Pelanggan B',
            'email' => 'b@test.com',
            'password' => bcrypt('password'),
        ]);
        $user->assignRole('pelanggan');

        $customer = Customer::create([
            'user_id' => $user->id,
            'no_hp' => '0813',
            'total_kunjungan' => 0,
            'progres_kunjungan' => 0,
        ]);

        $layanan = Layanan::create([
            'nama' => 'Cukur Jenggot',
            'harga' => 20000,
            'durasi_menit' => 30,
            'aktif' => true,
        ]);

        $kapster = Kapster::create(['nama' => 'Raka', 'aktif' => true]);

        JadwalKapster::create([
            'kapster_id' => $kapster->id,
            'hari' => now()->dayOfWeek,
            'jam_mulai' => '10:00:00',
            'jam_selesai' => '21:00:00',
            'aktif' => true,
        ]);

        $service = app(BookingService::class);

        $booking = $service->buatBooking($customer, $layanan, $kapster, now()->toDateString(), '13:00:00');
        $service->konfirmasi($booking);

        // Sebelum selesai: belum ada transaksi
        $this->assertSame(0, Keuangan::count());

        // Tandai selesai pertama kali → 1 pemasukan
        $service->tandaiSelesai($booking);

        $this->assertSame(1, Keuangan::count());
        $this->assertDatabaseHas('keuangans', [
            'tipe' => 'pemasukan',
            'kategori' => 'Layanan',
            'sumber' => 'reservasi',
            'booking_id' => $booking->id,
            'jumlah' => 20000,
        ]);

        // Panggil tandaiSelesai lagi (idempoten) → tetap 1 transaksi
        $service->tandaiSelesai($booking->fresh());

        $this->assertSame(1, Keuangan::where('booking_id', $booking->id)->count());
        $this->assertSame(1, Keuangan::count());
    }
}
