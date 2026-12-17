<x-admin-layout title="Keuangan & Kas - Admin Vintage Blade" header="Laporan Keuangan & Kas Barbershop">
    <div class="space-y-8" x-data="{ addModal: false }">
        <!-- Top Stats Row -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
            <!-- Saldo Kas Terkini -->
            <div class="p-6 rounded-3xl bg-white border border-slate-200 shadow-sm">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider block">Saldo Kas Terkini</span>
                <span class="font-serif-vintage text-3xl font-bold mt-2 block {{ $saldoKasTerkini >= 0 ? 'text-slate-900' : 'text-rose-600' }}">
                    Rp {{ number_format($saldoKasTerkini, 0, ',', '.') }}
                </span>
                <span class="text-[11px] text-slate-400 mt-2 block">Saldo akumulatif keseluruhan kas</span>
            </div>

            <!-- Total Pemasukan (Filter) -->
            <div class="p-6 rounded-3xl bg-white border border-slate-200 shadow-sm">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider block">Total Pemasukan (Sesuai Filter)</span>
                <span class="font-serif-vintage text-3xl font-bold text-emerald-600 mt-2 block">
                    + Rp {{ number_format($totalPemasukan, 0, ',', '.') }}
                </span>
                <span class="text-[11px] text-slate-400 mt-2 block">Booking selesai & kas masuk</span>
            </div>

            <!-- Total Pengeluaran (Filter) -->
            <div class="p-6 rounded-3xl bg-white border border-slate-200 shadow-sm">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider block">Total Pengeluaran (Sesuai Filter)</span>
                <span class="font-serif-vintage text-3xl font-bold text-rose-600 mt-2 block">
                    - Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}
                </span>
                <span class="text-[11px] text-slate-400 mt-2 block">Beli alat, sewa, gaji & operasional</span>
            </div>
        </div>

        <!-- Controls: Filter & Export Buttons -->
        <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm space-y-4">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 border-b border-slate-100 pb-4">
                <div>
                    <h2 class="font-serif-vintage text-base font-bold text-slate-900">Filter & Export Laporan</h2>
                    <p class="text-xs text-slate-500">Pilih rentang periode atau jenis transaksi untuk diunduh ke format Excel & PDF.</p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <!-- Tambah Manual Button -->
                    <button @click="addModal = true" class="px-4 py-2.5 rounded-xl bg-steel-500 hover:bg-steel-600 text-white font-bold text-xs shadow-sm transition-all flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                        Catat Transaksi Manual
                    </button>

                    <!-- Export Excel -->
                    <a href="{{ route('admin.keuangan.excel', request()->all()) }}" class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-xs transition-colors flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" /></svg>
                        Export Excel
                    </a>

                    <!-- Export PDF -->
                    <a href="{{ route('admin.keuangan.pdf', request()->all()) }}" class="px-4 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-semibold text-xs transition-colors flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" /></svg>
                        Export PDF
                    </a>
                </div>
            </div>

            <!-- Filter Inputs -->
            <form method="GET" action="{{ route('admin.keuangan.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 items-end">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Dari Tanggal</label>
                    <input type="date" name="start_date" value="{{ $startDate }}"
                        class="w-full bg-white border border-slate-300 rounded-xl px-3 py-2 text-xs text-slate-900 focus:outline-none focus:border-steel-500 focus:ring-2 focus:ring-steel-500/20">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Sampai Tanggal</label>
                    <input type="date" name="end_date" value="{{ $endDate }}"
                        class="w-full bg-white border border-slate-300 rounded-xl px-3 py-2 text-xs text-slate-900 focus:outline-none focus:border-steel-500 focus:ring-2 focus:ring-steel-500/20">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Jenis Transaksi</label>
                    <select name="type" class="w-full bg-white border border-slate-300 rounded-xl px-3 py-2 text-xs text-slate-900 focus:outline-none focus:border-steel-500 focus:ring-2 focus:ring-steel-500/20">
                        <option value="">Semua Jenis</option>
                        <option value="pemasukan" {{ $type === 'pemasukan' ? 'selected' : '' }}>Pemasukan Kas</option>
                        <option value="pengeluaran" {{ $type === 'pengeluaran' ? 'selected' : '' }}>Pengeluaran Kas</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Kategori</label>
                    <input type="text" name="category" value="{{ $category }}" placeholder="Cth: Beli Alat, Gaji..."
                        class="w-full bg-white border border-slate-300 rounded-xl px-3 py-2 text-xs text-slate-900 placeholder-slate-400 focus:outline-none focus:border-steel-500 focus:ring-2 focus:ring-steel-500/20">
                </div>

                <div class="flex gap-2">
                    <button type="submit" class="flex-1 py-2 rounded-xl bg-steel-500 hover:bg-steel-600 text-white font-bold text-xs transition-colors">
                        Terapkan
                    </button>
                    <a href="{{ route('admin.keuangan.index') }}" class="px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition-colors">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- Transactions Table -->
        <div class="bg-white border border-slate-200 rounded-3xl overflow-hidden shadow-sm">
            <div class="p-6 border-b border-slate-200 flex items-center justify-between">
                <div>
                    <h2 class="font-serif-vintage text-base font-bold text-slate-900">Mutasi Kas Masuk & Keluar</h2>
                    <p class="text-xs text-slate-500">Total catatan: {{ $transaksi->total() }} baris transaksi</p>
                </div>
            </div>

            @if($transaksi->isEmpty())
                <div class="p-12 text-center text-xs text-slate-400">
                    Tidak ada transaksi kas yang sesuai filter.
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-slate-600">
                        <thead class="bg-slate-50 text-xs text-slate-500 uppercase tracking-wider border-b border-slate-200">
                            <tr>
                                <th class="py-4 px-6">Tanggal</th>
                                <th class="py-4 px-6">Jenis</th>
                                <th class="py-4 px-6">Kategori</th>
                                <th class="py-4 px-6">Keterangan / Ref</th>
                                <th class="py-4 px-6">Nominal (IDR)</th>
                                <th class="py-4 px-6">Dicatat Oleh</th>
                                <th class="py-4 px-6 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($transaksi as $item)
                                <tr class="hover:bg-steel-50/40 transition-colors">
                                    <td class="py-4 px-6 text-xs text-slate-700 font-medium">
                                        {{ $item->transaction_date->format('d/m/Y') }}
                                    </td>

                                    <td class="py-4 px-6">
                                        @if($item->type === 'pemasukan')
                                            <span class="px-2.5 py-1 text-[11px] font-semibold rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                + Pemasukan
                                            </span>
                                        @else
                                            <span class="px-2.5 py-1 text-[11px] font-semibold rounded-full bg-rose-50 text-rose-700 border border-rose-200">
                                                - Pengeluaran
                                            </span>
                                        @endif
                                    </td>

                                    <td class="py-4 px-6 text-xs font-semibold text-slate-900">
                                        {{ $item->category }}
                                    </td>

                                    <td class="py-4 px-6 text-xs text-slate-600">
                                        <p class="max-w-xs">{{ $item->description ?? '-' }}</p>
                                        @if($item->booking)
                                            <a href="{{ route('admin.bookings.show', $item->booking) }}" class="text-[10px] text-steel-600 hover:underline font-mono font-semibold block mt-0.5">
                                                Ref: {{ $item->booking->booking_code }}
                                            </a>
                                        @endif
                                    </td>

                                    <td class="py-4 px-6 font-bold {{ $item->type === 'pemasukan' ? 'text-emerald-600' : 'text-rose-600' }}">
                                        {{ $item->type === 'pemasukan' ? '+' : '-' }} {{ $item->formatted_amount }}
                                    </td>

                                    <td class="py-4 px-6 text-xs text-slate-500">
                                        {{ $item->creator?->name ?? 'Sistem Otomatis' }}
                                    </td>

                                    <td class="py-4 px-6 text-right">
                                        @if(! $item->booking_id)
                                            <form method="POST" action="{{ route('admin.keuangan.destroy', $item) }}" onsubmit="return confirm('Hapus transaksi manual ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-xs text-slate-400 hover:text-rose-600 font-medium">
                                                    Hapus
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-[10px] text-slate-400">Auto-Booking</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="p-6 border-t border-slate-200">
                    {{ $transaksi->links() }}
                </div>
            @endif
        </div>

        <!-- Modal Tambah Transaksi Manual -->
        <div x-show="addModal" x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm" style="display: none;">
            <div @click.away="addModal = false" class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 max-w-lg w-full shadow-2xl space-y-6">
                <div class="flex items-center justify-between border-b border-slate-200 pb-4">
                    <h3 class="font-serif-vintage text-base font-bold text-slate-900">Catat Transaksi Kas Baru</h3>
                    <button @click="addModal = false" class="text-slate-400 hover:text-slate-700 text-lg">&times;</button>
                </div>

                <form method="POST" action="{{ route('admin.keuangan.store') }}" class="space-y-4" x-data="{ txType: 'pengeluaran' }">
                    @csrf

                    <!-- Tipe Transaksi -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-2">Jenis Transaksi</label>
                        <div class="grid grid-cols-2 gap-3">
                            <label class="flex items-center justify-center p-3 rounded-xl border cursor-pointer text-xs font-bold transition-colors"
                                :class="txType === 'pengeluaran' ? 'bg-rose-50 text-rose-700 border-rose-300' : 'bg-slate-50 border-slate-200 text-slate-500'">
                                <input type="radio" name="type" value="pengeluaran" x-model="txType" class="sr-only">
                                - Pengeluaran Kas
                            </label>
                            <label class="flex items-center justify-center p-3 rounded-xl border cursor-pointer text-xs font-bold transition-colors"
                                :class="txType === 'pemasukan' ? 'bg-emerald-50 text-emerald-700 border-emerald-300' : 'bg-slate-50 border-slate-200 text-slate-500'">
                                <input type="radio" name="type" value="pemasukan" x-model="txType" class="sr-only">
                                + Pemasukan Non-Booking
                            </label>
                        </div>
                    </div>

                    <!-- Kategori -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Kategori</label>
                        <select name="category" required class="w-full bg-white border border-slate-300 rounded-xl px-4 py-2.5 text-xs text-slate-900 focus:outline-none focus:border-steel-500 focus:ring-2 focus:ring-steel-500/20">
                            <template x-if="txType === 'pengeluaran'">
                                <optgroup label="Pengeluaran Operasional">
                                    <option value="Beli Alat">Beli Alat & Mesin Cukur</option>
                                    <option value="Beli Produk & Bahan">Beli Produk & Bahan (Pomade/Shampo)</option>
                                    <option value="Sewa Tempat">Sewa Tempat / Ruko</option>
                                    <option value="Gaji Kapster">Gaji & Komisi Kapster</option>
                                    <option value="Operasional">Listrik, Air & Internet</option>
                                    <option value="Pengeluaran Lain">Pengeluaran Lainnya</option>
                                </optgroup>
                            </template>
                            <template x-if="txType === 'pemasukan'">
                                <optgroup label="Pemasukan Kas">
                                    <option value="Penjualan Produk">Penjualan Produk Grooming</option>
                                    <option value="Tips / Sponsorship">Tips / Sponsorship Barbershop</option>
                                    <option value="Pemasukan Lain">Pemasukan Lainnya</option>
                                </optgroup>
                            </template>
                        </select>
                    </div>

                    <!-- Nominal -->
                    <div>
                        <label for="amount" class="block text-xs font-semibold text-slate-700 mb-1">Nominal (Rupiah)</label>
                        <input type="number" id="amount" name="amount" min="1" placeholder="Contoh: 150000" required
                            class="w-full bg-white border border-slate-300 rounded-xl px-4 py-2.5 text-xs text-slate-900 focus:outline-none focus:border-steel-500 focus:ring-2 focus:ring-steel-500/20">
                    </div>

                    <!-- Tanggal Transaksi -->
                    <div>
                        <label for="transaction_date" class="block text-xs font-semibold text-slate-700 mb-1">Tanggal</label>
                        <input type="date" id="transaction_date" name="transaction_date" value="{{ date('Y-m-d') }}" required
                            class="w-full bg-white border border-slate-300 rounded-xl px-4 py-2.5 text-xs text-slate-900 focus:outline-none focus:border-steel-500 focus:ring-2 focus:ring-steel-500/20">
                    </div>

                    <!-- Keterangan -->
                    <div>
                        <label for="description" class="block text-xs font-semibold text-slate-700 mb-1">Keterangan / Catatan</label>
                        <textarea id="description" name="description" rows="2" placeholder="Contoh: Beli 5 botol pomade oil-based dan 2 gunting rambut"
                            class="w-full bg-white border border-slate-300 rounded-xl px-4 py-2.5 text-xs text-slate-900 placeholder-slate-400 focus:outline-none focus:border-steel-500 focus:ring-2 focus:ring-steel-500/20"></textarea>
                    </div>

                    <div class="pt-4 border-t border-slate-200 flex justify-end gap-3">
                        <button type="button" @click="addModal = false" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold">
                            Batal
                        </button>
                        <button type="submit" class="px-5 py-2 rounded-xl bg-steel-500 hover:bg-steel-600 text-white font-bold text-xs shadow-sm">
                            Simpan Transaksi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-admin-layout>
