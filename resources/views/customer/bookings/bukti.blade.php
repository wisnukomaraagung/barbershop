<x-customer-layout title="Bukti Reservasi">

<section class="py-8 sm:py-12">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

        <a href="{{ route('customer.bookings.index') }}" class="text-sm text-warmgray-600 hover:text-primary mb-4 inline-block">&larr; Kembali ke riwayat</a>

        <div class="card p-6 sm:p-8">
            {{-- Kepala bukti --}}
            <div class="flex items-start justify-between gap-4 pb-5 border-b-2 border-primary">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-primary flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.121 14.121L19 19m-7-7l7-7m-7 7l-2.879 2.879a3 3 0 11-4.242-4.242L10.758 10m3.363 4.121l-4.121-4.121" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-lg font-bold text-primary leading-tight">Barbershop Edo Paras</h1>
                        <p class="text-xs text-warmgray-600">Bukti Reservasi</p>
                    </div>
                </div>
                <span class="{{ $booking->badge_class }}">{{ $booking->label_status }}</span>
            </div>

            {{-- Kode booking --}}
            <div class="py-5 text-center border-b border-warmgray-200">
                <p class="text-[11px] font-semibold uppercase tracking-widest text-warmgray-500">Kode Booking</p>
                <p class="text-2xl font-bold text-primary tracking-wider mt-1">{{ $booking->kode_booking }}</p>
            </div>

            {{-- Rincian --}}
            <dl class="py-5 space-y-3 text-sm">
                <div class="flex justify-between gap-4 py-2 border-b border-warmgray-100">
                    <dt class="text-warmgray-600">Nama Pelanggan</dt>
                    <dd class="font-medium text-primary">{{ $booking->customer->user->name }}</dd>
                </div>
                <div class="flex justify-between gap-4 py-2 border-b border-warmgray-100">
                    <dt class="text-warmgray-600">No. HP</dt>
                    <dd class="font-medium text-primary">{{ $booking->customer->no_hp ?? '-' }}</dd>
                </div>
                <div class="flex justify-between gap-4 py-2 border-b border-warmgray-100">
                    <dt class="text-warmgray-600">Layanan</dt>
                    <dd class="font-medium text-primary">{{ $booking->layanan->nama }}</dd>
                </div>
                <div class="flex justify-between gap-4 py-2 border-b border-warmgray-100">
                    <dt class="text-warmgray-600">Kapster</dt>
                    <dd class="font-medium text-primary">{{ $booking->kapster->nama }}</dd>
                </div>
                <div class="flex justify-between gap-4 py-2 border-b border-warmgray-100">
                    <dt class="text-warmgray-600">Tanggal</dt>
                    <dd class="font-medium text-primary">{{ $booking->tanggal->translatedFormat('l, d F Y') }}</dd>
                </div>
                <div class="flex justify-between gap-4 py-2 border-b border-warmgray-100">
                    <dt class="text-warmgray-600">Jam</dt>
                    <dd class="font-medium text-primary">{{ substr($booking->jam_mulai, 0, 5) }} – {{ substr($booking->jam_selesai, 0, 5) }} WIB</dd>
                </div>
                <div class="flex justify-between gap-4 py-2 border-b border-warmgray-100">
                    <dt class="text-warmgray-600">Harga Awal</dt>
                    <dd class="font-medium {{ $booking->pakai_diskon ? 'text-warmgray-400 line-through' : 'text-primary' }}">{{ $booking->harga_awal_format }}</dd>
                </div>
                @if($booking->pakai_diskon)
                    <div class="flex justify-between gap-4 py-2 border-b border-warmgray-100">
                        <dt class="text-green-700">Diskon Loyalitas ({{ rtrim(rtrim(number_format($booking->diskon_persen, 2), '0'), '.') }}%)</dt>
                        <dd class="text-green-700 font-medium">- Rp {{ number_format($booking->diskon_nominal, 0, ',', '.') }}</dd>
                    </div>
                @endif
                <div class="flex justify-between gap-4 py-2">
                    <dt class="font-semibold text-primary">Harga Akhir</dt>
                    <dd class="font-bold text-accent">{{ $booking->harga_akhir_format }}</dd>
                </div>
            </dl>

            {{-- Catatan --}}
            <div class="mt-2 p-4 rounded-xl bg-accent-50 border border-accent-200 text-sm text-accent-800 flex items-start gap-3">
                <svg class="w-5 h-5 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <p><strong>Tunjukkan bukti ini kepada kapster.</strong></p>
            </div>

            {{-- Aksi --}}
            <div class="mt-6 flex flex-col sm:flex-row gap-3">
                <a href="{{ route('customer.bookings.bukti.pdf', $booking) }}"
                   class="flex-1 text-center px-6 py-3 rounded-xl bg-primary hover:bg-primary-dark text-white font-bold text-sm transition-colors">
                    Unduh PDF
                </a>
                <a href="{{ route('customer.bookings.show', $booking) }}"
                   class="flex-1 text-center px-6 py-3 rounded-xl bg-white border border-warmgray-200 text-warmgray-600 hover:bg-warmgray-50 font-semibold text-sm transition-colors">
                    Lihat Detail Booking
                </a>
            </div>
        </div>
    </div>
</section>

</x-customer-layout>
