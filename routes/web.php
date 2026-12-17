<?php

use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\CustomerController as AdminCustomerController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\KapsterController as AdminKapsterController;
use App\Http\Controllers\Admin\KeuanganController as AdminKeuanganController;
use App\Http\Controllers\Admin\LayananController as AdminLayananController;
use App\Http\Controllers\Customer\BookingController as CustomerBookingController;
use App\Http\Controllers\Customer\CustomerProfileController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Public Landing & Services
Route::get('/', [LandingController::class, 'index'])->name('home');
Route::get('/layanan-harga', [LandingController::class, 'layanans'])->name('layanan.list');

// Central Dashboard Dispatcher
Route::get('/dashboard', function () {
    if (auth()->check() && auth()->user()->hasRole('admin')) {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('customer.bookings.index');
})->middleware(['auth'])->name('dashboard');

// Customer Routes
Route::middleware(['auth'])->prefix('customer')->name('customer.')->group(function () {
    // Booking
    Route::get('/booking', [CustomerBookingController::class, 'create'])->name('booking.create');
    Route::post('/booking', [CustomerBookingController::class, 'store'])->name('booking.store');
    Route::post('/booking/slots', [CustomerBookingController::class, 'checkSlots'])->name('booking.slots');

    // Riwayat Booking
    Route::get('/riwayat-booking', [CustomerBookingController::class, 'index'])->name('bookings.index');
    Route::get('/riwayat-booking/{booking}', [CustomerBookingController::class, 'show'])->name('bookings.show');
    Route::post('/riwayat-booking/{booking}/cancel', [CustomerBookingController::class, 'cancel'])->name('bookings.cancel');

    // Profil Saya
    Route::get('/profil', [CustomerProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profil', [CustomerProfileController::class, 'update'])->name('profile.update');
});

// Admin Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    // 1. Dashboard
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // 2. Kelola Booking
    Route::get('/bookings', [AdminBookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/{booking}', [AdminBookingController::class, 'show'])->name('bookings.show');
    Route::patch('/bookings/{booking}/status', [AdminBookingController::class, 'updateStatus'])->name('bookings.status');

    // 3. Kelola Layanan
    Route::resource('layanans', AdminLayananController::class)->except(['show']);

    // 4. Kelola Kapster & Jadwal
    Route::resource('kapsters', AdminKapsterController::class)->except(['show']);
    Route::get('/kapsters/{kapster}/schedule', [AdminKapsterController::class, 'editSchedule'])->name('kapsters.schedule');
    Route::put('/kapsters/{kapster}/schedule', [AdminKapsterController::class, 'updateSchedule'])->name('kapsters.schedule.update');

    // 5. Keuangan / Kas
    Route::get('/keuangan', [AdminKeuanganController::class, 'index'])->name('keuangan.index');
    Route::post('/keuangan', [AdminKeuanganController::class, 'store'])->name('keuangan.store');
    Route::delete('/keuangan/{keuangan}', [AdminKeuanganController::class, 'destroy'])->name('keuangan.destroy');
    Route::get('/keuangan/export/excel', [AdminKeuanganController::class, 'exportExcel'])->name('keuangan.excel');
    Route::get('/keuangan/export/pdf', [AdminKeuanganController::class, 'exportPdf'])->name('keuangan.pdf');

    // 6. Kelola Pelanggan & Loyalty
    Route::get('/customers', [AdminCustomerController::class, 'index'])->name('customers.index');
    Route::get('/customers/{customer}', [AdminCustomerController::class, 'show'])->name('customers.show');
    Route::post('/customers/loyalty-settings', [AdminCustomerController::class, 'updateLoyaltySettings'])->name('customers.loyalty');
});

// Breeze standard profile fallback
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
