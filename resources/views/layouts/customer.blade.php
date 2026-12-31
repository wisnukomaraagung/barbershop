<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? config('barbershop.nama') }} – Reservasi & Layanan</title>
    <meta name="description" content="Sistem reservasi online {{ config('barbershop.nama') }}, {{ config('barbershop.alamat') }}.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Playfair+Display:wght@500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-warmgray-50 text-warmgray-900 antialiased min-h-screen flex flex-col">

    {{-- Navbar sticky navy --}}
    <nav x-data="{ open: false }" class="sticky top-0 z-50 bg-primary shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                {{-- Brand --}}
                <a href="{{ route('home') }}" class="flex items-center">
                    <img src="{{ asset('images/edo-paras-logo.png') }}" alt="Edo Paras Barber" width="518" height="268" class="w-24 h-auto rounded-md">
                </a>

                {{-- Desktop nav --}}
                <div class="hidden md:flex items-center gap-6">
                    <a href="{{ route('home') }}" class="text-sm font-medium transition-colors {{ request()->routeIs('home') ? 'text-accent' : 'text-white/80 hover:text-white' }}">Home</a>
                    <a href="{{ route('layanan.list') }}" class="text-sm font-medium transition-colors {{ request()->routeIs('layanan.list') ? 'text-accent' : 'text-white/80 hover:text-white' }}">Layanan & Harga</a>
                    <a href="{{ request()->routeIs('home') ? '#kontak' : route('home').'#kontak' }}" class="text-sm font-medium text-white/80 hover:text-white transition-colors">Kontak</a>
                    <a href="{{ request()->routeIs('home') ? '#lokasi' : route('home').'#lokasi' }}" class="text-sm font-medium text-white/80 hover:text-white transition-colors">Lokasi</a>
                    <a href="{{ request()->routeIs('home') ? '#galeri' : route('home').'#galeri' }}" class="text-sm font-medium text-white/80 hover:text-white transition-colors">Galeri</a>
                </div>

                {{-- Desktop auth + CTA --}}
                <div class="hidden md:flex items-center gap-3">
                    <a href="{{ route('customer.booking.create') }}"
                       class="px-4 py-2 rounded-lg bg-accent hover:bg-accent-hover text-white text-sm font-bold transition-colors shadow-sm">
                        Booking Sekarang
                    </a>
                    @auth
                        <div class="relative" x-data="{ menu: false }">
                            <button @click="menu = !menu"
                                    class="flex items-center gap-2 px-3 py-1.5 rounded-lg bg-white/10 hover:bg-white/20 text-white text-sm font-medium transition-colors">
                                <span class="w-6 h-6 rounded-full bg-accent/40 text-white font-bold text-xs flex items-center justify-center">{{ substr(auth()->user()->name, 0, 1) }}</span>
                                <span class="max-w-[100px] truncate">{{ auth()->user()->name }}</span>
                            </button>
                            <div x-show="menu" @click.away="menu = false" x-transition
                                 class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-xl border border-warmgray-200 py-1 text-sm z-50" style="display:none">
                                @if(auth()->user()->hasRole('admin'))
                                    <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-primary font-semibold hover:bg-warmgray-50">Admin Panel</a>
                                @else
                                    <a href="{{ route('customer.bookings.index') }}" class="block px-4 py-2 text-warmgray-700 hover:bg-warmgray-50">Riwayat Booking</a>
                                    <a href="{{ route('customer.profile.edit') }}" class="block px-4 py-2 text-warmgray-700 hover:bg-warmgray-50">Profil Saya</a>
                                @endif
                                <hr class="border-warmgray-200 my-1">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2 text-red-600 hover:bg-red-50">Keluar</button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-medium text-white/80 hover:text-white transition-colors">Masuk</a>
                        <a href="{{ route('register') }}" class="px-3 py-1.5 rounded-lg bg-white/10 hover:bg-white/20 text-white text-sm font-medium transition-colors border border-white/20">Daftar</a>
                    @endauth
                </div>

                {{-- Mobile hamburger --}}
                <button @click="open = !open" class="md:hidden p-2 rounded-lg text-white/80 hover:text-white hover:bg-white/10">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path x-show="!open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path x-show="open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        {{-- Mobile menu --}}
        <div x-show="open" x-transition class="md:hidden bg-primary-dark border-t border-white/10 px-4 py-4 space-y-2" style="display:none">
            <a href="{{ route('home') }}" class="block py-2 text-sm font-medium text-white/80 hover:text-white">Home</a>
            <a href="{{ route('layanan.list') }}" class="block py-2 text-sm font-medium text-white/80 hover:text-white">Layanan & Harga</a>
            <a href="{{ request()->routeIs('home') ? '#kontak' : route('home').'#kontak' }}" class="block py-2 text-sm font-medium text-white/80 hover:text-white">Kontak</a>
            <a href="{{ request()->routeIs('home') ? '#lokasi' : route('home').'#lokasi' }}" class="block py-2 text-sm font-medium text-white/80 hover:text-white">Lokasi</a>
            <a href="{{ request()->routeIs('home') ? '#galeri' : route('home').'#galeri' }}" class="block py-2 text-sm font-medium text-white/80 hover:text-white">Galeri</a>
            <div class="pt-2 border-t border-white/10 space-y-2">
                <a href="{{ route('customer.booking.create') }}" class="block py-2.5 text-center rounded-lg bg-accent text-white text-sm font-bold">Booking Sekarang</a>
                @auth
                    <a href="{{ route('customer.bookings.index') }}" class="block py-2 text-sm font-medium text-white/80 hover:text-white">Riwayat Booking</a>
                    <a href="{{ route('customer.profile.edit') }}" class="block py-2 text-sm font-medium text-white/80 hover:text-white">Profil Saya</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="block w-full text-left py-2 text-sm font-medium text-red-400">Keluar</button>
                    </form>
                @else
                    <div class="flex gap-2">
                        <a href="{{ route('login') }}" class="flex-1 py-2 text-center rounded-lg bg-white/10 text-white text-sm font-medium">Masuk</a>
                        <a href="{{ route('register') }}" class="flex-1 py-2 text-center rounded-lg bg-white/20 text-white text-sm font-medium border border-white/20">Daftar</a>
                    </div>
                @endauth
            </div>
        </div>
    </nav>

    {{-- Flash messages --}}
    @if(session('success') || session('error'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full pt-4">
            @if(session('success'))
                <div class="flex items-center gap-3 p-4 rounded-xl bg-green-50 border border-green-200 text-green-800 text-sm mb-3">
                    <svg class="w-5 h-5 text-green-600 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                    <span>{{ session('success') }}</span>
                    <button onclick="this.parentElement.remove()" class="ml-auto font-bold text-green-700">×</button>
                </div>
            @endif
            @if(session('error'))
                <div class="flex items-center gap-3 p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm mb-3">
                    <svg class="w-5 h-5 text-red-600 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                    <span>{{ session('error') }}</span>
                    <button onclick="this.parentElement.remove()" class="ml-auto font-bold text-red-700">×</button>
                </div>
            @endif
        </div>
    @endif

    {{-- Content --}}
    <main class="flex-1">
        {{ $slot }}
    </main>

    {{-- Footer --}}
    <footer class="bg-primary text-white mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 pb-10 border-b border-white/10">
                <div class="space-y-3">
                    <div>
                        <img src="{{ asset('images/edo-paras-logo.png') }}" alt="Edo Paras Barber" width="518" height="268" class="w-32 h-auto rounded-md">
                    </div>
                    <p class="text-white/60 text-sm leading-relaxed">{{ config('barbershop.tagline') }}</p>
                    <p class="text-white/60 text-xs">{{ config('barbershop.alamat') }}</p>
                </div>

                <div>
                    <h4 class="text-xs font-bold uppercase tracking-widest text-white/50 mb-3">Menu</h4>
                    <ul class="space-y-2 text-sm text-white/70">
                        <li><a href="{{ route('home') }}" class="hover:text-accent transition-colors">Beranda</a></li>
                        <li><a href="{{ route('layanan.list') }}" class="hover:text-accent transition-colors">Layanan & Harga</a></li>
                        <li><a href="{{ route('customer.booking.create') }}" class="hover:text-accent transition-colors">Booking Online</a></li>
                        <li><a href="{{ request()->routeIs('home') ? '#galeri' : route('home').'#galeri' }}" class="hover:text-accent transition-colors">Galeri</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-xs font-bold uppercase tracking-widest text-white/50 mb-3">Kontak</h4>
                    <ul class="space-y-2 text-sm text-white/70">
                        <li>
                            @php
                                $waNumber = config('barbershop.whatsapp');
                                $waHref = ($waNumber && ! str_contains($waNumber, 'X')) ? $waNumber : '62895415418661';
                            @endphp
                            <a href="https://wa.me/{{ $waHref }}" target="_blank" class="flex items-center gap-2 hover:text-accent transition-colors">
                                {{-- WhatsApp ikon SVG --}}
                                <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                                WhatsApp
                            </a>
                        </li>
                        <li>
                            <a href="https://www.instagram.com/{{ config('barbershop.instagram') }}/" target="_blank" class="flex items-center gap-2 hover:text-accent transition-colors">
                                <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                                Instagram
                            </a>
                        </li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-xs font-bold uppercase tracking-widest text-white/50 mb-3">Jam Buka</h4>
                    <p class="text-sm text-white/70">{{ config('barbershop.jam_buka') }}</p>
                    <p class="text-xs text-white/40 mt-2">Reservasi online dianjurkan</p>
                </div>
            </div>
            <div class="pt-6 flex flex-col sm:flex-row items-center justify-between text-xs text-white/40 gap-2">
                <p>&copy; {{ date('Y') }} {{ config('barbershop.nama') }}. Hak cipta dilindungi.</p>
                <p>Sistem Informasi Reservasi dan Manajemen Keuangan Barbershop</p>
            </div>
        </div>
    </footer>
</body>
</html>
