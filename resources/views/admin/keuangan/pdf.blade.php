<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Keuangan Barbershop</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 11px;
            color: #1a1a1a;
            line-height: 1.4;
            margin: 0;
            padding: 20px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #333;
            padding-bottom: 12px;
            margin-bottom: 16px;
        }
        .header h1 {
            margin: 0 0 4px 0;
            font-size: 18px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #111;
        }
        .header p {
            margin: 0;
            color: #666;
            font-size: 10px;
        }
        .summary-box {
            width: 100%;
            margin-bottom: 20px;
            border-collapse: collapse;
        }
        .summary-box td {
            padding: 10px;
            border: 1px solid #ddd;
            background-color: #f9f9f9;
        }
        .summary-title {
            font-size: 9px;
            text-transform: uppercase;
            color: #666;
            font-weight: bold;
        }
        .summary-val {
            font-size: 14px;
            font-weight: bold;
            margin-top: 4px;
        }
        .income { color: #047857; }
        .expense { color: #b91c1c; }
        .net { color: #1d4ed8; }

        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        table.data-table th, table.data-table td {
            border: 1px solid #ccc;
            padding: 6px 8px;
            text-align: left;
        }
        table.data-table th {
            background-color: #2b2b2b;
            color: #ffffff;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        table.data-table tr:nth-child(even) {
            background-color: #f8f8f8;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .footer {
            margin-top: 25px;
            text-align: right;
            font-size: 9px;
            color: #777;
            border-top: 1px solid #ddd;
            padding-top: 8px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>THE VINTAGE BLADE BARBERSHOP</h1>
        <p>Jl. Senopati No. 88, Kebayoran Baru, Jakarta Selatan | Telp: +62 812-3456-7890</p>
        <p style="margin-top: 4px; font-weight: bold; color: #333;">
            LAPORAN KAS & KEUANGAN
            @if($startDate || $endDate)
                (Periode: {{ $startDate ?? 'Awal' }} s/d {{ $endDate ?? 'Sekarang' }})
            @endif
        </p>
    </div>

    <!-- Summary Box -->
    <table class="summary-box">
        <tr>
            <td width="33%">
                <div class="summary-title">TOTAL PEMASUKAN</div>
                <div class="summary-val income">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</div>
            </td>
            <td width="33%">
                <div class="summary-title">TOTAL PENGELUARAN</div>
                <div class="summary-val expense">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</div>
            </td>
            <td width="34%">
                <div class="summary-title">ARUS KAS BERSIH (NET)</div>
                <div class="summary-val net">Rp {{ number_format($net, 0, ',', '.') }}</div>
            </td>
        </tr>
    </table>

    <!-- Data Table -->
    <table class="data-table">
        <thead>
            <tr>
                <th width="5%" class="text-center">No</th>
                <th width="12%">Tanggal</th>
                <th width="12%">Tipe</th>
                <th width="20%">Kategori</th>
                <th>Keterangan / Ref Booking</th>
                <th width="18%" class="text-right">Nominal (IDR)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transaksi as $index => $row)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $row->transaction_date->format('d/m/Y') }}</td>
                    <td>
                        <strong style="color: {{ $row->type === 'pemasukan' ? '#047857' : '#b91c1c' }};">
                            {{ ucfirst($row->type) }}
                        </strong>
                    </td>
                    <td>{{ $row->category }}</td>
                    <td>
                        {{ $row->description ?? '-' }}
                        @if($row->booking)
                            <br><small style="color: #666;">(Ref: {{ $row->booking->booking_code }})</small>
                        @endif
                    </td>
                    <td class="text-right" style="font-weight: bold; color: {{ $row->type === 'pemasukan' ? '#047857' : '#b91c1c' }};">
                        {{ $row->type === 'pemasukan' ? '+' : '-' }} Rp {{ number_format($row->amount, 0, ',', '.') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center" style="padding: 15px; color: #888;">
                        Tidak ada transaksi keuangan pada periode ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Laporan dicetak otomatis oleh Sistem Informasi Vintage Blade Barbershop pada {{ $generatedAt }}</p>
    </div>
</body>
</html>
