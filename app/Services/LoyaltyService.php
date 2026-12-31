<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\LoyaltySetting;

class LoyaltyService
{
    public function getSetting(): LoyaltySetting
    {
        return LoyaltySetting::getSetting();
    }

    /**
     * Hitung diskon untuk customer yang akan membooking.
     * Mengembalikan array dengan info harga.
     *
     * @return array{pakai_diskon: bool, diskon_persen: int, diskon_nominal: int, harga_akhir: int}
     */
    public function hitungDiskon(Customer $customer, int $hargaAwal): array
    {
        $setting = $this->getSetting();

        if ($customer->isEligibleDiskon()) {
            $persen = $setting->persen_diskon;
            $nominal = (int) round($hargaAwal * $persen / 100);
            $hargaAkhir = max(0, $hargaAwal - $nominal);

            return [
                'pakai_diskon' => true,
                'diskon_persen' => $persen,
                'diskon_nominal' => $nominal,
                'harga_akhir' => $hargaAkhir,
            ];
        }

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
     * Spesifikasi:
     * - total_kunjungan selalu +1
     * - Jika TIDAK memakai diskon: progres_kunjungan +1
     * - Jika memakai diskon: progres_kunjungan direset ke 0
     */
    public function prosesSelesai(Customer $customer, bool $pakaiDiskon): void
    {
        $customer->total_kunjungan += 1;
        $customer->loyalty_stamps = min(8, (int) $customer->loyalty_stamps + 1);

        if ($pakaiDiskon) {
            $customer->progres_kunjungan = 0;
        } else {
            $customer->progres_kunjungan += 1;
        }

        $customer->save();
    }

    /**
     * Info status loyalitas customer untuk ditampilkan di UI.
     */
    public function statusLoyalitas(Customer $customer): array
    {
        $setting = $this->getSetting();
        $kelipatan = max(1, $setting->kelipatan_kunjungan);
        $progres = $customer->progres_kunjungan;
        $eligible = $customer->isEligibleDiskon();

        return [
            'eligible' => $eligible,
            'progres_kunjungan' => $progres,
            'kelipatan' => $kelipatan,
            'persen_diskon' => $setting->persen_diskon,
            'total_kunjungan' => $customer->total_kunjungan,
            'sisa_kunjungan' => $eligible ? 0 : ($kelipatan - $progres),
        ];
    }
}
