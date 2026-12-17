<x-customer-layout title="Riwayat Booking Saya - Vintage Blade Barbershop">
    <div class="py-12 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-steel-600">Panel Pelanggan</span>
                <h1 class="font-serif-vintage text-3xl font-bold text-slate-900 mt-1">Riwayat Booking Saya</h1>
                <p class="text-sm text-slate-600">Pantau status reservasi dan akumulasi kunjungan loyalty Anda.</p>
            </div>
            <a href="{{ route('customer.booking.create') }}" class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-steel-500 hover:bg-steel-600 text-white font-bold text-sm shadow-lg shadow-steel-500/20 transition-all hover:scale-105 active:scale-95">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                Booking Baru
            </a>
        </div>

        <!-- Loyalty Progress Card -->
        <div class="rounded-3xl bg-gradient-to-r from-steel-600 via-steel-700 to-steel-800 text-white p-6 sm:p-8 shadow-xl shadow-steel-900/10 relative overflow-hidden">
            <div class="absolute -right-8 -bottom-8 w-48 h-48 bg-white/10 rounded-full blur-2xl pointer-events-none"></div>

            <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-center relative z-10">
                <div class="md:col-span-8 space-y-3">
                    <div class="flex items-center gap-2">
                        <span class="p-1.5 rounded-lg bg-white/15 text-white text-sm">🎖️</span>
                        <h2 class="font-serif-vintage text-lg font-bold text-white tracking-wide">VINTAGE REWARD PROGRAM</h2>
                        @if($loyaltyStatus['is_eligible'])
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-white text-steel-700 uppercase animate-pulse">
                                Diskon Aktif
                            </span>
                        @endif
                    </div>

                    @if($loyaltyStatus['is_eligible'])
                        <p class="text-sm text-steel-50 font-medium leading-relaxed">
                            🎉 <strong>Selamat! Anda berhak atas diskon {{ $loyaltyStatus['percentage'] }}%</strong> pada reservasi berikutnya. Diskon akan otomatis memotong total bayar saat Anda melakukan booking.
                        </p>
                    @else
                        <p class="text-sm text-steel-100 leading-relaxed">
                            Saat ini Anda telah menyelesaikan <strong class="text-white">{{ $loyaltyStatus['current_visits'] }}</strong> kunjungan.
                            Tersisa <strong class="text-white underline decoration-steel-300">{{ $loyaltyStatus['visits_needed'] }} kali kunjungan lagi</strong> untuk mendapatkan diskon sebesar <strong class="text-white">{{ $loyaltyStatus['percentage'] }}%</strong>!
                        </p>
                    @endif

                    <!-- Progress Bar -->
                    <div class="space-y-1.5 pt-2">
                        <div class="flex justify-between text-xs text-steel-100">
                            <span>Progress Kunjungan: {{ $loyaltyStatus['current_visits'] }} / {{ $loyaltyStatus['interval'] }}</span>
                            <span>{{ $loyaltyStatus['progress_percentage'] }}%</span>
                        </div>
                        <div class="w-full bg-steel-900/40 rounded-full h-3 overflow-hidden p-0.5">
                            <div class="bg-white h-2 rounded-full transition-all duration-500" style="width: {{ $loyaltyStatus['progress_percentage'] }}%"></div>
                        </div>
                    </div>
                </div>

                <div class="md:col-span-4 flex flex-col items-center justify-center p-4 rounded-2xl bg-white/10 border border-white/20 backdrop-blur-sm text-center">
                    <span class="text-xs text-steel-100 uppercase tracking-wider font-semibold">Total Kunjungan</span>
                    <span class="font-serif-vintage text-4xl font-bold text-white mt-1">{{ $customer->visit_count }}</span>
                    <span class="text-[11px] text-steel-200 mt-1">Selesai Cukur</span>
                </div>
            </div>
        </div>

        <!-- Payment Info Banner -->
        <div class="rounded-2xl bg-steel-50 border border-steel-200 p-4 flex items-start sm:items-center gap-3">
            <span class="text-steel-600 text-lg">💡</span>
            <div class="text-sm">
                <span class="text-steel-700 font-bold block sm:inline">Informasi Pembayaran: </span>
                <span class="text-slate-600">Pembayaran layanan dilakukan secara langsung (Tunai/QRIS/Debit) di kasir barbershop setelah pangkas rambut selesai. Tunjukkan <strong class="text-slate-900">Bukti Booking</strong> saat kedatangan.</span>
            </div>
        </div>

        <!-- Bookings List Table -->
        <div class="bg-white border border-slate-200 rounded-3xl overflow-hidden shadow-sm">
            <div class="p-6 border-b border-slate-200 flex items-center justify-between">
                <h2 class="font-serif-vintage text-lg font-bold text-slate-900">Daftar Riwayat Reservasi</h2>
                <span class="text-xs text-slate-500">Total: {{ $bookings->total() }} Booking</span>
            </div>

            @if($bookings->isEmpty())
                <div class="p-12 text-center space-y-4">
                    <div class="w-16 h-16 mx-auto rounded-full bg-steel-50 text-steel-600 border border-steel-100 flex items-center justify-center text-2xl">
                        ✂
                    </div>
                    <h3 class="text-base font-bold text-slate-900">Belum Ada Riwayat Booking</h3>
                    <p class="text-sm text-slate-500 max-w-sm mx-auto">
                        Anda belum pernah melakukan booking jadwal pangkas rambut di The Vintage Blade.
                    </p>
                    <a href="{{ route('customer.booking.create') }}" class="inline-block px-6 py-2.5 rounded-xl bg-steel-500 text-white text-xs font-bold hover:bg-steel-600 transition-colors">
                        Booking Pertama Anda Sekarang
                    </a>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-slate-600">
                        <thead class="bg-slate-50 text-xs text-slate-500 uppercase tracking-wider border-b border-slate-200">
                            <tr>
                                <th class="py-4 px-6">Kode Booking</th>
                                <th class="py-4 px-6">Layanan</th>
                                <th class="py-4 px-6">Kapster</th>
                                <th class="py-4 px-6">Tanggal & Jam</th>
                                <th class="py-4 px-6">Total Bayar</th>
                                <th class="py-4 px-6">Status</th>
                                <th class="py-4 px-6 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($bookings as $booking)
                                <tr class="hover:bg-steel-50/40 transition-colors">
                                    <td class="py-4 px-6 font-mono text-xs font-bold text-steel-600">
                                        {{ $booking->booking_code }}
                                    </td>
                                    <td class="py-4 px-6">
                                        <span class="font-semibold text-slate-900 block">{{ $booking->layanan->name }}</span>
                                        <span class="text-xs text-slate-500">⏱ {{ $booking->layanan->duration_minutes }} Menit</span>
                                    </td>
                                    <td class="py-4 px-6">
                                        @if($booking->kapster)
                                            <span class="text-slate-700 font-medium">{{ $booking->kapster->name }}</span>
                                        @else
                                            <span class="text-slate-400 italic">Siapa Saja</span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-6">
                                        <span class="text-slate-900 font-medium block">{{ $booking->booking_date->isoFormat('D MMM Y') }}</span>
                                        <span class="text-xs text-slate-500">{{ substr($booking->booking_time, 0, 5) }} - {{ substr($booking->end_time, 0, 5) }} WIB</span>
                                    </td>
                                    <td class="py-4 px-6">
                                        <span class="font-bold text-steel-700 block">{{ $booking->formatted_total_price }}</span>
                                        @if($booking->discount_applied)
                                            <span class="text-[10px] text-emerald-600 font-semibold flex items-center gap-1">
                                                🎁 Diskon Loyalty Dipakai
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-6">
                                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold {{ $booking->status_badge_class }}">
                                            {{ $booking->status }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-6 text-right">
                                        <div class="flex items-center justify-end gap-3">
                                            <a href="{{ route('customer.bookings.show', $booking) }}" class="text-xs text-steel-600 hover:text-steel-700 font-semibold hover:underline">
                                                Lihat Bukti
                                            </a>
                                            @if($booking->status === 'Menunggu Konfirmasi')
                                                <form method="POST" action="{{ route('customer.bookings.cancel', $booking) }}" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan booking ini?')">
                                                    @csrf
                                                    <button type="submit" class="text-xs text-rose-600 hover:text-rose-700 font-semibold hover:underline">
                                                        Batalkan
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="p-6 border-t border-slate-200">
                    {{ $bookings->links() }}
                </div>
            @endif
        </div>
    </div>
</x-customer-layout>
