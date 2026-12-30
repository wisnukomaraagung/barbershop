<x-customer-layout title="Daftar Layanan & Harga">

<section class="py-12 sm:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-10">
            <span class="text-xs font-bold uppercase tracking-widest text-accent">Layanan Kami</span>
            <h1 class="mt-2 text-2xl sm:text-3xl font-bold text-primary">Daftar Layanan & Harga</h1>
            <p class="text-sm text-warmgray-600 mt-2 max-w-xl mx-auto">
                Semua harga dalam Rupiah. Pilih layanan lalu booking jadwal Anda secara online.
            </p>
        </div>

        @if($layanans->isEmpty())
            <div class="card p-10 text-center text-warmgray-600 text-sm">
                Belum ada layanan yang tersedia saat ini.
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($layanans as $layanan)
                    <div class="card p-5 flex flex-col hover:shadow-md transition-shadow">
                        <div class="flex justify-between items-start gap-3 mb-3">
                            <h3 class="font-bold text-primary text-base">{{ $layanan->nama }}</h3>
                            <span class="text-xs bg-warmgray-100 text-warmgray-600 px-2 py-1 rounded-full whitespace-nowrap flex items-center gap-1">
                                <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                {{ $layanan->durasi_menit }} mnt
                            </span>
                        </div>
                        <p class="text-sm text-warmgray-600 leading-relaxed mb-4 flex-1">{{ $layanan->deskripsi ?? 'Layanan barbershop profesional.' }}</p>
                        <div class="pt-3 border-t border-warmgray-100 flex items-center justify-between">
                            <span class="text-lg font-bold text-accent">{{ $layanan->harga_format }}</span>
                            <a href="{{ route('customer.booking.create', ['layanan_id' => $layanan->id]) }}"
                               class="px-3 py-1.5 rounded-lg bg-primary hover:bg-primary-dark text-white text-xs font-semibold transition-colors">
                                Booking Layanan Ini
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        <div class="text-center mt-10">
            <a href="{{ route('customer.booking.create') }}"
               class="inline-block px-8 py-3.5 rounded-xl bg-accent hover:bg-accent-hover text-white font-bold transition-colors">
                Booking Sekarang
            </a>
        </div>
    </div>
</section>

</x-customer-layout>
