<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Bukti Reservasi {{ $booking->kode_booking }}</title>
    <style>
        /* Tampilan hemat tinta: hitam-putih, border tipis, tanpa blok gelap besar */
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #202020; }
        .wrap { max-width: 640px; margin: 0 auto; }
        .kop { border-bottom: 3px solid #C9A227; padding-bottom: 8px; margin-bottom: 14px; }
        .kop h1 { font-size: 15px; margin: 0; }
        .kop p { margin: 2px 0 0; font-size: 10px; color: #6B6B6B; }
        .kop .judul { text-align: right; }
        .kode { text-align: center; margin: 14px 0 16px; }
        .kode span { display: block; font-size: 9px; letter-spacing: 2px; color: #6B6B6B; text-transform: uppercase; }
        .kode strong { font-size: 20px; letter-spacing: 3px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border-bottom: 1px solid #BFBFBF; padding: 6px 4px; text-align: left; vertical-align: top; }
        th { width: 38%; font-weight: normal; color: #6B6B6B; }
        td { font-weight: bold; }
        .coret { text-decoration: line-through; color: #9a9a9a; font-weight: normal; }
        .laba td { border-top: 1.5px solid #C9A227; border-bottom: none; font-size: 13px; }
        .catatan { margin-top: 18px; border: 1px dashed #6B6B6B; border-radius: 6px; padding: 8px 10px; font-size: 11px; }
        .status { font-size: 10px; border: 1px solid #1F1F1F; border-radius: 10px; padding: 2px 8px; }
        .footer { margin-top: 26px; border-top: 1px solid #BFBFBF; padding-top: 6px; font-size: 9px; color: #6B6B6B; text-align: center; }
    </style>
</head>
<body>
<div class="wrap">

    @php
        $logoPath = public_path('images/edo-paras-logo.png');
        $logoBase64 = is_file($logoPath) ? 'data:image/png;base64,'.base64_encode(file_get_contents($logoPath)) : null;
    @endphp
    <table class="kop" style="border-collapse:collapse;width:100%;">
        <tr>
            @if($logoBase64)
                <td style="width:90px;border:none;padding:0;"><img src="{{ $logoBase64 }}" style="width:80px;height:auto;"></td>
            @endif
            <td style="border:none;padding:0;">
                <h1>{{ config('barbershop.nama') }}</h1>
                <p>{{ config('barbershop.alamat') }}</p>
            </td>
            <td class="judul" style="border:none;padding:0;width:150px;">
                <h1 style="font-size:12px;">BUKTI RESERVASI</h1>
                <p>Status: {{ $booking->label_status }}</p>
            </td>
        </tr>
    </table>

    <div class="kode">
        <span>Kode Booking</span>
        <strong>{{ $booking->kode_booking }}</strong>
    </div>

    <table>
        <tr>
            <th>Nama Pelanggan</th>
            <td>{{ $booking->customer->user->name }}</td>
        </tr>
        <tr>
            <th>No. HP</th>
            <td>{{ $booking->customer->no_hp ?? '-' }}</td>
        </tr>
        <tr>
            <th>Layanan</th>
            <td>{{ $booking->layanan->nama }}</td>
        </tr>
        <tr>
            <th>Kapster</th>
            <td>{{ $booking->kapster->nama }}</td>
        </tr>
        <tr>
            <th>Tanggal</th>
            <td>{{ $booking->tanggal->translatedFormat('l, d F Y') }}</td>
        </tr>
        <tr>
            <th>Jam</th>
            <td>{{ substr($booking->jam_mulai, 0, 5) }} - {{ substr($booking->jam_selesai, 0, 5) }} WIB</td>
        </tr>
        <tr>
            <th>Harga Awal</th>
            <td class="{{ $booking->pakai_diskon ? 'coret' : '' }}">Rp {{ number_format($booking->harga_awal, 0, ',', '.') }}</td>
        </tr>
        @if($booking->pakai_diskon)
            <tr>
                <th>Diskon Loyalitas ({{ rtrim(rtrim(number_format($booking->diskon_persen, 2), '0'), '.') }}%)</th>
                <td>- Rp {{ number_format($booking->diskon_nominal, 0, ',', '.') }}</td>
            </tr>
        @endif
        <tr class="laba">
            <th>Harga Akhir</th>
            <td>Rp {{ number_format($booking->harga_akhir, 0, ',', '.') }}</td>
        </tr>
    </table>

    <div class="catatan">
        <strong>Tunjukkan bukti ini kepada kapster.</strong>
        Bukti ini sah sebagai bukti reservasi Anda di Barbershop Edo Paras.
    </div>

    <div class="footer">
        Dicetak pada {{ now()->translatedFormat('d F Y, H:i') }} WIB &middot; {{ config('barbershop.nama') }}
    </div>
</div>
</body>
</html>
