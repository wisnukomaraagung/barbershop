<x-customer-layout title="Daftar Layanan & Harga - Vintage Blade Barbershop">
    <div class="py-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Page Header -->
        <div class="text-center max-w-3xl mx-auto mb-16 space-y-4">
            <span class="text-xs font-bold uppercase tracking-widest text-steel-600">Pricelist Lengkap</span>
            <h1 class="font-serif-vintage text-4xl sm:text-5xl font-bold text-slate-900">Layanan & Harga</h1>
            <p class="text-slate-600 text-base leading-relaxed">
                Pilih paket grooming terbaik untuk menyegarkan penampilan Anda. Seluruh harga sudah termasuk konsultasi gaya rambut, pencucian rambut, dan styling pomade.
            </p>
        </div>

        <!-- Services Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($layanans as $layanan)
                <div class="rounded-3xl bg-white border border-slate-200 hover:border-steel-400 p-8 flex flex-col justify-between transition-all duration-300 shadow-sm hover:shadow-xl hover:shadow-steel-900/5 group">
                    <div class="space-y-4">
                        <div class="flex items-start justify-between gap-4">
                            <h2 class="font-serif-vintage text-xl font-bold text-slate-900 group-hover:text-steel-600 transition-colors">
                                {{ $layanan->name }}
                            </h2>
                            <span class="px-3 py-1 text-xs font-medium rounded-full bg-steel-50 text-steel-700 border border-steel-200 flex-shrink-0">
                                ⏱ {{ $layanan->duration_minutes }} mnt
                            </span>
                        </div>

                        <p class="text-sm text-slate-600 leading-relaxed min-h-[60px]">
                            {{ $layanan->description ?? 'Layanan perawatan rambut dan grooming pria dengan produk premium dan kapster profesional.' }}
                        </p>
                    </div>

                    <div class="pt-6 mt-6 border-t border-slate-100 flex items-center justify-between">
                        <div>
                            <span class="text-[11px] text-slate-400 block uppercase font-medium">Investasi Penampilan</span>
                            <span class="text-2xl font-bold text-steel-600">{{ $layanan->formatted_price }}</span>
                        </div>

                        <a href="{{ route('customer.booking.create', ['layanan_id' => $layanan->id]) }}" class="px-5 py-2.5 rounded-xl text-xs font-bold bg-steel-500 hover:bg-steel-600 text-white transition-all flex items-center gap-1.5 shadow-md shadow-steel-500/20 hover:scale-105 active:scale-95">
                            Booking Ini
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Banner Loyalty Reminder -->
        <div class="mt-16 p-8 rounded-3xl bg-gradient-to-r from-steel-600 to-steel-700 text-white flex flex-col md:flex-row items-center justify-between gap-6 shadow-xl shadow-steel-900/10">
            <div class="space-y-2 text-center md:text-left">
                <h3 class="font-serif-vintage text-xl font-bold text-white">Ingin Potongan Harga Tambahan?</h3>
                <p class="text-sm text-steel-100 max-w-xl">
                    Kumpulkan kunjungan cukur rambut Anda. Sistem kami secara otomatis memberikan diskon pada kelipatan kunjungan Anda!
                </p>
            </div>
            <a href="{{ route('customer.booking.create') }}" class="px-6 py-3 rounded-xl bg-white hover:bg-steel-50 text-steel-700 font-bold text-sm flex-shrink-0 transition-colors shadow-md">
                Mulai Reservasi
            </a>
        </div>
    </div>
</x-customer-layout>
