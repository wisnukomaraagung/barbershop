<x-customer-layout title="Riwayat Booking Saya">

<section class="py-8 sm:py-12">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-8">
            <div>
                <h1 class="text-2xl font-bold text-primary">Riwayat Booking Saya</h1>
                <p class="text-sm text-warmgray-600 mt-1">Semua reservasi Anda beserta statusnya.</p>
            </div>
            <a href="{{ route('customer.booking.create') }}"
               class="px-5 py-2.5 rounded-xl bg-accent hover:bg-accent-hover text-white font-bold text-sm transition-colors whitespace-nowrap">
                + Booking Baru
            </a>
        </div>

        {{-- Kartu loyalitas --}}
        <div class="card p-5 mb-8">
            <div class="flex flex-col sm:flex-row sm:items-center gap-4">
                <div class="flex-1">
                    <div class="flex items-center justify-between mb-1.5">
                        <p class="text-sm font-semibold text-primary">Progres Menuju Diskon</p>
                        <p class="text-xs font-medium text-warmgray-600">
                            {{ $statusLoyalitas['progres_kunjungan'] }} dari {{ $statusLoyalitas['kelipatan'] }} kunjungan
                        </p>
                    </div>
                    <div class="h-2.5 bg-warmgray-200 rounded-full overflow-hidden">
                        @php
                            $persen = min(100, (int) round($statusLoyalitas['progres_kunjungan'] / max(1, $statusLoyalitas['kelipatan']) * 100));
                        @endphp
                        <div class="h-full bg-accent rounded-full transition-all" style="width: {{ $persen }}%"></div>
                    </div>
                    <p class="text-xs text-warmgray-500 mt-1.5">
                        Total kunjungan selesai: {{ $statusLoyalitas['total_kunjungan'] }} &middot;
                        Diskon {{ $statusLoyalitas['persen_diskon'] }}% setiap {{ $statusLoyalitas['kelipatan'] }} kunjungan.
                    </p>
                </div>
                <div class="flex-shrink-0">
                    @if($statusLoyalitas['eligible'])
                        <span class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-green-100 border border-green-300 text-green-800 text-xs font-bold">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            Anda berhak diskon {{ $statusLoyalitas['persen_diskon'] }}%
                        </span>
                    @else
                        <span class="inline-block px-3 py-2 rounded-xl bg-warmgray-100 border border-warmgray-200 text-warmgray-600 text-xs font-semibold">
                            Sisa {{ $statusLoyalitas['sisa_kunjungan'] }} kunjungan lagi
                        </span>
                    @endif
                </div>
            </div>
        </div>

        {{-- Daftar booking --}}
        @if($bookings->isEmpty())
            <div class="card p-10 text-center">
                <p class="text-warmgray-600 text-sm mb-4">Anda belum memiliki reservasi.</p>
                <a href="{{ route('customer.booking.create') }}"
                   class="inline-block px-6 py-3 rounded-xl bg-primary hover:bg-primary-dark text-white font-semibold text-sm transition-colors">
                    Buat Booking Pertama
                </a>
            </div>
        @else
            <div class="space-y-3">
                @foreach($bookings as $booking)
                    <div class="card p-4 sm:p-5">
                        <div class="flex flex-col sm:flex-row sm:items-center gap-4">
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <span class="font-mono text-xs font-bold text-primary bg-warmgray-100 border border-warmgray-200 px-1.5 py-0.5 rounded">{{ $booking->kode_booking }}</span>
                                    <span class="text-primary font-bold text-sm">{{ $booking->tanggal->format('d/m/Y') }}</span>
                                    <span class="text-warmgray-500 text-sm">&middot; {{ substr($booking->jam_mulai, 0, 5) }}–{{ substr($booking->jam_selesai, 0, 5) }}</span>
                                    <span class="{{ $booking->badge_class }}">{{ $booking->label_status }}</span>
                                </div>
                                <p class="text-sm text-warmgray-700 mt-1.5">
                                    <span class="font-medium">{{ $booking->layanan->nama }}</span>
                                    bersama Kapster <span class="font-medium">{{ $booking->kapster->nama }}</span>
                                </p>
                                <p class="text-sm mt-1">
                                    @if($booking->pakai_diskon)
                                        <span class="text-warmgray-400 line-through">{{ $booking->harga_awal_format }}</span>
                                        <span class="font-bold text-accent ml-1.5">{{ $booking->harga_akhir_format }}</span>
                                        <span class="text-xs text-green-700 ml-1">(diskon {{ rtrim(rtrim(number_format($booking->diskon_persen, 2), '0'), '.') }}%)</span>
                                    @else
                                        <span class="font-bold text-primary">{{ $booking->harga_akhir_format }}</span>
                                    @endif
                                </p>
                            </div>
                            <div class="flex items-center gap-2 flex-shrink-0">
                                @if($booking->bisaLihatBukti())
                                    <a href="{{ route('customer.bookings.bukti', $booking) }}"
                                       class="px-4 py-2 rounded-lg bg-primary hover:bg-primary-dark text-white text-xs font-bold transition-colors">
                                        Bukti
                                    </a>
                                @endif
                                <a href="{{ route('customer.bookings.show', $booking) }}"
                                   class="px-4 py-2 rounded-lg bg-white border border-warmgray-200 text-warmgray-600 hover:bg-warmgray-50 text-xs font-semibold transition-colors">
                                    Detail
                                </a>
                                @if($booking->bisaDibatalkanPelanggan())
                                    <form method="POST" action="{{ route('customer.bookings.cancel', $booking) }}"
                                          onsubmit="return confirm('Yakin ingin membatalkan booking ini?');">
                                        @csrf
                                        <button type="submit"
                                                class="px-4 py-2 rounded-lg bg-red-50 border border-red-200 text-red-600 hover:bg-red-100 text-xs font-semibold transition-colors">
                                            Batalkan
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-6">{{ $bookings->links() }}</div>
        @endif
    </div>
</section>

</x-customer-layout>
