<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Admin' }} – Sistem Informasi Reservasi dan Manajemen Keuangan Barbershop</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full bg-warmgray-50 text-warmgray-900 antialiased" x-data="{ sidebarOpen: false }">

    {{-- Mobile backdrop --}}
    <div x-show="sidebarOpen" @click="sidebarOpen = false"
         x-transition:enter="transition-opacity ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-40 bg-black/40 lg:hidden" style="display:none;"></div>

    {{-- Sidebar --}}
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
           class="fixed inset-y-0 left-0 z-50 w-64 bg-primary flex flex-col transition-transform duration-300 ease-in-out">

        {{-- Brand --}}
        <div class="h-16 flex items-center px-4 border-b border-primary-dark/60 flex-shrink-0">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2">
                <img src="{{ asset('images/edo-paras-logo.png') }}" alt="Edo Paras Barber" width="518" height="268" class="w-28 h-auto rounded-md">
                <span class="text-accent text-[10px] uppercase tracking-wider">Admin Panel</span>
            </a>
            <button @click="sidebarOpen = false" class="ml-auto lg:hidden text-white/60 hover:text-white p-1">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
            </button>
        </div>

        {{-- Nav links --}}
        <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-1">
            @php
                $navItems = [
                    ['route' => 'admin.dashboard',      'icon' => 'M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z', 'label' => 'Dashboard', 'match' => 'admin.dashboard'],
                    ['route' => 'admin.bookings.index', 'icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z', 'label' => 'Kelola Booking', 'match' => 'admin.bookings.*'],
                    ['route' => 'admin.layanans.index', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2', 'label' => 'Kelola Layanan', 'match' => 'admin.layanans.*'],
                    ['route' => 'admin.kapsters.index', 'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0', 'label' => 'Kelola Kapster', 'match' => 'admin.kapsters.*'],
                    ['route' => 'admin.keuangan.index', 'icon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1', 'label' => 'Keuangan', 'match' => 'admin.keuangan.*'],
                    ['route' => 'admin.customers.index', 'icon' => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197', 'label' => 'Kelola Pelanggan', 'match' => 'admin.customers.*'],
                    ['route' => 'admin.profile.edit', 'icon' => 'M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z', 'label' => 'Profil Admin', 'match' => 'admin.profile.*'],
                ];
            @endphp

            @foreach($navItems as $item)
                @php $aktif = request()->routeIs($item['match']); @endphp
                <a href="{{ route($item['route']) }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors
                          {{ $aktif ? 'bg-accent text-white' : 'text-white/70 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="{{ $item['icon'] }}" />
                    </svg>
                    <span>{{ $item['label'] }}</span>
                    @if($item['match'] === 'admin.bookings.*')
                        @php $pending = $menungguKonfirmasi ?? \App\Models\Booking::where('status','menunggu_konfirmasi')->count(); @endphp
                        @if($pending > 0)
                            <span class="ml-auto text-[10px] font-bold bg-red-500 text-white rounded-full px-1.5 py-0.5">{{ $pending }}</span>
                        @endif
                    @endif
                </a>
            @endforeach
        </nav>

        {{-- User info --}}
        <div class="p-3 border-t border-primary-dark/60 flex-shrink-0">
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.profile.edit') }}" class="flex items-center gap-3 flex-1 min-w-0 group" title="Kelola Profil Admin">
                    <div class="w-8 h-8 rounded-full bg-accent/20 text-accent font-bold text-sm flex items-center justify-center flex-shrink-0">
                        {{ substr(auth()->user()->name, 0, 1) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-white group-hover:text-accent text-xs font-semibold truncate transition-colors">{{ auth()->user()->name }}</p>
                        <p class="text-white/50 text-[10px] truncate">{{ auth()->user()->no_hp ?? 'Admin' }}</p>
                    </div>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" title="Keluar" class="text-white/50 hover:text-red-400 transition-colors p-1">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
                    </button>
                </form>
            </div>
            <a href="{{ route('home') }}" target="_blank"
               class="mt-2 flex items-center justify-center gap-1.5 w-full py-1.5 px-2 rounded text-[10px] font-medium text-white/60 hover:text-white hover:bg-white/10 transition-colors border border-white/10">
                <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" /></svg>
                Lihat Halaman Publik
            </a>
        </div>
    </aside>

    {{-- Main area --}}
    <div class="lg:pl-64 flex flex-col min-h-screen">
        {{-- Top bar --}}
        <header class="sticky top-0 z-30 h-14 bg-white border-b border-warmgray-200 flex items-center px-4 sm:px-6 gap-4 shadow-sm">
            <button @click="sidebarOpen = true" class="lg:hidden p-1.5 rounded-lg text-warmgray-600 hover:bg-warmgray-100">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" /></svg>
            </button>
            <h1 class="text-base font-semibold text-primary truncate">{{ $title ?? 'Dashboard' }}</h1>
            <div class="ml-auto flex items-center gap-3 text-xs text-warmgray-500">
                <span class="hidden sm:inline">{{ now()->isoFormat('dddd, D MMMM Y') }}</span>
            </div>
        </header>

        {{-- Content --}}
        <main class="flex-1 p-4 sm:p-6 max-w-7xl w-full mx-auto">
            @if(session('success'))
                <div class="mb-5 flex items-center gap-3 p-4 rounded-xl bg-green-50 border border-green-200 text-green-800 text-sm">
                    <svg class="w-5 h-5 text-green-600 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                    <span>{{ session('success') }}</span>
                    <button onclick="this.parentElement.remove()" class="ml-auto text-green-600 hover:text-green-800 font-bold">×</button>
                </div>
            @endif
            @if(session('error'))
                <div class="mb-5 flex items-center gap-3 p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm">
                    <svg class="w-5 h-5 text-red-600 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                    <span>{{ session('error') }}</span>
                    <button onclick="this.parentElement.remove()" class="ml-auto text-red-600 hover:text-red-800 font-bold">×</button>
                </div>
            @endif

            {{ $slot }}
        </main>
    </div>
</body>
</html>
