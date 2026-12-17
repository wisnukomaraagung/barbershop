<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-slate-50">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Vintage Blade Barbershop') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            body { font-family: 'Plus Jakarta Sans', sans-serif; }
            .font-serif-vintage { font-family: 'Cinzel', serif; }
        </style>
    </head>
    <body class="h-full bg-gradient-to-br from-steel-50 via-white to-slate-100 text-slate-800 antialiased selection:bg-steel-500 selection:text-white">
        <div class="min-h-screen flex flex-col justify-center items-center px-4 sm:px-6 py-12 relative overflow-hidden">
            <!-- Background Glow -->
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-96 h-96 bg-steel-400/15 rounded-full blur-3xl pointer-events-none"></div>

            <div class="mb-6 text-center relative z-10">
                <a href="{{ route('home') }}" class="inline-flex flex-col items-center gap-2 group">
                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-steel-500 to-steel-700 flex items-center justify-center shadow-lg shadow-steel-500/20 group-hover:shadow-xl transition-all">
                        <svg class="w-7 h-7 text-white group-hover:scale-110 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M14.121 14.121L19 19m-7-7l7-7m-7 7l-2.879 2.879a3 3 0 11-4.242-4.242L10.758 10m3.363 4.121l-4.121-4.121m0 0L7.121 7.121a3 3 0 10-4.242 4.242L5.758 14" />
                        </svg>
                    </div>
                    <span class="font-serif-vintage tracking-wider text-xl font-bold text-slate-900 block mt-1">THE VINTAGE BLADE</span>
                    <span class="text-[10px] tracking-widest uppercase text-steel-600 font-semibold">Barbershop & Grooming</span>
                </a>
            </div>

            <div class="w-full sm:max-w-md bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-xl shadow-steel-900/5 relative z-10">
                {{ $slot }}
            </div>

            <div class="mt-6 text-center text-xs text-slate-500 relative z-10">
                <a href="{{ route('home') }}" class="text-slate-600 hover:text-steel-600 font-medium transition-colors">&larr; Kembali ke Beranda</a>
            </div>
        </div>
    </body>
</html>
