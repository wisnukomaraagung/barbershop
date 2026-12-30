<?php

namespace Database\Seeders;

use App\Models\JadwalKapster;
use App\Models\Kapster;
use App\Models\Layanan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BarbershopCatalogSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            $services = [
                [
                    'nama' => 'Paket Spesial',
                    'deskripsi' => 'Pangkas rambut, cuci rambut, dan cukur jenggot.',
                    'harga' => 30000,
                    'durasi_menit' => 60,
                ],
                [
                    'nama' => 'Paket Biasa',
                    'deskripsi' => 'Pangkas rambut dan cuci rambut.',
                    'harga' => 27000,
                    'durasi_menit' => 30,
                ],
                [
                    'nama' => 'Pangkas Rambut',
                    'deskripsi' => 'Pangkas rambut.',
                    'harga' => 20000,
                    'durasi_menit' => 30,
                ],
            ];

            $legacyServiceNames = [
                'Paket Lengkap (Potong + Cukur)' => 'Paket Spesial',
                'Potong Rambut' => 'Pangkas Rambut',
            ];

            foreach ($legacyServiceNames as $legacyName => $serviceName) {
                $legacyService = Layanan::query()->where('nama', $legacyName)->first();

                if ($legacyService === null) {
                    continue;
                }

                $serviceExists = Layanan::query()->where('nama', $serviceName)->exists();

                if ($serviceExists) {
                    $legacyService->update(['aktif' => false]);

                    continue;
                }

                $legacyService->update(['nama' => $serviceName]);
            }

            Layanan::query()->where('nama', 'Cukur Jenggot')->update(['aktif' => false]);

            foreach ($services as $serviceData) {
                $service = Layanan::firstOrNew(['nama' => $serviceData['nama']]);
                $service->fill($serviceData + ['aktif' => true]);
                $service->save();
            }

            Layanan::query()
                ->where('aktif', true)
                ->whereNotIn('nama', array_column($services, 'nama'))
                ->update(['aktif' => false]);

            $legacyEdo = Kapster::query()->where('nama', 'Edo')->first();
            $mrEdoExists = Kapster::query()->where('nama', 'Mr. Edo')->exists();

            if ($legacyEdo !== null) {
                if ($mrEdoExists) {
                    $legacyEdo->update(['aktif' => false]);
                } else {
                    $legacyEdo->update(['nama' => 'Mr. Edo']);
                }
            }

            Kapster::query()->where('nama', 'Raka')->update(['aktif' => false]);

            $kapsterNames = ['Mr. Ntis', 'Mr. Tedy', 'Mr. Edo'];

            foreach ($kapsterNames as $kapsterName) {
                $kapster = Kapster::firstOrNew(['nama' => $kapsterName]);

                if (! $kapster->exists) {
                    $kapster->foto = null;
                    $kapster->spesialisasi = null;
                }

                $kapster->aktif = true;
                $kapster->save();

                if ($kapster->jadwalKapster()->exists()) {
                    continue;
                }

                for ($hari = 0; $hari <= 6; $hari++) {
                    JadwalKapster::updateOrCreate(
                        ['kapster_id' => $kapster->id, 'hari' => $hari],
                        [
                            'jam_mulai' => '10:00:00',
                            'jam_selesai' => '21:00:00',
                            'aktif' => $hari !== 0,
                        ]
                    );
                }
            }

            Kapster::query()
                ->where('aktif', true)
                ->whereNotIn('nama', $kapsterNames)
                ->update(['aktif' => false]);
        });
    }
}
