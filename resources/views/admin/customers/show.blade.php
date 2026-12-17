<x-admin-layout title="Detail Pelanggan {{ $customer->user->name }} - Vintage Blade" header="Detail & Riwayat Pelanggan">
    <div class="space-y-6">
        <a href="{{ route('admin.customers.index') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-slate-500 hover:text-steel-600 transition-colors">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
            Kembali ke Daftar Pelanggan
        </a>

        <!-- Customer Summary Header Card -->
        <div class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-6">
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 rounded-2xl bg-steel-50 text-steel-700 border border-steel-200 flex items-center justify-center font-bold text-2xl uppercase">
                        {{ substr($customer->user->name, 0, 1) }}
                    </div>
                    <div>
                        <h2 class="font-serif-vintage text-2xl font-bold text-slate-900">{{ $customer->user->name }}</h2>
                        <div class="flex flex-wrap items-center gap-3 text-xs text-slate-500 mt-1">
                            <span>📧 {{ $customer->user->email }}</span>
                            <span>•</span>
                            <span>📱 WhatsApp: <strong class="text-slate-800">{{ $customer->phone ?? 'Belum ada nomor' }}</strong></span>
                            <span>•</span>
                            <span>Bergabung: {{ $customer->created_at->format('d M Y') }}</span>
                        </div>
                    </div>
                </div>

                <!-- Loyalty Status Pill -->
                <div>
                    @if($customer->is_eligible_for_discount)
                        <div class="p-3 rounded-2xl bg-steel-50 border border-steel-200 text-center">
                            <span class="text-[10px] text-steel-600 uppercase font-bold tracking-wider block">Status Reward</span>
                            <span class="font-bold text-sm text-steel-800">Eligible Diskon {{ $loyaltySetting->discount_percentage }}%</span>
                        </div>
                    @else
                        <div class="p-3 rounded-2xl bg-slate-50 border border-slate-200 text-center">
                            <span class="text-[10px] text-slate-400 uppercase font-semibold block">Total Kunjungan</span>
                            <span class="font-bold text-sm text-slate-800">{{ $customer->visit_count }} Kunjungan</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Bookings History Table -->
        <div class="bg-white border border-slate-200 rounded-3xl overflow-hidden shadow-sm">
            <div class="p-6 border-b border-slate-200 flex items-center justify-between">
                <div>
                    <h3 class="font-serif-vintage text-base font-bold text-slate-900">Riwayat Booking Pelanggan Ini</h3>
                    <p class="text-xs text-slate-500">Total riwayat: {{ $customer->bookings->count() }} booking</p>
                </div>
            </div>

            @if($customer->bookings->isEmpty())
                <div class="p-12 text-center text-xs text-slate-400">
                    Pelanggan ini belum memiliki riwayat reservasi pangkas rambut.
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-slate-600">
                        <thead class="bg-slate-50 text-xs text-slate-500 uppercase tracking-wider border-b border-slate-200">
                            <tr>
                                <th class="py-4 px-6">Kode Booking</th>
                                <th class="py-4 px-6">Layanan</th>
                                <th class="py-4 px-6">Kapster</th>
                                <th class="py-4 px-6">Jadwal Cukur</th>
                                <th class="py-4 px-6">Total Harga</th>
                                <th class="py-4 px-6">Diskon</th>
                                <th class="py-4 px-6">Status</th>
                                <th class="py-4 px-6 text-right">Detail</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($customer->bookings as $b)
                                <tr class="hover:bg-steel-50/40 transition-colors">
                                    <td class="py-4 px-6 font-mono text-xs font-bold text-steel-600">
                                        {{ $b->booking_code }}
                                    </td>
                                    <td class="py-4 px-6 font-semibold text-slate-900">
                                        {{ $b->layanan->name }}
                                    </td>
                                    <td class="py-4 px-6 text-xs text-slate-600">
                                        {{ $b->kapster->name ?? 'Siapa Saja' }}
                                    </td>
                                    <td class="py-4 px-6 text-xs text-slate-600">
                                        {{ $b->booking_date->isoFormat('D MMM Y') }} ({{ substr($b->booking_time, 0, 5) }} WIB)
                                    </td>
                                    <td class="py-4 px-6 font-bold text-slate-900">
                                        {{ $b->formatted_total_price }}
                                    </td>
                                    <td class="py-4 px-6 text-xs">
                                        @if($b->discount_applied)
                                            <span class="text-emerald-600 font-semibold">
                                                - Rp {{ number_format($b->discount_amount, 0, ',', '.') }}
                                            </span>
                                        @else
                                            <span class="text-slate-400">-</span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-6">
                                        <span class="inline-flex px-2.5 py-1 rounded-full text-[11px] font-semibold {{ $b->status_badge_class }}">
                                            {{ $b->status }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-6 text-right">
                                        <a href="{{ route('admin.bookings.show', $b) }}" class="text-xs text-steel-600 hover:underline font-semibold">
                                            Buka &rarr;
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</x-admin-layout>
