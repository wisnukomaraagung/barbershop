<?php

namespace Tests\Feature;

use App\Models\Keuangan;
use App\Models\LoyaltySetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LabaBersihTest extends TestCase
{
    use RefreshDatabase;

    public function test_laba_bersih_sama_dengan_pemasukan_dikurangi_pengeluaran(): void
    {
        LoyaltySetting::create(['kelipatan_kunjungan' => 5, 'persen_diskon' => 20]);

        // 2 pemasukan + 1 pengeluaran
        Keuangan::create([
            'tanggal' => now()->toDateString(),
            'tipe' => 'pemasukan',
            'kategori' => 'Layanan',
            'keterangan' => 'Reservasi #1',
            'jumlah' => 25000,
            'sumber' => 'reservasi',
            'booking_id' => null,
        ]);

        Keuangan::create([
            'tanggal' => now()->toDateString(),
            'tipe' => 'pemasukan',
            'kategori' => 'Penjualan Produk',
            'keterangan' => 'Jual pomade',
            'jumlah' => 35000,
            'sumber' => 'manual',
        ]);

        Keuangan::create([
            'tanggal' => now()->toDateString(),
            'tipe' => 'pengeluaran',
            'kategori' => 'Peralatan',
            'keterangan' => 'Beli gunting baru',
            'jumlah' => 15000,
            'sumber' => 'manual',
        ]);

        // Hitung seperti yang dilakukan KeuanganController / DashboardController
        $totalPemasukan = (int) Keuangan::where('tipe', 'pemasukan')->sum('jumlah');
        $totalPengeluaran = (int) Keuangan::where('tipe', 'pengeluaran')->sum('jumlah');
        $labaBersih = $totalPemasukan - $totalPengeluaran;

        // 25000 + 35000 - 15000 = 45000
        $this->assertEquals(60000, $totalPemasukan);
        $this->assertEquals(15000, $totalPengeluaran);
        $this->assertEquals(45000, $labaBersih);
    }
}
