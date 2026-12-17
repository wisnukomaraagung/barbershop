<x-admin-layout title="Kelola Pelanggan & Loyalty - Admin Vintage Blade" header="Kelola Pelanggan & Program Loyalty">
    <div class="space-y-8">
        <!-- Loyalty Settings Control Card -->
        <div class="rounded-3xl bg-gradient-to-r from-steel-600 via-steel-700 to-steel-800 text-white p-6 sm:p-8 shadow-lg shadow-steel-900/10">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                <div class="space-y-2 max-w-xl">
                    <div class="flex items-center gap-2">
                        <span class="p-1.5 rounded-lg bg-white/15 text-white text-sm">⚙️</span>
                        <h2 class="font-serif-vintage text-lg font-bold text-white tracking-wide">PENGATURAN PROGRAM LOYALTY</h2>
                    </div>
                    <p class="text-xs text-steel-100 leading-relaxed">
                        Aturan sistem: Setiap kali customer menyelesaikan booking, counter kunjungan bertambah 1. Ketika mencapai kelipatan kunjungan yang ditentukan di bawah, status customer otomatis menjadi <strong class="text-white">Eligible Diskon</strong> pada booking berikutnya.
                    </p>
                </div>

                <!-- Update Settings Form -->
                <form method="POST" action="{{ route('admin.customers.loyalty') }}" class="flex flex-wrap items-end gap-3 bg-white/10 backdrop-blur-sm p-4 rounded-2xl border border-white/20">
                    @csrf
                    <div>
                        <label for="visit_interval" class="block text-[10px] text-steel-100 uppercase font-semibold mb-1">Kelipatan Kunjungan</label>
                        <div class="flex items-center gap-2">
                            <input type="number" id="visit_interval" name="visit_interval" value="{{ old('visit_interval', $loyaltySetting->visit_interval) }}" min="1" max="100" required
                                class="w-24 bg-white border border-steel-200 rounded-xl px-3 py-2 text-xs font-bold text-steel-700 focus:outline-none focus:border-steel-400">
                            <span class="text-xs text-steel-100">Kunjungan</span>
                        </div>
                    </div>

                    <div>
                        <label for="discount_percentage" class="block text-[10px] text-steel-100 uppercase font-semibold mb-1">Besaran Diskon</label>
                        <div class="flex items-center gap-2">
                            <input type="number" id="discount_percentage" name="discount_percentage" value="{{ old('discount_percentage', (float) $loyaltySetting->discount_percentage) }}" min="1" max="100" step="0.5" required
                                class="w-24 bg-white border border-steel-200 rounded-xl px-3 py-2 text-xs font-bold text-steel-700 focus:outline-none focus:border-steel-400">
                            <span class="text-xs text-steel-100">%</span>
                        </div>
                    </div>

                    <button type="submit" class="px-5 py-2 rounded-xl bg-white hover:bg-steel-50 text-steel-700 font-bold text-xs shadow-md transition-all">
                        Simpan Aturan
                    </button>
                </form>
            </div>
        </div>

        <!-- Filter & Search Pelanggan -->
        <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm">
            <form method="GET" action="{{ route('admin.customers.index') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-end">
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Cari Nama / Email / No. WhatsApp</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Ketik kata kunci..."
                        class="w-full bg-white border border-slate-300 rounded-xl px-4 py-2.5 text-xs text-slate-900 placeholder-slate-400 focus:outline-none focus:border-steel-500 focus:ring-2 focus:ring-steel-500/20">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Status Diskon</label>
                    <select name="status" onchange="this.form.submit()"
                        class="w-full bg-white border border-slate-300 rounded-xl px-4 py-2.5 text-xs text-slate-900 focus:outline-none focus:border-steel-500 focus:ring-2 focus:ring-steel-500/20">
                        <option value="">Semua Status</option>
                        <option value="eligible" {{ request('status') === 'eligible' ? 'selected' : '' }}>Eligible Diskon (Siap Pakai)</option>
                        <option value="not_eligible" {{ request('status') === 'not_eligible' ? 'selected' : '' }}>Belum Eligible</option>
                    </select>
                </div>
            </form>
        </div>

        <!-- Customers Table -->
        <div class="bg-white border border-slate-200 rounded-3xl overflow-hidden shadow-sm">
            <div class="p-6 border-b border-slate-200 flex items-center justify-between">
                <div>
                    <h2 class="font-serif-vintage text-base font-bold text-slate-900">Daftar Pelanggan Terdaftar</h2>
                    <p class="text-xs text-slate-500">Total data pelanggan: {{ $customers->total() }} customer</p>
                </div>
            </div>

            @if($customers->isEmpty())
                <div class="p-12 text-center text-xs text-slate-400">
                    Tidak ditemukan data pelanggan yang sesuai pencarian.
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-slate-600">
                        <thead class="bg-slate-50 text-xs text-slate-500 uppercase tracking-wider border-b border-slate-200">
                            <tr>
                                <th class="py-4 px-6">Pelanggan</th>
                                <th class="py-4 px-6">Kontak / WhatsApp</th>
                                <th class="py-4 px-6">Total Kunjungan Selesai</th>
                                <th class="py-4 px-6">Progress Menuju Diskon</th>
                                <th class="py-4 px-6">Status Eligible Diskon</th>
                                <th class="py-4 px-6 text-right">Riwayat Booking</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($customers as $c)
                                <tr class="hover:bg-steel-50/40 transition-colors">
                                    <td class="py-4 px-6">
                                        <div class="flex items-center gap-3">
                                            <div class="w-9 h-9 rounded-xl bg-steel-50 text-steel-700 border border-steel-200 flex items-center justify-center font-bold text-xs uppercase">
                                                {{ substr($c->user->name, 0, 1) }}
                                            </div>
                                            <div>
                                                <a href="{{ route('admin.customers.show', $c) }}" class="font-bold text-slate-900 hover:text-steel-600 block transition-colors">
                                                    {{ $c->user->name }}
                                                </a>
                                                <span class="text-xs text-slate-400">{{ $c->user->email }}</span>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="py-4 px-6 text-xs text-slate-600">
                                        {{ $c->phone ?? '-' }}
                                    </td>

                                    <td class="py-4 px-6">
                                        <span class="font-bold text-slate-900">{{ $c->visit_count }} kali</span>
                                        <span class="text-[10px] text-slate-400 block">kunjungan tercatat</span>
                                    </td>

                                    <td class="py-4 px-6">
                                        @php
                                            $interval = max(1, $loyaltySetting->visit_interval);
                                            $curr = $c->visit_count % $interval;
                                            $needed = $interval - $curr;
                                        @endphp
                                        <div class="space-y-1 w-36">
                                            <div class="flex justify-between text-[10px] text-slate-500">
                                                <span>{{ $curr }} / {{ $interval }}</span>
                                                <span>{{ $c->is_eligible_for_discount ? '100%' : round(($curr / $interval) * 100) . '%' }}</span>
                                            </div>
                                            <div class="w-full bg-slate-200 rounded-full h-1.5 overflow-hidden">
                                                <div class="bg-steel-500 h-1.5 rounded-full" style="width: {{ $c->is_eligible_for_discount ? '100%' : (($curr / $interval) * 100) }}%"></div>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="py-4 px-6">
                                        @if($c->is_eligible_for_discount)
                                            <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-steel-50 text-steel-700 border border-steel-200 inline-flex items-center gap-1">
                                                ★ Ya (Diskon {{ $loyaltySetting->discount_percentage }}%)
                                            </span>
                                        @else
                                            <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-slate-100 text-slate-500">
                                                Tidak (Kurang {{ $needed }}x lagi)
                                            </span>
                                        @endif
                                    </td>

                                    <td class="py-4 px-6 text-right">
                                        <a href="{{ route('admin.customers.show', $c) }}" class="px-3 py-1.5 rounded-lg bg-steel-50 hover:bg-steel-500 text-steel-700 hover:text-white border border-steel-200 text-xs font-semibold transition-colors inline-flex items-center gap-1">
                                            Lihat Riwayat &rarr;
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="p-6 border-t border-slate-200">
                    {{ $customers->links() }}
                </div>
            @endif
        </div>
    </div>
</x-admin-layout>
