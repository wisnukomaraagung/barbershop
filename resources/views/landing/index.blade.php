<x-customer-layout title="The Vintage Blade Barbershop - Modern Grooming & Classic Cuts">
    <!-- Hero Section -->
    <section class="relative overflow-hidden pt-12 pb-24 lg:pt-20 lg:pb-32 bg-gradient-to-b from-white via-steel-50/40 to-white">
        <!-- Background Glows -->
        <div class="absolute top-1/4 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-steel-400/10 rounded-full blur-3xl pointer-events-none -z-10"></div>
        <div class="absolute top-1/3 right-10 w-96 h-96 bg-steel-300/10 rounded-full blur-3xl pointer-events-none -z-10"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <!-- Left: Headline & CTA -->
                <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-steel-50 border border-steel-200 text-steel-700 text-xs sm:text-sm font-semibold">
                        <span class="w-2 h-2 rounded-full bg-steel-500 animate-pulse"></span>
                        Premium Gentlemans Barbershop & Grooming
                    </div>

                    <h1 class="font-serif-vintage text-4xl sm:text-5xl lg:text-6xl font-bold tracking-tight text-slate-900 leading-tight">
                        CUKUR BERKELAS, <br />
                        <span class="steel-gradient-text">GAYA TANPA BATAS.</span>
                    </h1>

                    <p class="text-slate-600 text-base sm:text-lg max-w-2xl mx-auto lg:mx-0 leading-relaxed font-normal">
                        Kombinasi sempurna antara seni pangkas klasik dan tren modern. Nikmati relaksasi handuk hangat, sentuhan kapster handal, serta program loyalitas khusus pelanggan setia.
                    </p>

                    <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-4 pt-4">
                        <a href="{{ route('customer.booking.create') }}" class="w-full sm:w-auto px-8 py-4 rounded-xl text-base font-bold bg-gradient-to-r from-steel-500 to-steel-600 hover:from-steel-600 hover:to-steel-700 text-white shadow-xl shadow-steel-500/20 transition-all hover:scale-105 active:scale-95 flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                            Booking Jadwal Sekarang
                        </a>
                        <a href="{{ route('layanan.list') }}" class="w-full sm:w-auto px-7 py-4 rounded-xl text-base font-semibold bg-white hover:bg-steel-50 text-slate-700 border border-slate-200 hover:border-steel-300 shadow-sm transition-all flex items-center justify-center gap-2">
                            Lihat Menu & Harga
                            <svg class="w-4 h-4 text-steel-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                        </a>
                    </div>

                    <!-- Highlights Badge -->
                    <div class="pt-6 grid grid-cols-3 gap-4 border-t border-slate-200 max-w-lg mx-auto lg:mx-0">
                        <div>
                            <span class="block text-2xl sm:text-3xl font-bold text-slate-900 font-serif-vintage">100%</span>
                            <span class="text-xs text-slate-500">Higienis & Steril</span>
                        </div>
                        <div>
                            <span class="block text-2xl sm:text-3xl font-bold text-steel-600 font-serif-vintage">4.9 ★</span>
                            <span class="text-xs text-slate-500">1,500+ Ulasan</span>
                        </div>
                        <div>
                            <span class="block text-2xl sm:text-3xl font-bold text-slate-900 font-serif-vintage">{{ $loyaltySetting->discount_percentage }}%</span>
                            <span class="text-xs text-slate-500">Diskon Loyalty</span>
                        </div>
                    </div>
                </div>

                <!-- Right: Visual Cards Mockup -->
                <div class="lg:col-span-5 relative">
                    <div class="relative mx-auto max-w-md rounded-3xl bg-white border border-slate-200 p-6 shadow-2xl shadow-steel-900/10">
                        <!-- Card Header -->
                        <div class="flex items-center justify-between pb-6 border-b border-slate-100">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-steel-50 text-steel-600 border border-steel-200 flex items-center justify-center font-bold">
                                    ✂
                                </div>
                                <div>
                                    <h3 class="text-sm font-bold text-slate-900">The Vintage Experience</h3>
                                    <p class="text-xs text-slate-500">Senopati, Jakarta Selatan</p>
                                </div>
                            </div>
                            <span class="px-2.5 py-1 text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200 rounded-full">
                                Buka Hari Ini
                            </span>
                        </div>

                        <!-- Card Body Features -->
                        <div class="py-6 space-y-4">
                            <div class="flex items-start gap-3 p-3 rounded-xl bg-slate-50 border border-slate-200/80">
                                <div class="p-2 rounded-lg bg-white border border-slate-200 text-steel-600 text-lg">🎖️</div>
                                <div>
                                    <h4 class="text-sm font-semibold text-slate-900">Kapster Bersertifikat</h4>
                                    <p class="text-xs text-slate-600">Ahli fade cut, beard sculpting, pompadour & coloring modern.</p>
                                </div>
                            </div>

                            <div class="flex items-start gap-3 p-3 rounded-xl bg-slate-50 border border-slate-200/80">
                                <div class="p-2 rounded-lg bg-white border border-slate-200 text-steel-600 text-lg">☕</div>
                                <div>
                                    <h4 class="text-sm font-semibold text-slate-900">Free Premium Coffee & AC</h4>
                                    <p class="text-xs text-slate-600">Lounge tunggu nyaman dengan kopi seduh hangat & WiFi kencang.</p>
                                </div>
                            </div>

                            <div class="flex items-start gap-3 p-3 rounded-xl bg-steel-50 border border-steel-200">
                                <div class="p-2 rounded-lg bg-white border border-steel-200 text-steel-600 text-lg">🎁</div>
                                <div>
                                    <h4 class="text-sm font-semibold text-steel-700">Loyalty Rewards Program</h4>
                                    <p class="text-xs text-slate-600">Dapatkan diskon otomatis {{ $loyaltySetting->discount_percentage }}% setiap kelipatan {{ $loyaltySetting->visit_interval }} kunjungan.</p>
                                </div>
                            </div>
                        </div>

                        <!-- Card CTA -->
                        <a href="{{ route('customer.booking.create') }}" class="block w-full py-3 text-center rounded-xl bg-steel-500 hover:bg-steel-600 text-white font-bold text-sm shadow-md shadow-steel-500/20 transition-colors">
                            Cek Ketersediaan Slot Sekarang
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="py-20 bg-steel-50/50 border-y border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16 space-y-4">
                <span class="text-xs font-bold uppercase tracking-widest text-steel-600">Pilihan Perawatan</span>
                <h2 class="font-serif-vintage text-3xl sm:text-4xl font-bold text-slate-900">Layanan Unggulan Kami</h2>
                <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
                    Setiap paket dirancang detail demi kerapian presisi dan kenyamanan maksimal Anda.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($layanans as $layanan)
                    <div class="rounded-2xl bg-white border border-slate-200 hover:border-steel-400 p-6 flex flex-col justify-between transition-all duration-200 hover:-translate-y-1 shadow-sm hover:shadow-xl hover:shadow-steel-900/5 group">
                        <div class="space-y-4">
                            <div class="flex items-start justify-between gap-4">
                                <h3 class="font-serif-vintage text-lg font-bold text-slate-900 group-hover:text-steel-600 transition-colors">
                                    {{ $layanan->name }}
                                </h3>
                                <span class="px-2.5 py-1 text-xs font-medium rounded-full bg-steel-50 text-steel-700 border border-steel-100 flex items-center gap-1 flex-shrink-0">
                                    ⏱ {{ $layanan->duration_minutes }} Menit
                                </span>
                            </div>

                            <p class="text-sm text-slate-600 leading-relaxed min-h-[48px]">
                                {{ $layanan->description ?? 'Layanan pangkas rambut dan grooming profesional berstandar tinggi.' }}
                            </p>
                        </div>

                        <div class="pt-6 mt-6 border-t border-slate-100 flex items-center justify-between">
                            <div>
                                <span class="text-[11px] text-slate-400 block uppercase font-medium">Harga</span>
                                <span class="text-xl font-bold text-steel-600">{{ $layanan->formatted_price }}</span>
                            </div>

                            <a href="{{ route('customer.booking.create', ['layanan_id' => $layanan->id]) }}" class="px-4 py-2 rounded-xl text-xs font-bold bg-steel-50 hover:bg-steel-500 text-steel-700 hover:text-white border border-steel-200 hover:border-steel-500 transition-all flex items-center gap-1.5">
                                Pilih & Booking
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="text-center mt-12">
                <a href="{{ route('layanan.list') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-steel-600 hover:text-steel-700">
                    Lihat Semua Layanan & Detail Lengkap
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" /></svg>
                </a>
            </div>
        </div>
    </section>

    <!-- Kapsters Section -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16 space-y-4">
                <span class="text-xs font-bold uppercase tracking-widest text-steel-600">Tim Handal</span>
                <h2 class="font-serif-vintage text-3xl sm:text-4xl font-bold text-slate-900">Kapster Profesional Kami</h2>
                <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
                    Setiap kapster memiliki keahlian spesialisasi untuk memberikan potongan yang paling sesuai dengan karakter wajah Anda.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($kapsters as $kapster)
                    <div class="rounded-2xl bg-white border border-slate-200 p-6 text-center space-y-4 group hover:border-steel-400 shadow-sm hover:shadow-lg transition-all">
                        <div class="w-24 h-24 mx-auto rounded-full bg-gradient-to-tr from-steel-100 via-steel-50 to-white border-2 border-steel-300 flex items-center justify-center text-3xl shadow-md overflow-hidden">
                            @if($kapster->photo)
                                <img src="{{ asset('storage/' . $kapster->photo) }}" alt="{{ $kapster->name }}" class="w-full h-full object-cover">
                            @else
                                <span class="font-serif-vintage font-bold text-steel-600 text-2xl">{{ substr($kapster->name, 0, 1) }}</span>
                            @endif
                        </div>

                        <div>
                            <h3 class="font-serif-vintage text-lg font-bold text-slate-900">{{ $kapster->name }}</h3>
                            <span class="text-xs text-steel-600 font-semibold block mt-1">Master Barber</span>
                        </div>

                        <p class="text-xs text-slate-600 leading-relaxed px-2 min-h-[36px]">
                            {{ $kapster->specialization ?? 'Keahlian pada potongan rambut pria terkini, fade, dan perawatan janggut.' }}
                        </p>

                        <div class="pt-4 border-t border-slate-100">
                            <a href="{{ route('customer.booking.create') }}" class="inline-block w-full py-2.5 rounded-xl text-xs font-semibold bg-steel-50 hover:bg-steel-500 text-steel-700 hover:text-white border border-steel-200 hover:border-steel-500 transition-colors">
                                Booking dengan {{ explode(' ', $kapster->name)[0] }}
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Loyalty Program Explainer Banner -->
    <section class="py-16 bg-gradient-to-r from-steel-600 via-steel-700 to-steel-800 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-8 space-y-3">
                    <span class="inline-block px-3 py-1 rounded-full bg-white/15 border border-white/25 text-white text-xs font-bold uppercase tracking-wider">
                        Program Pelanggan Setia
                    </span>
                    <h3 class="font-serif-vintage text-2xl sm:text-3xl font-bold text-white">
                        Dapatkan Diskon {{ $loyaltySetting->discount_percentage }}% Otomatis Setiap {{ $loyaltySetting->visit_interval }} Kunjungan!
                    </h3>
                    <p class="text-steel-100 text-sm leading-relaxed max-w-2xl">
                        Kami sangat menghargai kesetiaan Anda. Setiap booking yang selesai akan dihitung otomatis oleh sistem kami. Pada kunjungan ke-{{ $loyaltySetting->visit_interval }}, potongan harga akan langsung memotong total pembayaran Anda!
                    </p>
                </div>
                <div class="lg:col-span-4 flex justify-center lg:justify-end">
                    <a href="{{ route('register') }}" class="px-8 py-3.5 rounded-xl bg-white hover:bg-steel-50 text-steel-700 font-bold text-sm shadow-xl transition-all hover:scale-105 active:scale-95">
                        Daftar Akun & Mulai Kumpulkan Poin
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Location & Operating Hours -->
    <section class="py-20 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <div class="lg:col-span-6 space-y-6">
                    <span class="text-xs font-bold uppercase tracking-widest text-steel-600">Kunjungi Barbershop</span>
                    <h2 class="font-serif-vintage text-3xl sm:text-4xl font-bold text-slate-900">Lokasi Strategis & Suasana Eksklusif</h2>
                    <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
                        Terletak di pusat gaya hidup Jakarta Selatan dengan akses mudah, parkir luas berpenjagaan, dan ruang pangkas yang nyaman serta higienis.
                    </p>

                    <div class="space-y-4 pt-2">
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-xl bg-white border border-slate-200 shadow-sm flex items-center justify-center text-steel-600 flex-shrink-0">
                                📍
                            </div>
                            <div>
                                <h4 class="text-sm font-bold text-slate-900">Alamat Lengkap</h4>
                                <p class="text-xs text-slate-600 mt-0.5">Jl. Senopati No. 88, Kebayoran Baru, Jakarta Selatan (Seberang Senopati Arcade)</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-xl bg-white border border-slate-200 shadow-sm flex items-center justify-center text-steel-600 flex-shrink-0">
                                🕒
                            </div>
                            <div>
                                <h4 class="text-sm font-bold text-slate-900">Waktu Buka</h4>
                                <p class="text-xs text-slate-600 mt-0.5">Senin - Minggu: 09:00 - 21:00 WIB (Termasuk Hari Libur Nasional)</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-xl bg-white border border-slate-200 shadow-sm flex items-center justify-center text-steel-600 flex-shrink-0">
                                📞
                            </div>
                            <div>
                                <h4 class="text-sm font-bold text-slate-900">WhatsApp Reservation & CS</h4>
                                <p class="text-xs text-slate-600 mt-0.5">+62 812-3456-7890 (Layanan Cepat Tanggap)</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-6">
                    <div class="rounded-3xl overflow-hidden border border-slate-200 bg-white p-8 text-center space-y-4 shadow-xl shadow-steel-900/5 relative">
                        <div class="w-16 h-16 mx-auto rounded-2xl bg-steel-50 border border-steel-200 flex items-center justify-center text-steel-600 text-2xl">
                            🏛️
                        </div>
                        <h3 class="font-serif-vintage text-xl font-bold text-slate-900">The Vintage Blade Barbershop</h3>
                        <p class="text-sm text-slate-500 max-w-sm mx-auto">
                            "Where Classic Heritage Meets Modern Precision Grooming"
                        </p>
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 text-left text-xs space-y-2 text-slate-600">
                            <div class="flex justify-between">
                                <span class="font-semibold text-slate-800">Parkir:</span>
                                <span>Mobil & Motor Gratis</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="font-semibold text-slate-800">Pembayaran:</span>
                                <span>Cash, QRIS, Transfer Bank, Debit</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="font-semibold text-slate-800">Fasilitas:</span>
                                <span>Full AC, Free Coffee/Tea, High-speed WiFi</span>
                            </div>
                        </div>
                        <a href="{{ route('customer.booking.create') }}" class="block w-full py-3 rounded-xl bg-steel-500 hover:bg-steel-600 text-white font-bold text-sm shadow-md shadow-steel-500/20 transition-colors">
                            Reservasi Kunjungan Sekarang
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-customer-layout>
