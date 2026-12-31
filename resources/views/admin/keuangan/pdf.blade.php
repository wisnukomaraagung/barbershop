<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Keuangan</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #202020; }
        .header { margin-bottom: 20px; border-bottom: 3px solid #C9A227; padding-bottom: 12px; }
        .header h1 { font-size: 16px; margin: 0; color: #111111; }
        .header p { margin: 2px 0; font-size: 11px; color: #6B6B6B; }
        .periode { background: #F7F5EF; border: 1px solid #D8C98A; border-radius: 6px; padding: 8px 12px; margin-bottom: 14px; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
        th { background: #111111; color: #F5C843; padding: 6px 8px; text-align: left; font-size: 10px; }
        td { padding: 5px 8px; border-bottom: 1px solid #E0E0DC; font-size: 10.5px; }
        .right { text-align: right; }
        .masuk { color: #1a7a3c; }
        .keluar { color: #b91c1c; }
        .totals { width: 55%; margin-left: auto; }
        .totals td { border: none; padding: 4px 8px; font-size: 12px; }
        .totals .label { color: #6B6B6B; }
        .grand td { border-top: 2px solid #C9A227; font-weight: bold; font-size: 13px; padding-top: 6px; }
        .footer { margin-top: 24px; font-size: 9.5px; color: #6B6B6B; text-align: center; border-top: 1px solid #E0E0DC; padding-top: 8px; }
    </style>
</head>
<body>
    <div class="header">
        @php
            $logoPath = public_path('images/edo-paras-logo.png');
            $logoBase64 = is_file($logoPath) ? 'data:image/png;base64,'.base64_encode(file_get_contents($logoPath)) : null;
        @endphp
        <table style="width:100%;margin-bottom:0;">
            <tr>
                @if($logoBase64)
                    <td style="width:90px;border:none;padding:0;"><img src="{{ $logoBase64 }}" style="width:80px;height:auto;"></td>
                @endif
                <td style="border:none;padding:0;">
                    <h1>LAPORAN KEUANGAN</h1>
                    <h2 style="font-size:13px;margin:4px 0;color:#111111;">{{ config('barbershop.nama') }}</h2>
                    <p>{{ config('barbershop.alamat') }}</p>
                </td>
            </tr>
        </table>
    </div>

    <div class="periode">
        <strong>Periode:</strong>
        @if($mulai && $selesai)
            {{ \Carbon\Carbon::parse($mulai)->translatedFormat('d F Y') }} s.d. {{ \Carbon\Carbon::parse($selesai)->translatedFormat('d F Y') }}
        @elseif($mulai)
            Mulai {{ \Carbon\Carbon::parse($mulai)->translatedFormat('d F Y') }}
        @elseif($selesai)
            Sampai {{ \Carbon\Carbon::parse($selesai)->translatedFormat('d F Y') }}
        @else
            Seluruh waktu
        @endif
        @if($tipe)
            &middot; Hanya {{ ucfirst($tipe) }}
        @endif
        &nbsp;&nbsp;|&nbsp;&nbsp; <strong>Dicetak:</strong> {{ $dibuatPada }} WIB
    </div>

    <table>
        <thead>
            <tr>
                <th style="width:4%">No</th>
                <th style="width:12%">Tanggal</th>
                <th style="width:12%">Tipe</th>
                <th style="width:16%">Kategori</th>
                <th style="width:26%">Keterangan</th>
                <th style="width:18%" class="right">Jumlah</th>
                <th style="width:12%">Sumber</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transaksi as $trx)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $trx->tanggal->format('d/m/Y') }}</td>
                    <td class="{{ $trx->tipe === 'pemasukan' ? 'masuk' : 'keluar' }}">{{ ucfirst($trx->tipe) }}</td>
                    <td>{{ $trx->kategori }}</td>
                    <td>{{ $trx->keterangan ?? '-' }}</td>
                    <td class="right {{ $trx->tipe === 'pemasukan' ? 'masuk' : 'keluar' }}">
                        {{ $trx->tipe === 'pemasukan' ? '+' : '-' }} Rp {{ number_format($trx->jumlah, 0, ',', '.') }}
                    </td>
                    <td>{{ $trx->sumber === 'reservasi' ? 'Otomatis' : 'Manual' }}</td>
                </tr>
            @empty
                <tr><td colspan="7" style="text-align:center;">Tidak ada transaksi pada periode ini.</td></tr>
            @endforelse
        </tbody>
    </table>

    <table class="totals">
        <tr>
            <td class="label">Total Pemasukan</td>
            <td class="right masuk"><strong>Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</strong></td>
        </tr>
        <tr>
            <td class="label">Total Pengeluaran</td>
            <td class="right keluar"><strong>Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</strong></td>
        </tr>
        <tr class="grand">
            <td>LABA BERSIH</td>
            <td class="right"><strong>Rp {{ number_format($labaBersih, 0, ',', '.') }}</strong></td>
        </tr>
    </table>

    <div class="footer">
        Laba Bersih = Total Pemasukan &minus; Total Pengeluaran.
        Transaksi bersumber Otomatis dibuat sistem saat reservasi ditandai Selesai dan tidak dapat diubah.
    </div>
</body>
</html>
