<x-customer-layout title="Beranda">

{{-- ═══════════════════════════════════════════════════
     HERO SECTION
═══════════════════════════════════════════════════ --}}
<section class="bg-primary text-white py-16 lg:py-24" style="background-image: linear-gradient(rgba(17, 17, 17, 0.78), rgba(17, 17, 17, 0.82)), url('{{ asset('images/barbershop-hero.jpg') }}'); background-size: cover; background-position: center 45%;">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div class="space-y-6">

                <h1 class="font-display text-3xl sm:text-4xl lg:text-5xl font-bold uppercase leading-tight tracking-wide">
                    Tampil Rapi,<br>
                    <span class="text-accent">Percaya Diri.</span>
                </h1>

                <p class="text-white/70 text-base sm:text-lg leading-relaxed max-w-lg">
                    Nikmati potongan rambut berkualitas dengan pelayanan profesional. Dapatkan pengalaman lebih istimewa melalui program loyalitas eksklusif dan berbagai keuntungan menarik untuk pelanggan setia kami.
                </p>

                <div class="flex flex-col sm:flex-row gap-3 pt-2">
                    <a href="{{ route('customer.booking.create') }}"
                       class="px-6 py-3.5 rounded-xl bg-accent hover:bg-accent-hover text-white font-bold text-base shadow-lg transition-all hover:scale-105 active:scale-95 flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                        Booking Sekarang
                    </a>
                    <a href="{{ route('layanan.list') }}"
                       class="px-6 py-3.5 rounded-xl bg-white/10 hover:bg-white/20 text-white font-semibold text-base border border-white/20 transition-all flex items-center justify-center gap-2">
                        Lihat Layanan & Harga
                    </a>
                </div>

                <div class="pt-4 grid grid-cols-3 gap-4 border-t border-white/20">
                    <div>
                        <p class="text-2xl font-bold text-accent">{{ $loyaltiSetting->persen_diskon }}%</p>
                        <p class="text-xs text-white/60">Diskon Loyalitas</p>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-accent">{{ $loyaltiSetting->kelipatan_kunjungan }}x</p>
                        <p class="text-xs text-white/60">Kunjungan = Diskon</p>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-accent">100%</p>
                        <p class="text-xs text-white/60">Kepuasan</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════
     RINGKASAN LAYANAN
═══════════════════════════════════════════════════ --}}
<section class="py-16 bg-warmgray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-10">
            <span class="text-xs font-bold uppercase tracking-widest text-accent">Layanan Kami</span>
            <h2 class="mt-2 text-2xl sm:text-3xl font-bold text-primary">Pilihan Perawatan Terbaik</h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($layanans as $layanan)
                <div class="card p-5 hover:shadow-md transition-shadow">
                    <div class="flex justify-between items-start mb-3">
                        <h3 class="font-bold text-primary text-base">{{ $layanan->nama }}</h3>
                        <span class="text-xs bg-warmgray-100 text-warmgray-600 px-2 py-0.5 rounded-full whitespace-nowrap">{{ $layanan->durasi_menit }} mnt</span>
                    </div>
                    <p class="text-sm text-warmgray-600 leading-relaxed mb-4 min-h-[40px]">{{ $layanan->deskripsi ?? 'Layanan barbershop profesional.' }}</p>
                    <div class="flex items-center justify-between pt-3 border-t border-warmgray-100">
                        <span class="text-lg font-bold text-accent">{{ $layanan->harga_format }}</span>
                        <a href="{{ route('customer.booking.create', ['layanan_id' => $layanan->id]) }}"
                           class="px-3 py-1.5 rounded-lg bg-primary hover:bg-primary-dark text-white text-xs font-semibold transition-colors">
                            Pilih
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="text-center mt-8">
            <a href="{{ route('layanan.list') }}" class="text-sm font-semibold text-primary hover:text-accent transition-colors inline-flex items-center gap-1.5">
                Lihat Semua Layanan
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" /></svg>
            </a>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════
     PROGRAM LOYALITAS
