<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Kapster;
use App\Services\BookingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function __construct(
        protected BookingService $bookingService
    ) {}

    public function index(Request $request): View
    {
        $query = Booking::with(['customer.user', 'kapster', 'layanan'])
            ->orderByDesc('tanggal')
            ->orderByDesc('jam_mulai');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal', $request->tanggal);
        }

        if ($request->filled('kapster_id')) {
            $query->where('kapster_id', $request->kapster_id);
        }

        if ($request->filled('search')) {
            $cari = strtolower(trim($request->search));

            // Pencarian berdasarkan kode booking, nama pelanggan, atau no HP
            $query->where(function ($q) use ($cari) {
                $q->whereRaw('lower(kode_booking) like ?', ["%{$cari}%"])
                    ->orWhereHas('customer.user', fn ($u) => $u
                        ->whereRaw('lower(name) like ?', ["%{$cari}%"])
                        ->orWhereRaw('lower(email) like ?', ["%{$cari}%"])
                    )
                    ->orWhereHas('customer', fn ($c) => $c
                        ->whereRaw('lower(no_hp) like ?', ["%{$cari}%"])
                    );
            });
        }

        $bookings = $query->paginate(15)->withQueryString();
        $kapsters = Kapster::where('aktif', true)->get();
        $statuses = [
            'menunggu_konfirmasi' => 'Menunggu Konfirmasi',
            'terkonfirmasi' => 'Terkonfirmasi',
            'selesai' => 'Selesai',
            'dibatalkan' => 'Dibatalkan',
        ];

        return view('admin.bookings.index', compact('bookings', 'kapsters', 'statuses'));
    }

    public function show(Booking $booking): View
    {
        $booking->load(['customer.user', 'kapster', 'layanan', 'keuangan']);

        return view('admin.bookings.show', compact('booking'));
    }

    public function updateStatus(Request $request, Booking $booking): RedirectResponse
    {
        $request->validate([
            'aksi' => ['required', 'in:konfirmasi,selesai,batalkan'],
        ]);

        $allowed = match ($request->aksi) {
            'konfirmasi' => $booking->status === 'menunggu_konfirmasi',
            'selesai' => $booking->status === 'terkonfirmasi',
            'batalkan' => in_array($booking->status, ['menunggu_konfirmasi', 'terkonfirmasi'], true),
        };

        if (! $allowed) {
            return back()->with('error', 'Aksi tidak sesuai dengan status booking saat ini.');
        }

        try {
            match ($request->aksi) {
                'konfirmasi' => $this->bookingService->konfirmasi($booking),
                'selesai' => $this->bookingService->tandaiSelesai($booking),
                'batalkan' => $this->bookingService->batalkan($booking),
            };
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        $pesan = match ($request->aksi) {
            'konfirmasi' => "Booking {$booking->kode_booking} berhasil dikonfirmasi.",
            'selesai' => "Booking {$booking->kode_booking} ditandai Selesai. Pemasukan Rp ".number_format($booking->harga_akhir, 0, ',', '.').' otomatis tercatat.',
            'batalkan' => "Booking {$booking->kode_booking} berhasil dibatalkan.",
        };

        return back()->with('success', $pesan);
    }
}
