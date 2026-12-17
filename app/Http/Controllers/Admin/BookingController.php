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
            ->orderBy('booking_date', 'desc')
            ->orderBy('booking_time', 'desc');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('date')) {
            $query->whereDate('booking_date', $request->date);
        }

        if ($request->filled('kapster_id')) {
            $query->where('kapster_id', $request->kapster_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('booking_code', 'ilike', "%{$search}%")
                    ->orWhereHas('customer.user', function ($sub) use ($search) {
                        $sub->where('name', 'ilike', "%{$search}%")
                            ->orWhere('email', 'ilike', "%{$search}%");
                    });
            });
        }

        $bookings = $query->paginate(15)->withQueryString();
        $kapsters = Kapster::where('is_active', true)->get();

        $statuses = ['Menunggu Konfirmasi', 'Terkonfirmasi', 'Selesai', 'Dibatalkan'];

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
            'status' => ['required', 'in:Menunggu Konfirmasi,Terkonfirmasi,Selesai,Dibatalkan'],
        ]);

        $newStatus = $request->status;

        if ($newStatus === 'Selesai') {
            $this->bookingService->markAsCompleted($booking, (int) auth()->id());

            return back()->with('success', "Booking {$booking->booking_code} berhasil diselesaikan. Pemasukan Rp ".number_format($booking->total_price, 0, ',', '.').' dan poin loyalty customer otomatis tercatat!');
        }

        $booking->status = $newStatus;
        $booking->save();

        return back()->with('success', "Status booking {$booking->booking_code} berhasil diubah menjadi: {$newStatus}.");
    }
}
