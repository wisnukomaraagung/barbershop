<x-customer-layout title="Detail Booking">

<section class="py-8 sm:py-12">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

        <a href="{{ route('customer.bookings.index') }}" class="text-sm text-warmgray-600 hover:text-primary mb-6 inline-block">&larr; Kembali ke riwayat</a>

        <div class="card p-6 sm:p-8">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
                <div class="flex items-center gap-3 flex-wrap">
                    <h1 class="text-xl font-bold text-primary">Booking {{ $booking->kode_booking }}</h1>
                    <span class="{{ $booking->badge_class }}">{{ $booking->label_status }}</span>
                </div>
                @if($booking->bisaLihatBukti())
                    <div class="flex flex-wrap gap-2">
                        <a href="{{ route('customer.bookings.bukti', $booking) }}"
                           class="px-4 py-2 rounded-lg bg-primary hover:bg-primary-dark text-white text-xs font-bold transition-colors">Lihat Bukti Reservasi</a>
                        <a href="{{ route('customer.bookings.bukti.pdf', $booking) }}"
                           class="px-4 py-2 rounded-lg bg-red-600 hover:bg-red-700 text-white text-xs font-bold transition-colors">Unduh PDF</a>
                    </div>
                @endif
            </div>

            <dl class="space-y-3 text-sm">
                <div class="flex justify-between gap-4 py-2 border-b border-warmgray-100">
                    <dt class="text-warmgray-600">Tanggal</dt>
                    <dd class="font-medium text-primary">{{ $booking->tanggal->translatedFormat('l, d F Y') }}</dd>
                </div>
                <div class="flex justify-between gap-4 py-2 border-b border-warmgray-100">
                    <dt class="text-warmgray-600">Jam</dt>
                    <dd class="font-medium text-primary">{{ substr($booking->jam_mulai, 0, 5) }} – {{ substr($booking->jam_selesai, 0, 5) }} WIB</dd>
                </div>
                <div class="flex justify-between gap-4 py-2 border-b border-warmgray-100">
                    <dt class="text-warmgray-600">Layanan</dt>
                    <dd class="font-medium text-primary">{{ $booking->layanan->nama }}</dd>
                </div>
                <div class="flex justify-between gap-4 py-2 border-b border-warmgray-100">
                    <dt class="text-warmgray-600">Durasi</dt>
                    <dd class="font-medium text-primary">{{ $booking->layanan->durasi_menit }} menit</dd>
                </div>
                <div class="flex justify-between gap-4 py-2 border-b border-warmgray-100">
                    <dt class="text-warmgray-600">Kapster</dt>
                    <dd class="font-medium text-primary">{{ $booking->kapster->nama }}</dd>
                </div>
            </dl>

            <div class="mt-6 pt-5 border-t border-warmgray-200">
                <h2 class="text-sm font-semibold text-primary mb-3">Rincian Pembayaran</h2>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-warmgray-600">Harga Normal</span>
                        <span class="{{ $booking->pakai_diskon ? 'text-warmgray-400 line-through' : 'font-bold text-primary' }}">{{ $booking->harga_awal_format }}</span>
                    </div>
                    @if($booking->pakai_diskon)
                        <div class="flex justify-between">
                            <span class="text-green-700">Diskon Loyalitas ({{ rtrim(rtrim(number_format($booking->diskon_persen, 2), '0'), '.') }}%)</span>
                            <span class="text-green-700 font-medium">- Rp {{ number_format($booking->diskon_nominal, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between pt-2 border-t border-warmgray-100 text-base font-bold">
                            <span class="text-primary">Harga Akhir</span>
                            <span class="text-accent">{{ $booking->harga_akhir_format }}</span>
                        </div>
                    @endif
                </div>
            </div>

            @if($booking->bisaDibatalkanPelanggan())
                <form method="POST" action="{{ route('customer.bookings.cancel', $booking) }}"
                      class="mt-6 pt-5 border-t border-warmgray-200"
                      onsubmit="return confirm('Yakin ingin membatalkan booking ini?');">
                    @csrf
                    <button type="submit"
                            class="w-full py-2.5 rounded-xl bg-red-50 border border-red-200 text-red-600 hover:bg-red-100 font-semibold text-sm transition-colors">
                        Batalkan Booking Ini
                    </button>
                </form>
            @endif
        </div>
    </div>
</section>

</x-customer-layout>
