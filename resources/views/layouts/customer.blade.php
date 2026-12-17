<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'The Vintage Blade Barbershop - Modern Grooming & Classic Cuts' }}</title>
    <meta name="description" content="Sistem Reservasi & Layanan Barbershop Eksklusif. Cukur rambut pria modern, perawatan janggut, dan styling profesional.">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Scripts and Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .font-serif-vintage {
            font-family: 'Cinzel', serif;
        }
        .steel-gradient-text {
            background: linear-gradient(135deg, #4682b4 0%, #356997 50%, #243d57 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased selection:bg-steel-500 selection:text-white min-h-screen flex flex-col justify-between">
    <!-- Top Bar Notice -->
    <div class="bg-steel-700 text-steel-50 text-xs py-2 px-4 text-center">
        <span class="inline-flex items-center gap-2">
            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
            Buka Setiap Hari: 09:00 - 21:00 WIB | Lokasi: Jl. Senopati No. 88, Kebayoran Baru, Jakarta Selatan
        </span>
    </div>

    <!-- Navigation -->
    <nav x-data="{ open: false }" class="sticky top-0 z-50 bg-white/95 backdrop-blur-md border-b border-slate-200 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <!-- Brand / Logo -->
                <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                    <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-steel-500 to-steel-700 flex items-center justify-center shadow-md shadow-steel-500/20 group-hover:shadow-lg transition-all">
                        <svg class="w-6 h-6 text-white group-hover:scale-110 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M14.121 14.121L19 19m-7-7l7-7m-7 7l-2.879 2.879a3 3 0 11-4.242-4.242L10.758 10m3.363 4.121l-4.121-4.121m0 0L7.121 7.121a3 3 0 10-4.242 4.242L5.758 14" />
                        </svg>
                    </div>
                    <div>
                        <span class="font-serif-vintage tracking-wider text-xl font-bold text-slate-900 block leading-tight">VINTAGE BLADE</span>
                        <span class="text-[10px] tracking-widest uppercase text-steel-600 font-semibold">Barbershop & Grooming</span>
                    </div>
                </a>

                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center gap-8">
                    <a href="{{ route('home') }}" class="text-sm font-semibold transition-colors {{ request()->routeIs('home') ? 'text-steel-600' : 'text-slate-600 hover:text-steel-600' }}">Beranda</a>
                    <a href="{{ route('layanan.list') }}" class="text-sm font-semibold transition-colors {{ request()->routeIs('layanan.list') ? 'text-steel-600' : 'text-slate-600 hover:text-steel-600' }}">Layanan & Harga</a>
                    
                    @auth
                        @if(auth()->user()->hasRole('admin'))
                            <a href="{{ route('admin.dashboard') }}" class="text-sm font-semibold text-steel-700 hover:text-steel-800 flex items-center gap-1.5 bg-steel-50 px-3 py-1.5 rounded-lg border border-steel-200">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" /></svg>
                                Admin Panel
                            </a>
                        @else
                            <a href="{{ route('customer.bookings.index') }}" class="text-sm font-semibold transition-colors {{ request()->routeIs('customer.bookings.*') ? 'text-steel-600' : 'text-slate-600 hover:text-steel-600' }}">Riwayat Booking</a>
                            <a href="{{ route('customer.profile.edit') }}" class="text-sm font-semibold transition-colors {{ request()->routeIs('customer.profile.*') ? 'text-steel-600' : 'text-slate-600 hover:text-steel-600' }}">Profil Saya</a>
                        @endif
                    @endauth
                </div>

                <!-- Desktop CTA / Auth -->
                <div class="hidden md:flex items-center gap-4">
                    <a href="{{ route('customer.booking.create') }}" class="px-5 py-2.5 rounded-xl text-sm font-semibold bg-gradient-to-r from-steel-500 to-steel-600 hover:from-steel-600 hover:to-steel-700 text-white shadow-md shadow-steel-500/20 transition-all hover:scale-105 active:scale-95 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                        Booking Sekarang
                    </a>

                    @auth
                        <div class="relative" x-data="{ userMenu: false }">
                            <button @click="userMenu = !userMenu" class="flex items-center gap-2 px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 hover:border-steel-300 text-sm font-medium text-slate-700">
                                <div class="w-7 h-7 rounded-lg bg-steel-500 text-white flex items-center justify-center font-bold text-xs uppercase">
                                    {{ substr(auth()->user()->name, 0, 1) }}
                                </div>
                                <span class="max-w-[120px] truncate">{{ auth()->user()->name }}</span>
                                <svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                            </button>

                            <div x-show="userMenu" @click.away="userMenu = false" x-transition class="absolute right-0 mt-2 w-48 bg-white border border-slate-200 rounded-xl shadow-xl py-2 z-50 text-sm">
                                <a href="{{ route('customer.profile.edit') }}" class="block px-4 py-2 text-slate-700 hover:bg-steel-50 hover:text-steel-700">Profil Saya</a>
                                <a href="{{ route('customer.bookings.index') }}" class="block px-4 py-2 text-slate-700 hover:bg-steel-50 hover:text-steel-700">Riwayat Booking</a>
                                <hr class="border-slate-100 my-1">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2 text-rose-600 hover:bg-rose-50">Keluar</button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-semibold text-slate-600 hover:text-steel-600 transition-colors">Masuk</a>
                        <a href="{{ route('register') }}" class="px-4 py-2 rounded-xl text-sm font-semibold bg-steel-50 hover:bg-steel-100 text-steel-700 border border-steel-200 transition-colors">Daftar</a>
                    @endauth
                </div>

                <!-- Mobile Hamburger Button -->
                <div class="flex md:hidden items-center">
                    <button @click="open = !open" class="p-2 rounded-lg bg-slate-100 border border-slate-200 text-slate-600 hover:text-slate-900 focus:outline-none">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path x-show="!open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            <path x-show="open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div x-show="open" x-transition class="md:hidden border-b border-slate-200 bg-white px-4 pt-2 pb-6 space-y-3">
            <a href="{{ route('home') }}" class="block py-2 text-base font-medium {{ request()->routeIs('home') ? 'text-steel-600' : 'text-slate-600' }}">Beranda</a>
            <a href="{{ route('layanan.list') }}" class="block py-2 text-base font-medium {{ request()->routeIs('layanan.list') ? 'text-steel-600' : 'text-slate-600' }}">Layanan & Harga</a>
            <a href="{{ route('customer.booking.create') }}" class="block py-2 text-base font-semibold text-steel-600">Booking Sekarang</a>

            @auth
                @if(auth()->user()->hasRole('admin'))
                    <a href="{{ route('admin.dashboard') }}" class="block py-2 text-base font-medium text-steel-600">Admin Dashboard</a>
                @else
                    <a href="{{ route('customer.bookings.index') }}" class="block py-2 text-base font-medium text-slate-600">Riwayat Booking</a>
                    <a href="{{ route('customer.profile.edit') }}" class="block py-2 text-base font-medium text-slate-600">Profil Saya</a>
                @endif
                <form method="POST" action="{{ route('logout') }}" class="pt-2">
                    @csrf
                    <button type="submit" class="w-full text-left py-2 text-rose-600 font-medium">Keluar</button>
                </form>
            @else
                <div class="pt-4 flex gap-3">
                    <a href="{{ route('login') }}" class="flex-1 text-center py-2.5 rounded-xl bg-slate-100 border border-slate-200 text-sm font-medium text-slate-700">Masuk</a>
                    <a href="{{ route('register') }}" class="flex-1 text-center py-2.5 rounded-xl bg-steel-500 text-sm font-semibold text-white">Daftar</a>
                </div>
            @endauth
        </div>
    </nav>

    <!-- Flash Notifications -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full mt-4">
        @if(session('success'))
            <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-700 flex items-center justify-between shadow-sm">
                <div class="flex items-center gap-3">
                    <svg class="w-5 h-5 flex-shrink-0 text-emerald-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                    <span class="text-sm font-medium">{{ session('success') }}</span>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-800">&times;</button>
            </div>
        @endif

        @if(session('error'))
            <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 flex items-center justify-between shadow-sm">
                <div class="flex items-center gap-3">
                    <svg class="w-5 h-5 flex-shrink-0 text-rose-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                    <span class="text-sm font-medium">{{ session('error') }}</span>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-rose-600 hover:text-rose-800">&times;</button>
            </div>
        @endif
    </div>

    <!-- Main Content -->
    <main class="flex-grow">
        {{ $slot }}
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-200 mt-20 pt-16 pb-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-10 pb-12 border-b border-slate-200">
                <!-- Col 1: Brand -->
                <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-steel-50 border border-steel-200 flex items-center justify-center">
                            <svg class="w-5 h-5 text-steel-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M14.121 14.121L19 19m-7-7l7-7m-7 7l-2.879 2.879a3 3 0 11-4.242-4.242L10.758 10m3.363 4.121l-4.121-4.121m0 0L7.121 7.121a3 3 0 10-4.242 4.242L5.758 14" />
                            </svg>
                        </div>
                        <span class="font-serif-vintage text-lg font-bold text-slate-900 tracking-wider">VINTAGE BLADE</span>
                    </div>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        Pengalaman cukur rambut premium dan grooming pria sejati dengan kapster profesional berdedikasi tinggi.
                    </p>
                    <div class="flex items-center gap-3 text-steel-600 text-sm font-semibold">
                        <span>★ 4.9/5 Rating Kepuasan Pelanggan</span>
                    </div>
                </div>

                <!-- Col 2: Navigasi Cepat -->
                <div>
                    <h4 class="font-serif-vintage text-slate-900 font-bold tracking-wider mb-4 uppercase text-xs">Navigasi</h4>
                    <ul class="space-y-2.5 text-sm text-slate-600">
                        <li><a href="{{ route('home') }}" class="hover:text-steel-600 transition-colors">Beranda</a></li>
                        <li><a href="{{ route('layanan.list') }}" class="hover:text-steel-600 transition-colors">Daftar Layanan & Harga</a></li>
                        <li><a href="{{ route('customer.booking.create') }}" class="hover:text-steel-600 transition-colors">Booking Jadwal</a></li>
                        @auth
                            <li><a href="{{ route('customer.bookings.index') }}" class="hover:text-steel-600 transition-colors">Riwayat Booking Saya</a></li>
                        @else
                            <li><a href="{{ route('login') }}" class="hover:text-steel-600 transition-colors">Login Akun</a></li>
                        @endauth
                    </ul>
                </div>

                <!-- Col 3: Jam Operasional -->
                <div>
                    <h4 class="font-serif-vintage text-slate-900 font-bold tracking-wider mb-4 uppercase text-xs">Jam Buka</h4>
                    <ul class="space-y-2 text-sm text-slate-600">
                        <li class="flex justify-between">
                            <span>Senin - Jumat:</span>
                            <span class="text-slate-900 font-medium">09:00 - 21:00</span>
                        </li>
                        <li class="flex justify-between">
                            <span>Sabtu:</span>
                            <span class="text-slate-900 font-medium">09:00 - 21:30</span>
                        </li>
                        <li class="flex justify-between">
                            <span>Minggu:</span>
                            <span class="text-slate-900 font-medium">09:00 - 20:00</span>
                        </li>
                        <li class="pt-2 text-xs text-steel-600 font-medium">
                            * Reservasi online sangat dianjurkan untuk menghindari antrean.
                        </li>
                    </ul>
                </div>

                <!-- Col 4: Kontak & Lokasi -->
                <div>
                    <h4 class="font-serif-vintage text-slate-900 font-bold tracking-wider mb-4 uppercase text-xs">Lokasi & Kontak</h4>
                    <p class="text-sm text-slate-600 mb-3 leading-relaxed">
                        Jl. Senopati No. 88, Kebayoran Baru, Jakarta Selatan, 12190
                    </p>
                    <p class="text-sm text-slate-700 font-medium">
                        WhatsApp: <span class="text-steel-600 font-semibold">+62 812-3456-7890</span>
                    </p>
                    <p class="text-sm text-slate-600 mt-1">
                        Email: info@vintageblade.id
                    </p>
                </div>
            </div>

            <!-- Bottom Copyright -->
            <div class="mt-8 flex flex-col md:flex-row items-center justify-between text-xs text-slate-500 gap-4">
                <p>&copy; {{ date('Y') }} The Vintage Blade Barbershop. All rights reserved.</p>
                <p>Sistem Informasi Reservasi & Manajemen Barbershop</p>
            </div>
        </div>
    </footer>
</body>
</html>
