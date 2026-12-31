<?php

use App\Http\Controllers\Admin\AdminProfileController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\CustomerController as AdminCustomerController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\KapsterController as AdminKapsterController;
use App\Http\Controllers\Admin\KeuanganController as AdminKeuanganController;
use App\Http\Controllers\Admin\LayananController as AdminLayananController;
use App\Http\Controllers\Customer\BookingController as CustomerBookingController;
use App\Http\Controllers\Customer\CustomerProfileController;
use App\Http\Controllers\LandingController;
use Illuminate\Support\Facades\Route;

// ── HALAMAN PUBLIK ───────────────────────────────────────────────────────────
Route::get('/', [LandingController::class, 'index'])->name('home');
Route::get('/layanan-harga', [LandingController::class, 'layanans'])->name('layanan.list');

// ── REDIRECT DASHBOARD ───────────────────────────────────────────────────────
Route::get('/dashboard', function () {
    if (auth()->check() && auth()->user()->hasRole('admin')) {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('customer.bookings.index');
})->middleware('auth')->name('dashboard');

// ── RUTE PELANGGAN ───────────────────────────────────────────────────────────
Route::middleware('auth')->prefix('pelanggan')->name('customer.')->group(function () {
    // Riwayat & detail booking
    Route::get('/riwayat-booking', [CustomerBookingController::class, 'index'])->name('bookings.index');
    Route::get('/riwayat-booking/{booking}', [CustomerBookingController::class, 'show'])->name('bookings.show');
    Route::get('/riwayat-booking/{booking}/bukti', [CustomerBookingController::class, 'bukti'])->name('bookings.bukti');
    Route::get('/riwayat-booking/{booking}/bukti/pdf', [CustomerBookingController::class, 'buktiPdf'])->name('bookings.bukti.pdf');
    Route::post('/riwayat-booking/{booking}/batal', [CustomerBookingController::class, 'cancel'])->name('bookings.cancel');

    // Booking baru
    Route::get('/booking-baru', [CustomerBookingController::class, 'create'])->name('booking.create');
    Route::post('/booking-baru', [CustomerBookingController::class, 'store'])->name('booking.store');

    // Endpoint JSON untuk slot tersedia (dipakai Alpine.js)
    Route::get('/api/slots', [CustomerBookingController::class, 'slots'])->name('booking.slots');

    // Profil
    Route::get('/profil', [CustomerProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profil', [CustomerProfileController::class, 'update'])->name('profile.update');
});

// ── RUTE ADMIN ───────────────────────────────────────────────────────────────
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Kelola Booking
    Route::get('/bookings', [AdminBookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/{booking}', [AdminBookingController::class, 'show'])->name('bookings.show');
    Route::patch('/bookings/{booking}/status', [AdminBookingController::class, 'updateStatus'])->name('bookings.status');

    // Kelola Layanan
    Route::resource('layanans', AdminLayananController::class)->except(['show']);

    // Kelola Kapster & Jadwal
    Route::resource('kapsters', AdminKapsterController::class)->except(['show']);
    Route::get('/kapsters/{kapster}/jadwal', [AdminKapsterController::class, 'editSchedule'])->name('kapsters.schedule');
    Route::put('/kapsters/{kapster}/jadwal', [AdminKapsterController::class, 'updateSchedule'])->name('kapsters.schedule.update');

    // Keuangan
    Route::get('/keuangan', [AdminKeuanganController::class, 'index'])->name('keuangan.index');
    Route::post('/keuangan', [AdminKeuanganController::class, 'store'])->name('keuangan.store');
    Route::delete('/keuangan/{keuangan}', [AdminKeuanganController::class, 'destroy'])->name('keuangan.destroy');
    Route::get('/keuangan/export/excel', [AdminKeuanganController::class, 'exportExcel'])->name('keuangan.excel');
    Route::get('/keuangan/export/pdf', [AdminKeuanganController::class, 'exportPdf'])->name('keuangan.pdf');

    // Kelola Pelanggan & Loyalitas
    Route::get('/pelanggan', [AdminCustomerController::class, 'index'])->name('customers.index');
    Route::get('/pelanggan/{customer}', [AdminCustomerController::class, 'show'])->name('customers.show');
    Route::post('/pelanggan/loyalitas', [AdminCustomerController::class, 'updateLoyaltySettings'])->name('customers.loyalty');
    Route::post('/pelanggan/{customer}/loyalitas/klaim', [AdminCustomerController::class, 'claimLoyaltyReward'])->name('customers.loyalty.claim');

    // Profil Admin
    Route::get('/profil', [AdminProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profil', [AdminProfileController::class, 'update'])->name('profile.update');
});

require __DIR__.'/auth.php';
