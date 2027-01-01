<?php

namespace App\Http\Controllers\Admin;

use App\Exports\KeuanganExport;
use App\Http\Controllers\Controller;
use App\Models\Keuangan;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;

class KeuanganController extends Controller
{
    // Kategori yang tersedia
    private array $kategoriPemasukan = ['Layanan', 'Penjualan Produk', 'Lainnya'];

    private array $kategoriPengeluaran = ['Peralatan', 'Bahan & Produk', 'Sewa Tempat', 'Operasional', 'Lainnya'];

    private function applyFilters(Builder $query, ?string $mulai, ?string $selesai, ?string $tipe, ?string $kategori): Builder
    {
        return $query
            ->when($mulai, fn (Builder $q) => $q->whereDate('tanggal', '>=', $mulai))
            ->when($selesai, fn (Builder $q) => $q->whereDate('tanggal', '<=', $selesai))
            ->when($tipe && in_array($tipe, ['pemasukan', 'pengeluaran'], true), fn (Builder $q) => $q->where('tipe', $tipe))
            ->when($kategori, fn (Builder $q) => $q->where('kategori', $kategori));
    }

    public function index(Request $request): View
    {
        $mulai = $request->query('mulai');
        $selesai = $request->query('selesai');
        $tipe = $request->query('tipe');
        $kategori = $request->query('kategori');

        $transaksi = $this->applyFilters(
            Keuangan::with('booking')->orderByDesc('tanggal')->orderByDesc('id'),
            $mulai,
            $selesai,
            $tipe,
            $kategori
        )->paginate(20)->withQueryString();

        // Total berdasarkan filter tanggal dan kategori aktif
        $baseQuery = $this->applyFilters(Keuangan::query(), $mulai, $selesai, null, $kategori);

        $totalPemasukan = (int) (clone $baseQuery)->where('tipe', 'pemasukan')->sum('jumlah');
        $totalPengeluaran = (int) (clone $baseQuery)->where('tipe', 'pengeluaran')->sum('jumlah');
        $labaBersih = $totalPemasukan - $totalPengeluaran;

        return view('admin.keuangan.index', [
            'transaksi' => $transaksi,
            'totalPemasukan' => $totalPemasukan,
            'totalPengeluaran' => $totalPengeluaran,
            'labaBersih' => $labaBersih,
            'kategoriPemasukan' => $this->kategoriPemasukan,
            'kategoriPengeluaran' => $this->kategoriPengeluaran,
            'mulai' => $mulai,
            'selesai' => $selesai,
            'tipe' => $tipe,
            'kategori' => $kategori,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $kategoriValid = $request->input('tipe') === 'pengeluaran'
            ? $this->kategoriPengeluaran
            : $this->kategoriPemasukan;

        $data = $request->validate([
            'tipe' => ['required', 'in:pemasukan,pengeluaran'],
            'kategori' => [
                'required',
                'string',
                'max:100',
                Rule::in($kategoriValid),
            ],
            'keterangan' => ['nullable', 'string', 'max:500'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'tanggal' => ['required', 'date'],
        ]);

        $data['sumber'] = 'manual';

        Keuangan::create($data);

        return redirect()->route('admin.keuangan.index')
            ->with('success', 'Transaksi manual berhasil dicatat.');
    }

    public function destroy(Keuangan $keuangan): RedirectResponse
    {
        if ($keuangan->isOtomatis()) {
            return back()->with('error', 'Transaksi otomatis dari reservasi tidak dapat dihapus.');
        }

        $keuangan->delete();

        return redirect()->route('admin.keuangan.index')
            ->with('success', 'Transaksi berhasil dihapus.');
    }

    public function exportExcel(Request $request)
    {
        $mulai = $request->query('mulai');
        $selesai = $request->query('selesai');
        $tipe = $request->query('tipe');
        $kategori = $request->query('kategori');

        return Excel::download(
            new KeuanganExport($mulai, $selesai, $tipe, $kategori),
            'laporan-keuangan-'.date('Ymd_His').'.xlsx'
        );
    }

    public function exportPdf(Request $request)
    {
        $mulai = $request->query('mulai');
        $selesai = $request->query('selesai');
        $tipe = $request->query('tipe');
        $kategori = $request->query('kategori');

        $transaksi = $this->applyFilters(
            Keuangan::with('booking')->orderBy('tanggal')->orderBy('id'),
            $mulai,
            $selesai,
            $tipe,
            $kategori
        )->get();

        $totalPemasukan = (int) $transaksi->where('tipe', 'pemasukan')->sum('jumlah');
        $totalPengeluaran = (int) $transaksi->where('tipe', 'pengeluaran')->sum('jumlah');
        $labaBersih = $totalPemasukan - $totalPengeluaran;

        $pdf = Pdf::loadView('admin.keuangan.pdf', [
            'transaksi' => $transaksi,
            'totalPemasukan' => $totalPemasukan,
            'totalPengeluaran' => $totalPengeluaran,
            'labaBersih' => $labaBersih,
            'mulai' => $mulai,
            'selesai' => $selesai,
            'tipe' => $tipe,
            'dibuatPada' => Carbon::now()->isoFormat('D MMMM Y, HH:mm'),
        ])->setPaper('a4', 'portrait');

        return $pdf->download('laporan-keuangan-'.date('Ymd_His').'.pdf');
    }
}
