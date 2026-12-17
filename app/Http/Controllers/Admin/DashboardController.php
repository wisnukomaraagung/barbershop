<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Customer;
use App\Models\Kapster;
use App\Models\Keuangan;
use App\Models\Layanan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $today = Carbon::today();
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();

        // 1. Booking Stats
        $bookingsTodayCount = Booking::whereDate('booking_date', $today)->count();
        $pendingBookingsCount = Booking::where('status', 'Menunggu Konfirmasi')->count();
        $confirmedTodayCount = Booking::whereDate('booking_date', $today)->where('status', 'Terkonfirmasi')->count();
        $completedTodayCount = Booking::whereDate('booking_date', $today)->where('status', 'Selesai')->count();

        // 2. Financial Stats
        $incomeToday = (float) Keuangan::where('type', 'pemasukan')
            ->whereDate('transaction_date', $today)
            ->sum('amount');

        $incomeThisMonth = (float) Keuangan::where('type', 'pemasukan')
            ->whereBetween('transaction_date', [$startOfMonth->toDateString(), $endOfMonth->toDateString()])
            ->sum('amount');

        $expenseThisMonth = (float) Keuangan::where('type', 'pengeluaran')
            ->whereBetween('transaction_date', [$startOfMonth->toDateString(), $endOfMonth->toDateString()])
            ->sum('amount');

        $totalIncome = (float) Keuangan::where('type', 'pemasukan')->sum('amount');
        $totalExpense = (float) Keuangan::where('type', 'pengeluaran')->sum('amount');
        $currentCashBalance = $totalIncome - $totalExpense;

        // 3. Customer & Master Stats
        $totalCustomers = Customer::count();
        $eligibleDiscountsCount = Customer::where('is_eligible_for_discount', true)->count();
        $totalKapsters = Kapster::where('is_active', true)->count();
        $totalLayanans = Layanan::where('is_active', true)->count();

        // 4. Pending / Action-required Bookings
        $pendingBookings = Booking::with(['customer.user', 'kapster', 'layanan'])
            ->where('status', 'Menunggu Konfirmasi')
            ->orderBy('booking_date', 'asc')
            ->orderBy('booking_time', 'asc')
            ->take(5)
            ->get();

        // 5. Today's Bookings
        $todayBookings = Booking::with(['customer.user', 'kapster', 'layanan'])
            ->whereDate('booking_date', $today)
            ->orderBy('booking_time', 'asc')
            ->take(8)
            ->get();

        // 6. Recent Financial Transactions
        $recentTransactions = Keuangan::with('creator')
            ->orderBy('transaction_date', 'desc')
            ->orderBy('id', 'desc')
            ->take(6)
            ->get();

        return view('admin.dashboard', compact(
            'bookingsTodayCount',
            'pendingBookingsCount',
            'confirmedTodayCount',
            'completedTodayCount',
            'incomeToday',
            'incomeThisMonth',
            'expenseThisMonth',
            'currentCashBalance',
            'totalCustomers',
            'eligibleDiscountsCount',
            'totalKapsters',
            'totalLayanans',
            'pendingBookings',
            'todayBookings',
            'recentTransactions'
        ));
    }
}
