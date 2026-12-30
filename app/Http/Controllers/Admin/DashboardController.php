<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Keuangan;
use Carbon\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $hari_ini = Carbon::today();
        $todayStr = $hari_ini->toDateString();
        $currentMonthKey = $hari_ini->format('Y-m');
        $awalEnamBulan = Carbon::now()->subMonths(5)->startOfMonth();
        $akhirBulan = Carbon::now()->endOfMonth();

        // ── Statistik booking ───────────────────────────────────────────────
        $bookingHariIni = Booking::whereDate('tanggal', $hari_ini)->count();
        $menungguKonfirmasi = Booking::where('status', 'menunggu_konfirmasi')->count();

        // ── Daftar booking hari ini ──────────────────────────────────────────
        $bookingsHariIni = Booking::with(['customer.user', 'kapster', 'layanan'])
            ->whereDate('tanggal', $hari_ini)
            ->orderBy('jam_mulai')
            ->get();

        // ── Satu query untuk ringkasan hari ini, bulan ini, & grafik 6 bulan ─
        $keuanganRows = Keuangan::whereBetween('tanggal', [
            $awalEnamBulan->toDateString(),
            $akhirBulan->toDateString(),
        ])->get(['tanggal', 'tipe', 'jumlah']);

        $pemasukanHariIni = 0;
        $pemasukanBulanIni = 0;
        $pengeluaranBulanIni = 0;
        $rekapBulanan = [];

        foreach ($keuanganRows as $row) {
            $tanggalStr = $row->tanggal->toDateString();
            $bulanKey = $row->tanggal->format('Y-m');
            $jumlah = (int) $row->jumlah;

            if (! isset($rekapBulanan[$bulanKey])) {
                $rekapBulanan[$bulanKey] = ['pemasukan' => 0, 'pengeluaran' => 0];
            }

            if ($row->tipe === 'pemasukan') {
                $rekapBulanan[$bulanKey]['pemasukan'] += $jumlah;
                if ($tanggalStr === $todayStr) {
                    $pemasukanHariIni += $jumlah;
                }
                if ($bulanKey === $currentMonthKey) {
                    $pemasukanBulanIni += $jumlah;
                }
            } elseif ($row->tipe === 'pengeluaran') {
                $rekapBulanan[$bulanKey]['pengeluaran'] += $jumlah;
                if ($bulanKey === $currentMonthKey) {
                    $pengeluaranBulanIni += $jumlah;
                }
            }
        }

        $labaBersihBulanIni = $pemasukanBulanIni - $pengeluaranBulanIni;

        $grafikData = [];
        for ($i = 5; $i >= 0; $i--) {
            $bulan = Carbon::now()->subMonths($i);
            $key = $bulan->format('Y-m');

            $grafikData[] = [
                'bulan' => $bulan->isoFormat('MMM Y'),
                'pemasukan' => $rekapBulanan[$key]['pemasukan'] ?? 0,
                'pengeluaran' => $rekapBulanan[$key]['pengeluaran'] ?? 0,
            ];
        }

        return view('admin.dashboard', compact(
            'bookingHariIni',
            'menungguKonfirmasi',
            'pemasukanHariIni',
            'pemasukanBulanIni',
            'pengeluaranBulanIni',
            'labaBersihBulanIni',
            'bookingsHariIni',
            'grafikData'
        ));
    }
}
