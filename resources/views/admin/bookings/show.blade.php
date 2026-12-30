<x-admin-layout title="Detail Booking">

<a href="{{ route('admin.bookings.index') }}" class="text-sm text-warmgray-600 hover:text-primary mb-4 inline-block">&larr; Kembali ke daftar booking</a>

<div class="card p-6 max-w-3xl">
    <div class="flex items-center justify-between gap-3 mb-6">
        <h1 class="text-lg font-bold text-primary">Booking {{ $booking->kode_booking }}</h1>
        <span class="{{ $booking->badge_class }}">{{ $booking->label_status }}</span>
    </div>

    <dl class="space-y-2.5 text-sm">
        <div class="flex justify-between gap-4 py-2 border-b border-warmgray-100">
            <dt class="text-warmgray-600">Pelanggan</dt>
            <dd class="font-medium text-primary">{{ $booking->customer->user->name }} ({{ $booking->customer->user->email }})</dd>
        </div>
        <div class="flex justify-between gap-4 py-2 border-b border-warmgray-100">
            <dt class="text-warmgray-600">No. HP Pelanggan</dt>
            <dd class="font-medium text-primary">{{ $booking->customer->no_hp ?? '-' }}</dd>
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
            <dt class="text-warmgray-600">Layanan</dt>
            <dd class="font-medium text-primary">{{ $booking->layanan->nama }} ({{ $booking->layanan->durasi_menit }} menit)</dd>
        </div>
        <div class="flex justify-between gap-4 py-2 border-b border-warmgray-100">
            <dt class="text-warmgray-600">Kapster</dt>
            <dd class="font-medium text-primary">{{ $booking->kapster->nama }}</dd>
        </div>
        <div class="flex justify-between gap-4 py-2 border-b border-warmgray-100">
            <dt class="text-warmgray-600">Harga Normal</dt>
            <dd class="{{ $booking->pakai_diskon ? 'text-warmgray-400 line-through' : 'font-bold text-primary' }}">{{ $booking->harga_awal_format }}</dd>
        </div>
        @if($booking->pakai_diskon)
            <div class="flex justify-between gap-4 py-2 border-b border-warmgray-100">
                <dt class="text-green-700">Diskon Loyalitas ({{ rtrim(rtrim(number_format($booking->diskon_persen, 2), '0'), '.') }}%)</dt>
                <dd class="text-green-700 font-medium">- Rp {{ number_format($booking->diskon_nominal, 0, ',', '.') }}</dd>
            </div>
            <div class="flex justify-between gap-4 py-2 border-b border-warmgray-100">
                <dt class="text-warmgray-600">Harga Akhir</dt>
                <dd class="font-bold text-accent">{{ $booking->harga_akhir_format }}</dd>
            </div>
        @endif
    </dl>

    {{-- Riwayat status --}}
    <div class="mt-6 pt-5 border-t border-warmgray-200">
        <h2 class="text-sm font-semibold text-primary mb-3">Riwayat Status</h2>
        <ul class="space-y-2 text-xs text-warmgray-600">
            <li>Dibuat: {{ $booking->created_at->translatedFormat('d M Y, H:i') }}</li>
            @if($booking->dikonfirmasi_at)
                <li>Dikonfirmasi: {{ $booking->dikonfirmasi_at->translatedFormat('d M Y, H:i') }}</li>
            @endif
            @if($booking->selesai_at)
                <li>Selesai: {{ $booking->selesai_at->translatedFormat('d M Y, H:i') }}</li>
            @endif
            @if($booking->dibatalkan_at)
                <li>Dibatalkan: {{ $booking->dibatalkan_at->translatedFormat('d M Y, H:i') }}</li>
            @endif
        </ul>
    </div>

    {{-- Transaksi keuangan terkait --}}
    <div class="mt-6 pt-5 border-t border-warmgray-200">
        <h2 class="text-sm font-semibold text-primary mb-3">Transaksi Keuangan Terkait</h2>
        @if($booking->keuangan)
            <p class="text-xs text-warmgray-600">
                Pemasukan otomatis <strong>{{ $booking->keuangan->jumlah_format }}</strong>
                pada {{ $booking->keuangan->tanggal->format('d/m/Y') }} (kategori: {{ $booking->keuangan->kategori }}).
            </p>
        @else
            <p class="text-xs text-warmgray-500">Belum ada transaksi. Pemasukan otomatis tercatat saat booking ditandai Selesai.</p>
        @endif
    </div>
</div>

</x-admin-layout>
