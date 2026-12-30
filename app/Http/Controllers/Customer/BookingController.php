<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Customer;
use App\Models\Kapster;
use App\Models\Layanan;
use App\Services\BookingService;
use App\Services\LoyaltyService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function __construct(
        protected BookingService $bookingService,
        protected LoyaltyService $loyaltyService
    ) {}

    private function getCustomer(): Customer
    {
        $user = auth()->user();

        return Customer::firstOrCreate(
            ['user_id' => $user->id],
            ['no_hp' => null, 'total_kunjungan' => 0, 'progres_kunjungan' => 0]
        );
    }

    public function index(): View
    {
        $customer = $this->getCustomer();
        $statusLoyalitas = $this->loyaltyService->statusLoyalitas($customer);

        $bookings = Booking::with(['kapster', 'layanan'])
            ->where('customer_id', $customer->id)
            ->orderByDesc('tanggal')
            ->orderByDesc('jam_mulai')
            ->paginate(10);

        return view('customer.bookings.index', compact('customer', 'statusLoyalitas', 'bookings'));
    }

    public function create(Request $request): View
    {
        $customer = $this->getCustomer();
        $statusLoyalitas = $this->loyaltyService->statusLoyalitas($customer);
        $layanans = Layanan::where('aktif', true)->orderBy('harga')->get();
        $kapsters = Kapster::where('aktif', true)->get();
        $selectedLayananId = $request->query('layanan_id');

        // Batas maksimum booking 30 hari ke depan
        $maxTanggal = Carbon::today()->addDays(30)->format('Y-m-d');
        $minTanggal = Carbon::today()->format('Y-m-d');

        return view('customer.bookings.create', compact(
            'customer', 'statusLoyalitas', 'layanans', 'kapsters',
            'selectedLayananId', 'maxTanggal', 'minTanggal'
        ));
    }

    /**
     * Endpoint JSON: kembalikan slot tersedia untuk AJAX/Alpine fetch
     */
    public function slots(Request $request): JsonResponse
    {
        $request->validate([
            'tanggal' => ['required', 'date', 'after_or_equal:today', 'before_or_equal:'.Carbon::today()->addDays(30)->format('Y-m-d')],
            'layanan_id' => ['required', 'integer', Rule::exists('layanans', 'id')->where('aktif', true)],
            'kapster_id' => ['required', 'integer', Rule::exists('kapsters', 'id')->where('aktif', true)],
        ]);

        $layanan = Layanan::findOrFail($request->layanan_id);
        $slots = $this->bookingService->getSlotTersedia(
            $request->tanggal,
            $layanan->durasi_menit,
            (int) $request->kapster_id
        );

        return response()->json(['slots' => $slots]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'layanan_id' => ['required', 'integer', Rule::exists('layanans', 'id')->where('aktif', true)],
            'kapster_id' => ['required', 'integer', Rule::exists('kapsters', 'id')->where('aktif', true)],
            'tanggal' => ['required', 'date', 'after_or_equal:today', 'before_or_equal:'.Carbon::today()->addDays(30)->format('Y-m-d')],
            'jam_mulai' => ['required', 'date_format:H:i'],
        ]);

        $customer = $this->getCustomer();
        $layanan = Layanan::findOrFail($request->layanan_id);
        $kapster = Kapster::findOrFail($request->kapster_id);
        $mulai = Carbon::parse($request->tanggal.' '.$request->jam_mulai);

        if ($mulai->lte(now())) {
            return back()->withInput()->withErrors([
                'jam_mulai' => 'Waktu booking sudah lewat. Pilih jam kunjungan yang masih tersedia.',
            ]);
        }

        try {
            $booking = $this->bookingService->buatBooking(
                customer: $customer,
                layanan: $layanan,
                kapster: $kapster,
                tanggal: $request->tanggal,
                jamMulai: $request->jam_mulai.':00'
            );

            $pesan = "Booking {$booking->kode_booking} berhasil dibuat!";
            if ($booking->pakai_diskon) {
                $pesan .= ' Diskon loyalitas '.number_format($booking->diskon_persen, 0).'% (Rp '.number_format($booking->diskon_nominal, 0, ',', '.').') berhasil diterapkan.';
            }

            return redirect()->route('customer.bookings.index')->with('success', $pesan);
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function show(Booking $booking): View
    {
        $customer = $this->getCustomer();

        if ($booking->customer_id !== $customer->id) {
            abort(403);
        }

        $booking->load(['kapster', 'layanan']);

        return view('customer.bookings.show', compact('booking'));
    }

    /**
     * Halaman Bukti Reservasi (hanya pemilik booking, status aktif/selesai).
     */
    public function bukti(Booking $booking): View|RedirectResponse
    {
        $customer = $this->getCustomer();

        if ($booking->customer_id !== $customer->id) {
            abort(403);
        }

        if (! $booking->bisaLihatBukti()) {
            return redirect()->route('customer.bookings.index')
                ->with('error', 'Bukti reservasi hanya tersedia untuk booking yang berstatus Menunggu Konfirmasi, Terkonfirmasi, atau Selesai.');
        }

        $booking->load(['kapster', 'layanan', 'customer.user']);

        return view('customer.bookings.bukti', compact('booking'));
    }

    /**
     * Unduh Bukti Reservasi dalam bentuk PDF (A4, hemat tinta).
     */
    public function buktiPdf(Booking $booking)
    {
        $customer = $this->getCustomer();

        if ($booking->customer_id !== $customer->id) {
            abort(403);
        }

        if (! $booking->bisaLihatBukti()) {
            return redirect()->route('customer.bookings.index')
                ->with('error', 'Bukti reservasi hanya tersedia untuk booking yang berstatus Menunggu Konfirmasi, Terkonfirmasi, atau Selesai.');
        }

        $booking->load(['kapster', 'layanan', 'customer.user']);

        $pdf = Pdf::loadView('customer.bookings.bukti-pdf', compact('booking'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('bukti-reservasi-'.$booking->kode_booking.'.pdf');
    }

    public function cancel(Booking $booking): RedirectResponse
    {
        $customer = $this->getCustomer();

        if ($booking->customer_id !== $customer->id) {
            abort(403);
        }

        if (! $booking->bisaDibatalkanPelanggan()) {
            return back()->with('error', 'Booking dengan status '.$booking->label_status.' tidak dapat dibatalkan.');
        }

        $this->bookingService->batalkan($booking);

        return redirect()->route('customer.bookings.index')
            ->with('success', 'Booking berhasil dibatalkan.');
    }
}
