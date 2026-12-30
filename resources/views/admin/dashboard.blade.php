<x-admin-layout title="Dashboard">

{{-- Kartu statistik --}}
<div class="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4 mb-8">
    <div class="card p-4">
        <p class="text-[11px] font-semibold uppercase tracking-wider text-warmgray-500">Booking Hari Ini</p>
        <p class="text-2xl font-bold text-primary mt-1">{{ $bookingHariIni }}</p>
    </div>
    <div class="card p-4">
        <p class="text-[11px] font-semibold uppercase tracking-wider text-warmgray-500">Menunggu Konfirmasi</p>
        <p class="text-2xl font-bold {{ $menungguKonfirmasi > 0 ? 'text-amber-500' : 'text-primary' }} mt-1">{{ $menungguKonfirmasi }}</p>
    </div>
    <div class="card p-4">
        <p class="text-[11px] font-semibold uppercase tracking-wider text-warmgray-500">Pemasukan Hari Ini</p>
        <p class="text-lg font-bold text-primary mt-1.5">Rp {{ number_format($pemasukanHariIni, 0, ',', '.') }}</p>
    </div>
    <div class="card p-4">
        <p class="text-[11px] font-semibold uppercase tracking-wider text-warmgray-500">Pemasukan Bulan Ini</p>
        <p class="text-lg font-bold text-primary mt-1.5">Rp {{ number_format($pemasukanBulanIni, 0, ',', '.') }}</p>
    </div>
    <div class="card p-4">
        <p class="text-[11px] font-semibold uppercase tracking-wider text-warmgray-500">Pengeluaran Bulan Ini</p>
        <p class="text-lg font-bold text-red-600 mt-1.5">Rp {{ number_format($pengeluaranBulanIni, 0, ',', '.') }}</p>
    </div>
    <div class="card p-4">
        <p class="text-[11px] font-semibold uppercase tracking-wider text-warmgray-500">Laba Bersih Bulan Ini</p>
        <p class="text-lg font-bold mt-1.5 {{ $labaBersihBulanIni >= 0 ? 'text-green-600' : 'text-red-600' }}">
            Rp {{ number_format(abs($labaBersihBulanIni), 0, ',', '.') }}
            @if($labaBersihBulanIni < 0)<span class="text-xs font-semibold">(rugi)</span>@endif
        </p>
    </div>
</div>

{{-- Grafik --}}
<div class="card p-5 mb-8">
    <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
        <h2 class="text-sm font-semibold text-primary">Pemasukan vs Pengeluaran (6 Bulan Terakhir)</h2>
        <span class="text-[11px] text-warmgray-500">Dalam Rupiah</span>
    </div>
    <div class="h-72">
        <canvas id="grafikKeuangan"></canvas>
    </div>
</div>

{{-- Booking hari ini --}}
<div class="card p-5">
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-sm font-semibold text-primary">Daftar Reservasi Hari Ini ({{ now()->translatedFormat('d F Y') }})</h2>
        <a href="{{ route('admin.bookings.index') }}" class="text-xs font-semibold text-accent hover:text-accent-hover">Kelola Booking &rarr;</a>
    </div>

    @if($bookingsHariIni->isEmpty())
        <p class="text-sm text-warmgray-500 py-6 text-center">Belum ada reservasi untuk hari ini.</p>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-[11px] uppercase tracking-wider text-warmgray-500 border-b border-warmgray-200">
                        <th class="py-2 pr-3 font-semibold">Jam</th>
                        <th class="py-2 pr-3 font-semibold">Pelanggan</th>
                        <th class="py-2 pr-3 font-semibold hidden sm:table-cell">Layanan</th>
                        <th class="py-2 pr-3 font-semibold hidden md:table-cell">Kapster</th>
                        <th class="py-2 pr-3 font-semibold">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bookingsHariIni as $b)
                        <tr class="border-b border-warmgray-100 last:border-0">
                            <td class="py-2.5 pr-3 font-medium text-primary whitespace-nowrap">{{ substr($b->jam_mulai, 0, 5) }}</td>
                            <td class="py-2.5 pr-3 text-warmgray-700">{{ $b->customer->user->name }}</td>
                            <td class="py-2.5 pr-3 text-warmgray-700 hidden sm:table-cell">{{ $b->layanan->nama }}</td>
                            <td class="py-2.5 pr-3 text-warmgray-700 hidden md:table-cell">{{ $b->kapster->nama }}</td>
                            <td class="py-2.5 pr-3"><span class="{{ $b->badge_class }}">{{ $b->label_status }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('grafikKeuangan');
        if (!ctx) return;

        const data = @json($grafikData);
        const formatRupiahRingkas = (value) => {
            if (value >= 1000000) {
                return 'Rp ' + (value / 1000000).toLocaleString('id-ID', { maximumFractionDigits: 1 }) + ' jt';
            }
            if (value >= 1000) {
                return 'Rp ' + (value / 1000).toLocaleString('id-ID', { maximumFractionDigits: 1 }) + ' rb';
            }
            return 'Rp ' + value.toLocaleString('id-ID');
        };

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: data.map(d => d.bulan),
                datasets: [
                    {
                        label: 'Pemasukan',
                        data: data.map(d => d.pemasukan),
                        backgroundColor: '#D4AF6A',
                        hoverBackgroundColor: '#E5C78E',
                        borderRadius: 6,
                        borderSkipped: false,
                        maxBarThickness: 44,
                    },
                    {
                        label: 'Pengeluaran',
                        data: data.map(d => d.pengeluaran),
                        backgroundColor: '#B99550',
                        hoverBackgroundColor: '#CDAE70',
                        borderRadius: 6,
                        borderSkipped: false,
                        maxBarThickness: 44,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    mode: 'index',
                    intersect: false,
                },
                layout: {
                    padding: { top: 8 },
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        border: { display: false },
                        grid: { color: '#E7E5E4', drawTicks: false },
                        ticks: {
                            color: '#78716C',
                            padding: 8,
                            callback: formatRupiahRingkas,
                        },
                    },
                    x: {
                        border: { display: false },
                        grid: { display: false },
                        ticks: { color: '#78716C', padding: 8 },
                    },
                },
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            color: '#57534E',
                            usePointStyle: true,
                            pointStyle: 'rectRounded',
                            boxWidth: 10,
                            boxHeight: 10,
                            padding: 18,
                        },
                    },
                    tooltip: {
                        backgroundColor: '#1F2937',
                        padding: 12,
                        boxPadding: 6,
                        callbacks: {
                            label: (context) => context.dataset.label + ': ' + formatRupiahRingkas(context.parsed.y),
                        },
                    },
                },
            },
        });
    });
</script>

</x-admin-layout>
