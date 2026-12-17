<?php

namespace App\Http\Controllers\Admin;

use App\Exports\KeuanganExport;
use App\Http\Controllers\Controller;
use App\Models\Keuangan;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;

class KeuanganController extends Controller
{
    public function index(Request $request): View
    {
        $query = Keuangan::with(['booking', 'creator'])->orderBy('transaction_date', 'desc')->orderBy('id', 'desc');

        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');
        $type = $request->query('type');
        $category = $request->query('category');

        if ($startDate) {
            $query->whereDate('transaction_date', '>=', $startDate);
        }
        if ($endDate) {
            $query->whereDate('transaction_date', '<=', $endDate);
        }
        if ($type && in_array($type, ['pemasukan', 'pengeluaran'])) {
            $query->where('type', $type);
        }
        if ($category) {
            $query->where('category', $category);
        }

        $transaksi = $query->paginate(15)->withQueryString();

        // Calculate Totals based on current filter
        $totalPemasukan = (float) Keuangan::query()
            ->where('type', 'pemasukan')
            ->when($startDate, fn ($q) => $q->whereDate('transaction_date', '>=', $startDate))
            ->when($endDate, fn ($q) => $q->whereDate('transaction_date', '<=', $endDate))
            ->sum('amount');

        $totalPengeluaran = (float) Keuangan::query()
            ->where('type', 'pengeluaran')
            ->when($startDate, fn ($q) => $q->whereDate('transaction_date', '>=', $startDate))
            ->when($endDate, fn ($q) => $q->whereDate('transaction_date', '<=', $endDate))
            ->sum('amount');

        // Overall Global Cash Balance
        $allIncome = (float) Keuangan::where('type', 'pemasukan')->sum('amount');
        $allExpense = (float) Keuangan::where('type', 'pengeluaran')->sum('amount');
        $saldoKasTerkini = $allIncome - $allExpense;

        $categories = [
            'pemasukan' => ['Booking Barbershop', 'Pemasukan Produk', 'Tips / Sponsorship', 'Pemasukan Lain'],
            'pengeluaran' => ['Beli Alat', 'Beli Produk & Bahan', 'Sewa Tempat', 'Gaji Kapster', 'Operasional', 'Pengeluaran Lain'],
        ];

        return view('admin.keuangan.index', compact(
            'transaksi',
            'totalPemasukan',
            'totalPengeluaran',
            'saldoKasTerkini',
            'categories',
            'startDate',
            'endDate',
            'type',
            'category'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'type' => ['required', 'in:pemasukan,pengeluaran'],
            'category' => ['required', 'string', 'max:100'],
            'amount' => ['required', 'numeric', 'min:1'],
            'transaction_date' => ['required', 'date'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $validated['created_by'] = auth()->id();

        Keuangan::create($validated);

        return redirect()->route('admin.keuangan.index')->with('success', 'Transaksi kas berhasil dicatat.');
    }

    public function destroy(Keuangan $keuangan): RedirectResponse
    {
        if ($keuangan->booking_id) {
            return back()->with('error', 'Transaksi ini terhubung ke booking resmi dan tidak bisa dihapus langsung.');
        }

        $keuangan->delete();

        return redirect()->route('admin.keuangan.index')->with('success', 'Transaksi berhasil dihapus.');
    }

    public function exportExcel(Request $request)
    {
        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');
        $type = $request->query('type');

        $fileName = 'laporan-keuangan-barbershop-'.date('Ymd_His').'.xlsx';

        return Excel::download(new KeuanganExport($startDate, $endDate, $type), $fileName);
    }

    public function exportPdf(Request $request)
    {
        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');
        $type = $request->query('type');

        $query = Keuangan::with(['booking', 'creator'])->orderBy('transaction_date', 'asc');

        if ($startDate) {
            $query->whereDate('transaction_date', '>=', $startDate);
        }
        if ($endDate) {
            $query->whereDate('transaction_date', '<=', $endDate);
        }
        if ($type && in_array($type, ['pemasukan', 'pengeluaran'])) {
            $query->where('type', $type);
        }

        $transaksi = $query->get();

        $totalPemasukan = $transaksi->where('type', 'pemasukan')->sum('amount');
        $totalPengeluaran = $transaksi->where('type', 'pengeluaran')->sum('amount');
        $net = $totalPemasukan - $totalPengeluaran;

        $pdf = Pdf::loadView('admin.keuangan.pdf', [
            'transaksi' => $transaksi,
            'totalPemasukan' => $totalPemasukan,
            'totalPengeluaran' => $totalPengeluaran,
            'net' => $net,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'type' => $type,
            'generatedAt' => Carbon::now()->isoFormat('D MMMM Y, HH:mm'),
        ]);

        return $pdf->download('laporan-keuangan-barbershop-'.date('Ymd_His').'.pdf');
    }
}
