<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Masuk' }} – Barbershop Edo Paras</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-primary flex flex-col items-center justify-center p-4"
      style="background-image: linear-gradient(rgba(17, 17, 17, 0.78), rgba(17, 17, 17, 0.82)), url('{{ asset('images/barbershop-hero.jpg') }}'); background-size: cover; background-position: center 45%; background-attachment: fixed;">

    {{-- Logo / Link ke home --}}
    <a href="{{ route('home') }}" class="mb-8">
        <img src="{{ asset('images/edo-paras-logo.png') }}" alt="Edo Paras Barber" width="518" height="268" class="w-44 h-auto rounded-lg shadow-lg">
    </a>

    {{-- Card utama --}}
    <div class="w-full max-w-md bg-card/95 backdrop-blur-sm rounded-2xl shadow-2xl border border-warmgray-200 p-8">
        {{ $slot }}
    </div>

    <p class="mt-6 text-xs text-white/70 text-center">
        &copy; {{ date('Y') }} {{ config('barbershop.nama') }} – Rancaekek
    </p>
</body>
</html>
