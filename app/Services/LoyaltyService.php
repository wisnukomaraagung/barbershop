<?php

namespace App\Services;

use App\Models\Customer;

class LoyaltyService
{
    /**
     * Hitung diskon untuk customer yang akan membooking.
     * Mengembalikan array dengan info harga.
     *
     * @return array{pakai_diskon: bool, diskon_persen: int, diskon_nominal: int, harga_akhir: int}
     */
    public function hitungDiskon(Customer $customer, int $hargaAwal): array
    {
        return [
            'pakai_diskon' => false,
            'diskon_persen' => 0,
            'diskon_nominal' => 0,
            'harga_akhir' => $hargaAwal,
        ];
    }

    /**
     * Proses loyalitas setelah reservasi ditandai Selesai.
     *
     * Setiap kunjungan selesai menambah satu cap loyalitas.
     */
    public function prosesSelesai(Customer $customer, bool $pakaiDiskon): void
    {
        $customer->total_kunjungan += 1;
        $customer->loyalty_stamps = min(8, (int) $customer->loyalty_stamps + 1);
        $customer->progres_kunjungan = 0;

        $customer->save();
    }

    /**
     * Info status loyalitas customer untuk ditampilkan di UI.
     */
    public function statusLoyalitas(Customer $customer): array
    {
        return [
            'eligible' => false,
            'loyalty_stamps' => (int) $customer->loyalty_stamps,
            'loyalty_claimed_milestones' => $customer->loyalty_claimed_milestones ?? [],
            'progres_kunjungan' => 0,
            'kelipatan' => 8,
            'persen_diskon' => 0,
            'total_kunjungan' => $customer->total_kunjungan,
            'sisa_kunjungan' => max(0, 8 - (int) $customer->loyalty_stamps),
        ];
    }
}
