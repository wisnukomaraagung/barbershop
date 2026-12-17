<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Customer;
use App\Models\Kapster;
use App\Models\Layanan;
use App\Services\BookingService;
use App\Services\LoyaltyService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function __construct(
        protected BookingService $bookingService,
        protected LoyaltyService $loyaltyService
    ) {}

    protected function getOrCreateCustomer(): Customer
    {
        $user = auth()->user();

        return Customer::firstOrCreate(
            ['user_id' => $user->id],
            [
                'phone' => null,
                'visit_count' => 0,
                'is_eligible_for_discount' => false,
            ]
        );
    }

    public function index(): View
    {
        $customer = $this->getOrCreateCustomer();
        $loyaltyStatus = $this->loyaltyService->getCustomerLoyaltyStatus($customer);

        $bookings = Booking::with(['kapster', 'layanan'])
            ->where('customer_id', $customer->id)
            ->orderBy('booking_date', 'desc')
            ->orderBy('booking_time', 'desc')
            ->paginate(10);

        return view('customer.bookings.index', compact('customer', 'loyaltyStatus', 'bookings'));
    }

    public function create(Request $request): View
    {
        $customer = $this->getOrCreateCustomer();
        $loyaltyStatus = $this->loyaltyService->getCustomerLoyaltyStatus($customer);

        $layanans = Layanan::where('is_active', true)->orderBy('price', 'asc')->get();
        $kapsters = Kapster::where('is_active', true)->get();

        $selectedLayananId = $request->query('layanan_id');

        return view('customer.bookings.create', compact('customer', 'loyaltyStatus', 'layanans', 'kapsters', 'selectedLayananId'));
    }

    public function checkSlots(Request $request): JsonResponse
    {
        $request->validate([
            'date' => ['required', 'date', 'after_or_equal:today'],
            'layanan_id' => ['required', 'exists:layanans,id'],
            'kapster_id' => ['nullable', 'exists:kapsters,id'],
        ]);

        $layanan = Layanan::findOrFail($request->layanan_id);
        $date = $request->date;
        $kapsterId = $request->kapster_id ? (int) $request->kapster_id : null;

        $slots = $this->bookingService->getAvailableSlots($date, $layanan->duration_minutes, $kapsterId);

        return response()->json([
            'success' => true,
            'slots' => $slots,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'layanan_id' => ['required', 'exists:layanans,id'],
            'kapster_id' => ['nullable', 'exists:kapsters,id'],
            'booking_date' => ['required', 'date', 'after_or_equal:today'],
            'booking_time' => ['required', 'date_format:H:i'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $customer = $this->getOrCreateCustomer();
        $layanan = Layanan::findOrFail($request->layanan_id);

        try {
            $booking = $this->bookingService->createBooking(
                customer: $customer,
                layanan: $layanan,
                date: $request->booking_date,
                startTime: $request->booking_time.':00',
                kapsterId: $request->kapster_id ? (int) $request->kapster_id : null,
                notes: $request->notes
            );

            $message = "Booking berhasil dibuat dengan kode {$booking->booking_code}!";
            if ($booking->discount_applied) {
                $message .= ' Selamat, diskon loyalty sebesar Rp '.number_format($booking->discount_amount, 0, ',', '.').' berhasil digunakan.';
            }

            return redirect()->route('customer.bookings.index')->with('success', $message);
        } catch (\InvalidArgumentException $e) {
            return back()->withInput()->withErrors(['booking_time' => $e->getMessage()]);
        }
    }

    public function cancel(Booking $booking): RedirectResponse
    {
        $customer = $this->getOrCreateCustomer();

        if ($booking->customer_id !== $customer->id) {
            abort(403);
        }

        if ($booking->status !== 'Menunggu Konfirmasi') {
            return back()->with('error', 'Hanya booking dengan status "Menunggu Konfirmasi" yang dapat dibatalkan.');
        }

        $booking->status = 'Dibatalkan';
        $booking->save();

        return redirect()->route('customer.bookings.index')->with('success', 'Booking berhasil dibatalkan.');
    }

    public function show(Booking $booking): View
    {
        $customer = $this->getOrCreateCustomer();

        if ($booking->customer_id !== $customer->id) {
            abort(403);
        }

        return view('customer.bookings.show', compact('booking'));
    }
}