═══════════════════════════════════════════════════ --}}
<section class="py-14 bg-primary text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row items-center justify-between gap-6">
            <div class="space-y-2 text-center lg:text-left">
                <h3 class="text-xl sm:text-2xl font-bold">
                    Diskon <span class="text-accent">{{ $loyaltiSetting->persen_diskon }}%</span> Otomatis Setiap {{ $loyaltiSetting->kelipatan_kunjungan }}x Kunjungan!
                </h3>
                <p class="text-white/70 text-sm max-w-lg">
                    Daftar akun sekarang dan setiap kunjungan akan dihitung otomatis. Pada kunjungan ke-{{ $loyaltiSetting->kelipatan_kunjungan }}, diskon langsung diterapkan ke harga booking Anda.
                </p>
            </div>
            <div class="flex-shrink-0">
                <a href="{{ route('register') }}"
                   class="px-6 py-3 rounded-xl bg-accent hover:bg-accent-hover text-white font-bold text-sm transition-colors whitespace-nowrap">
                    Daftar & Kumpulkan Poin
                </a>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════
     GALERI
═══════════════════════════════════════════════════ --}}
<section id="galeri" class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-10">
            <span class="text-xs font-bold uppercase tracking-widest text-accent">Galeri</span>
            <h2 class="mt-2 text-2xl sm:text-3xl font-bold text-primary">Hasil Karya Kami</h2>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-3 gap-3 sm:gap-4">
            @foreach($galeri as $foto)
                <div class="aspect-square rounded-xl overflow-hidden bg-warmgray-100 border border-warmgray-200">
                    <img src="{{ asset($foto) }}"
                         alt="Galeri Barbershop Edo Paras"
                         class="w-full h-full object-cover hover:scale-105 transition-transform duration-300"
                         onerror="this.src='https://placehold.co/400x400/111111/D4AF6A?text=Edo+Paras'">
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════
     LOKASI & KONTAK
═══════════════════════════════════════════════════ --}}
<section id="lokasi" class="py-16 bg-warmgray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-10">
            <span class="text-xs font-bold uppercase tracking-widest text-accent">Temukan Kami</span>
            <h2 class="mt-2 text-2xl sm:text-3xl font-bold text-primary">Lokasi Kami</h2>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-start">
            {{-- Maps embed --}}
            <div class="rounded-2xl overflow-hidden border border-warmgray-200 shadow-sm aspect-video">
                <iframe
                    src="{{ config('barbershop.maps_embed') }}"
                    class="w-full h-full"
                    style="border:0;"
                    allowfullscreen=""
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    title="Lokasi Barbershop Edo Paras">
                </iframe>
            </div>

            {{-- Info kontak --}}
            <div id="kontak" class="space-y-5">
                <div class="card p-5 flex items-start gap-4">
                    <div class="w-10 h-10 rounded-xl bg-primary/10 flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                    </div>
                    <div>
                        <p class="font-semibold text-primary text-sm">Alamat</p>
                        <p class="text-warmgray-600 text-sm mt-0.5">{{ config('barbershop.alamat') }}</p>
                        <a href="{{ config('barbershop.maps_url') }}" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center gap-1 text-xs font-semibold text-accent hover:text-accent-hover mt-2">
                            Buka di Google Maps &rarr;
                        </a>
                    </div>
                </div>

                <div class="card p-5 flex items-start gap-4">
                    <div class="w-10 h-10 rounded-xl bg-green-50 flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-green-600" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                    </div>
                    <div>
                        <p class="font-semibold text-primary text-sm">WhatsApp</p>
                        <a href="https://wa.me/62895415418661" target="_blank"
                           class="text-green-600 text-sm mt-0.5 hover:underline">
                            +62 895-4154-18661
                        </a>
                    </div>
                </div>

                <div class="card p-5 flex items-start gap-4">
                    <div class="w-10 h-10 rounded-xl bg-pink-50 flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-pink-600" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                    </div>
                    <div>
                        <p class="font-semibold text-primary text-sm">Instagram</p>
                        <a href="https://instagram.com/{{ config('barbershop.instagram') }}" target="_blank"
                           class="text-pink-600 text-sm mt-0.5 hover:underline">
                            {{ '@' . config('barbershop.instagram') }}
                        </a>
                    </div>
                </div>

                <div class="card p-5 flex items-start gap-4">
                    <div class="w-10 h-10 rounded-xl bg-primary/10 flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    </div>
                    <div>
                        <p class="font-semibold text-primary text-sm">Jam Buka</p>
                        <p class="text-warmgray-600 text-sm mt-0.5">{{ config('barbershop.jam_buka') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

</x-customer-layout>
