<x-customer-layout title="Bukti Booking - Vintage Blade Barbershop">
    <div class="py-12 max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <!-- Header -->
        <div class="flex items-center justify-between">
            <div>
                <a href="{{ route('customer.bookings.index') }}" class="text-xs font-semibold text-steel-600 hover:text-steel-700 flex items-center gap-1 mb-2">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                    Kembali
                </a>
                <h1 class="font-serif-vintage text-3xl font-bold text-slate-900">Bukti Booking</h1>
            </div>
            <button onclick="window.print()" class="p-2.5 bg-white border border-slate-200 hover:bg-steel-50 hover:border-steel-300 rounded-xl text-slate-600 hover:text-steel-700 transition-colors shadow-sm" title="Cetak Bukti">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" /></svg>
            </button>
        </div>

        <div class="bg-white border border-slate-200 rounded-3xl p-8 shadow-xl shadow-steel-900/5 relative overflow-hidden">
            <div class="absolute top-0 left-0 w-full h-2 bg-gradient-to-r from-steel-500 to-steel-700"></div>
            
            <div class="text-center mb-8">
                <h2 class="font-serif-vintage text-2xl font-bold text-steel-700">THE VINTAGE BLADE</h2>
                <p class="text-xs text-slate-400 tracking-widest mt-1">CLASSIC BARBERSHOP</p>
            </div>

            <div class="space-y-6">
                <div class="flex justify-between items-end border-b border-slate-200 pb-4">
                    <div>
                        <span class="text-[10px] text-slate-400 uppercase tracking-wider block mb-1">Kode Booking</span>
                        <span class="font-mono text-2xl font-bold text-slate-900">{{ $booking->booking_code }}</span>
                    </div>
                    <div class="text-right">
                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold {{ $booking->status_badge_class }}">
                            {{ $booking->status }}
                        </span>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <span class="text-[10px] text-slate-400 uppercase tracking-wider block mb-1">Tanggal</span>
                        <span class="text-sm font-semibold text-slate-900">{{ $booking->booking_date->isoFormat('dddd, D MMMM Y') }}</span>
                    </div>
                    <div>
                        <span class="text-[10px] text-slate-400 uppercase tracking-wider block mb-1">Jam</span>
                        <span class="text-sm font-semibold text-slate-900">{{ substr($booking->booking_time, 0, 5) }} - {{ substr($booking->end_time, 0, 5) }} WIB</span>
                    </div>
                    <div>
                        <span class="text-[10px] text-slate-400 uppercase tracking-wider block mb-1">Layanan</span>
                        <span class="text-sm font-semibold text-slate-900">{{ $booking->layanan->name }}</span>
                    </div>
                    <div>
                        <span class="text-[10px] text-slate-400 uppercase tracking-wider block mb-1">Kapster</span>
                        <span class="text-sm font-semibold text-slate-900">{{ $booking->kapster ? $booking->kapster->name : 'Siapa Saja' }}</span>
                    </div>
                    <div>
                        <span class="text-[10px] text-slate-400 uppercase tracking-wider block mb-1">Nama Customer</span>
                        <span class="text-sm font-semibold text-slate-900">{{ $booking->customer->user->name }}</span>
                    </div>
                    <div>
                        <span class="text-[10px] text-slate-400 uppercase tracking-wider block mb-1">Total Bayar</span>
                        <span class="text-lg font-bold text-steel-700">{{ $booking->formatted_total_price }}</span>
                        @if($booking->discount_applied)
                            <span class="text-[10px] text-emerald-600 font-semibold block mt-0.5">Termasuk Diskon Loyalty</span>
                        @endif
                    </div>
                </div>
                
                @if($booking->notes)
                <div class="pt-4 border-t border-slate-200">
                    <span class="text-[10px] text-slate-400 uppercase tracking-wider block mb-1">Catatan Tambahan</span>
                    <p class="text-sm text-slate-600">{{ $booking->notes }}</p>
                </div>
                @endif
            </div>
            
            <div class="mt-8 pt-6 border-t border-slate-100 bg-steel-50/70 border border-steel-100 rounded-xl p-4 text-center">
                <p class="text-xs text-slate-600 leading-relaxed">
                    Harap tunjukkan bukti booking ini kepada kasir saat Anda tiba di barbershop. <br>
                    <strong class="text-steel-700">Pembayaran dilakukan secara langsung (Tunai/QRIS/Debit) di kasir setelah pelayanan selesai.</strong>
                </p>
            </div>
        </div>
    </div>
</x-customer-layout>
