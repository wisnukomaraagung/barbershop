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
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-sm font-semibold text-primary">Kartu Loyalitas 8 Cap</p>
                    <p class="mt-1 text-xs text-warmgray-600">Setiap selesai cukur, minta 1 cap ke kapster.</p>
                </div>
                <p class="text-sm font-bold text-accent">{{ $statusLoyalitas['loyalty_stamps'] }} / 8 cap</p>
            </div>
            <div class="mt-5 grid grid-cols-4 gap-2 sm:gap-3">
                @for($stamp = 1; $stamp <= 8; $stamp++)
                    @php
                        $filled = $stamp <= $statusLoyalitas['loyalty_stamps'];
                        $reward = in_array($stamp, [3, 6, 8], true);
                        $claimed = in_array($stamp, $statusLoyalitas['loyalty_claimed_milestones'], true);
                    @endphp
                    <div class="text-center">
                        <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full border-2 {{ $filled ? 'border-accent bg-accent text-white' : 'border-warmgray-300 bg-white text-primary' }} {{ $claimed ? 'ring-2 ring-green-500 ring-offset-2' : '' }}">
                            <span class="text-lg font-bold">{{ $stamp }}</span>
                        </div>
                        @if($reward)
                            <p class="mt-1 text-[9px] font-semibold {{ $claimed ? 'text-green-700' : 'text-accent' }}">
                                {{ $stamp === 3 ? 'Only 10K' : ($stamp === 6 ? 'Gratis cuci' : 'Gratis pangkas') }}
                            </p>
                        @endif
                    </div>
                @endfor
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
