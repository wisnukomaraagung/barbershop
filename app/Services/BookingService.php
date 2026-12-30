<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Customer;
use App\Models\JadwalKapster;
use App\Models\Kapster;
use App\Models\Keuangan;
use App\Models\Layanan;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BookingService
{
    public function __construct(
        protected LoyaltyService $loyaltyService
    ) {}

    /**
     * Cek apakah rentang waktu bentrok dengan daftar booking aktif yang sudah dimuat.
     */
    private function hasSlotConflict(Collection $activeBookings, string $jamMulai, string $jamSelesai): bool
    {
        return $activeBookings->contains(
            fn (Booking $booking): bool => $booking->jam_mulai < $jamSelesai && $booking->jam_selesai > $jamMulai
        );
    }

    /**
     * Cek apakah kapster tersedia pada tanggal + rentang waktu tertentu.
     * Digunakan baik untuk validasi server-side maupun pengecekan tunggal.
     */
    public function isKapsterTersedia(
        int $kapsterId,
        string $tanggal,
        string $jamMulai,
        string $jamSelesai,
        ?int $ignoreBookingId = null
    ): bool {
        $carbonDate = Carbon::parse($tanggal);
        $hari = $carbonDate->dayOfWeek; // 0=Minggu ... 6=Sabtu

        // Cek jadwal kerja
        $jadwal = JadwalKapster::where('kapster_id', $kapsterId)
            ->where('hari', $hari)
            ->first();

        if (! $jadwal || ! $jadwal->aktif) {
            return false;
        }

        // Waktu slot harus dalam jam kerja kapster
        if ($jamMulai < $jadwal->jam_mulai || $jamSelesai > $jadwal->jam_selesai) {
            return false;
        }

        // Cek bentrok dengan booking aktif (Menunggu Konfirmasi & Terkonfirmasi memblokir slot)
        $query = Booking::where('kapster_id', $kapsterId)
            ->whereDate('tanggal', $carbonDate->toDateString())
            ->whereIn('status', ['menunggu_konfirmasi', 'terkonfirmasi'])
            ->where(function ($q) use ($jamMulai, $jamSelesai) {
                // Overlap: booking existing mulai sebelum slot selesai DAN selesai setelah slot mulai
                $q->where('jam_mulai', '<', $jamSelesai)
                    ->where('jam_selesai', '>', $jamMulai);
            });

        if ($ignoreBookingId) {
            $query->where('id', '!=', $ignoreBookingId);
        }

        return ! $query->exists();
    }

    /**
     * Buat array slot waktu (interval 30 menit) untuk kapster + layanan + tanggal.
     * Memuat jadwal dan booking aktif sekaligus (2 query) agar cepat.
     */
    public function getSlotTersedia(string $tanggal, int $durasiMenit, int $kapsterId): array
    {
        $carbonDate = Carbon::parse($tanggal);
        $hari = $carbonDate->dayOfWeek;

        $jadwal = JadwalKapster::where('kapster_id', $kapsterId)
            ->where('hari', $hari)
            ->first();

        if (! $jadwal || ! $jadwal->aktif) {
            return [];
        }

        $activeBookings = Booking::where('kapster_id', $kapsterId)
            ->whereDate('tanggal', $carbonDate->toDateString())
            ->whereIn('status', ['menunggu_konfirmasi', 'terkonfirmasi'])
            ->get(['jam_mulai', 'jam_selesai']);

        $isHariIni = $carbonDate->isToday();
        $sekarang = Carbon::now();
        $slots = [];
        $cursor = Carbon::parse($carbonDate->toDateString().' '.$jadwal->jam_mulai);
        $batasTutup = Carbon::parse($carbonDate->toDateString().' '.$jadwal->jam_selesai);

        while ($cursor->copy()->addMinutes($durasiMenit)->lte($batasTutup)) {
            $mulai = $cursor->format('H:i:s');
            $selesai = $cursor->copy()->addMinutes($durasiMenit)->format('H:i:s');
            $labelMulai = $cursor->format('H:i');

            // Jika hari ini dan waktu sudah lewat, tidak tersedia
            if ($isHariIni && $cursor->lte($sekarang)) {
                $slots[] = [
                    'jam_mulai' => $labelMulai,
                    'is_available' => false,
                    'alasan' => 'Waktu sudah lewat',
                ];
                $cursor->addMinutes(30);

                continue;
            }

            $tersedia = ! $this->hasSlotConflict($activeBookings, $mulai, $selesai);

            $slots[] = [
                'jam_mulai' => $labelMulai,
                'is_available' => $tersedia,
                'alasan' => $tersedia ? '' : 'Sudah dipesan / libur',
            ];

            $cursor->addMinutes(30);
        }

        return $slots;
    }

    /**
     * Generate kode booking unik dengan format EP-YYYYMMDD-XXXX
     * (tanggal reservasi + 4 digit acak). Cek keunikan di database.
     */
    public function generateKodeBooking(string $tanggal): string
    {
        $prefix = 'EP-'.Carbon::parse($tanggal)->format('Ymd').'-';

        do {
            $kode = $prefix.strtoupper(Str::random(4));
        } while (Booking::where('kode_booking', $kode)->exists());

        return $kode;
    }

    /**
     * Buat booking baru dengan validasi bentrok (dalam transaction + row lock).
     * Throws \RuntimeException jika slot sudah terisi.
     */
    public function buatBooking(
        Customer $customer,
        Layanan $layanan,
        Kapster $kapster,
        string $tanggal,
        string $jamMulai
    ): Booking {
        if (! $layanan->aktif) {
            throw new \RuntimeException('Layanan yang dipilih tidak aktif.');
        }

        if (! $kapster->aktif) {
            throw new \RuntimeException('Kapster yang dipilih tidak aktif.');
        }

        $tanggalMulai = Carbon::parse($tanggal.' '.$jamMulai);

        if ($tanggalMulai->lte(now())) {
            throw new \RuntimeException('Waktu booking sudah lewat. Pilih jam kunjungan yang masih tersedia.');
        }

        if ($tanggalMulai->toDateString() > Carbon::today()->addDays(30)->toDateString()) {
            throw new \RuntimeException('Booking hanya dapat dibuat maksimal 30 hari ke depan.');
        }

        $jamSelesai = Carbon::parse($tanggal.' '.$jamMulai)
            ->addMinutes($layanan->durasi_menit)
            ->format('H:i:s');

        $diskon = $this->loyaltyService->hitungDiskon($customer, $layanan->harga);

        return DB::transaction(function () use ($customer, $layanan, $kapster, $tanggal, $jamMulai, $jamSelesai, $diskon) {
            // Lock baris kapster untuk mencegah race condition
            Kapster::lockForUpdate()->find($kapster->id);

            // Validasi bentrok di server (dengan lock)
            if (! $this->isKapsterTersedia($kapster->id, $tanggal, $jamMulai, $jamSelesai)) {
                throw new \RuntimeException('Slot yang dipilih sudah tidak tersedia. Silakan pilih jam lain.');
            }

            return Booking::create([
                'kode_booking' => $this->generateKodeBooking($tanggal),
                'customer_id' => $customer->id,
                'kapster_id' => $kapster->id,
                'layanan_id' => $layanan->id,
                'tanggal' => $tanggal,
                'jam_mulai' => Carbon::parse($jamMulai)->format('H:i:s'),
                'jam_selesai' => $jamSelesai,
                'status' => 'menunggu_konfirmasi',
                'harga_awal' => $layanan->harga,
                'pakai_diskon' => $diskon['pakai_diskon'],
                'diskon_persen' => $diskon['diskon_persen'],
                'diskon_nominal' => $diskon['diskon_nominal'],
                'harga_akhir' => $diskon['harga_akhir'],
            ]);
        });
    }

    /**
     * Tandai booking sebagai Selesai:
     * - Buat transaksi pemasukan otomatis (satu kali, booking_id unik)
     * - Update loyalitas customer
     * Semua dalam satu database transaction.
     */
    public function tandaiSelesai(Booking $booking): void
    {
        DB::transaction(function () use ($booking) {
            $lockedBooking = Booking::lockForUpdate()->findOrFail($booking->id);

            if ($lockedBooking->status === 'selesai') {
                return;
            }

            if ($lockedBooking->status !== 'terkonfirmasi') {
                throw new \RuntimeException('Booking harus berstatus Terkonfirmasi sebelum ditandai selesai.');
            }

            // Update status booking
            $lockedBooking->update([
                'status' => 'selesai',
                'selesai_at' => now(),
            ]);

            // Buat pemasukan otomatis – booking_id memiliki unique constraint,
            // sehingga duplikat secara database pun tidak mungkin lolos.
            Keuangan::create([
                'tanggal' => $lockedBooking->tanggal,
                'tipe' => 'pemasukan',
                'kategori' => 'Layanan',
                'keterangan' => 'Reservasi #'.$lockedBooking->id.' – '.$lockedBooking->layanan->nama,
                'jumlah' => $lockedBooking->harga_akhir,
                'sumber' => 'reservasi',
                'booking_id' => $lockedBooking->id,
            ]);

            // Proses loyalitas customer
            $this->loyaltyService->prosesSelesai(
                $lockedBooking->customer,
                (bool) $lockedBooking->pakai_diskon
            );
        });
    }

    /**
     * Konfirmasi booking (menunggu_konfirmasi → terkonfirmasi).
     */
    public function konfirmasi(Booking $booking): void
    {
        if ($booking->status !== 'menunggu_konfirmasi') {
            return;
        }
        $booking->update([
            'status' => 'terkonfirmasi',
            'dikonfirmasi_at' => now(),
        ]);
    }

    /**
     * Batalkan booking (hanya menunggu_konfirmasi / terkonfirmasi).
     */
    public function batalkan(Booking $booking): void
    {
        if ($booking->isFinal()) {
            throw new \RuntimeException('Status '.$booking->label_status.' tidak dapat dibatalkan.');
        }
        $booking->update([
            'status' => 'dibatalkan',
            'dibatalkan_at' => now(),
        ]);
    }
}
