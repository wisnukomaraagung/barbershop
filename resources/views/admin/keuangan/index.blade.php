<x-admin-layout title="Keuangan">

@php
    $qs = array_filter(['mulai' => $mulai, 'selesai' => $selesai, 'tipe' => $tipe, 'kategori' => $kategori]);
    $exportQuery = http_build_query($qs);
@endphp

{{-- Ringkasan --}}
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    <div class="card p-4">
        <p class="text-[11px] font-semibold uppercase tracking-wider text-warmgray-500">Total Pemasukan</p>
        <p class="text-xl font-bold text-accent mt-1">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</p>
    </div>
    <div class="card p-4">
        <p class="text-[11px] font-semibold uppercase tracking-wider text-warmgray-500">Total Pengeluaran</p>
        <p class="text-xl font-bold text-accent mt-1">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</p>
    </div>
    <div class="card p-4">
        <p class="text-[11px] font-semibold uppercase tracking-wider text-warmgray-500">Laba Bersih</p>
        <p class="text-xl font-bold text-accent mt-1">
            Rp {{ number_format($labaBersih, 0, ',', '.') }}
        </p>
        <p class="text-[10px] text-warmgray-500 mt-0.5">pemasukan &minus; pengeluaran</p>
    </div>
</div>

{{-- Filter + Export --}}
<form method="GET" class="card p-4 mb-6 grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-[minmax(0,1fr)_minmax(0,1fr)_minmax(0,1fr)_auto_auto] gap-3 sm:items-end">
    <div>
        <label class="block text-xs font-semibold text-warmgray-500 mb-1">Dari Tanggal</label>
        <input type="date" name="mulai" value="{{ $mulai }}" class="w-full rounded-lg border-warmgray-200 bg-warmgray-50 text-sm">
    </div>
    <div>
        <label class="block text-xs font-semibold text-warmgray-500 mb-1">Sampai Tanggal</label>
        <input type="date" name="selesai" value="{{ $selesai }}" class="w-full rounded-lg border-warmgray-200 bg-warmgray-50 text-sm">
    </div>
    <div>
        <label class="block text-xs font-semibold text-warmgray-500 mb-1">Tipe</label>
        <select name="tipe" class="w-full rounded-lg border-warmgray-200 bg-warmgray-50 text-sm">
            <option value="">Semua</option>
            <option value="pemasukan" {{ $tipe === 'pemasukan' ? 'selected' : '' }}>Pemasukan</option>
            <option value="pengeluaran" {{ $tipe === 'pengeluaran' ? 'selected' : '' }}>Pengeluaran</option>
        </select>
    </div>
    <div class="flex gap-2">
        <button type="submit" class="px-5 py-2 rounded-lg bg-primary hover:bg-primary-dark text-white text-sm font-semibold transition-colors">Filter</button>
        <a href="{{ route('admin.keuangan.index') }}" class="px-4 py-2 rounded-lg bg-white border border-warmgray-200 text-warmgray-600 hover:bg-warmgray-50 text-sm font-medium">Reset</a>
    </div>
    <div class="flex flex-wrap justify-end gap-2 sm:col-span-2 xl:col-span-1">
        <a href="{{ route('admin.keuangan.excel') }}?{{ $exportQuery }}"
           class="inline-flex h-11 items-center justify-center whitespace-nowrap rounded-lg border border-accent/60 bg-elevated px-4 text-sm font-semibold text-accent transition-colors hover:border-accent hover:bg-accent/10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2 focus-visible:ring-offset-card">Export Excel</a>
        <a href="{{ route('admin.keuangan.pdf') }}?{{ $exportQuery }}"
           class="inline-flex h-11 items-center justify-center whitespace-nowrap rounded-lg border border-accent bg-accent px-4 text-sm font-semibold text-white transition-colors hover:border-accent-hover hover:bg-accent-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2 focus-visible:ring-offset-card">Export PDF</a>
    </div>
</form>

{{-- Form tambah transaksi manual --}}
<form method="POST" action="{{ route('admin.keuangan.store') }}" class="card p-5 mb-6"
      x-data="{
          tipe: @json(old('tipe', 'pemasukan')),
          kategoriPemasukan: @json(old('tipe', 'pemasukan') === 'pemasukan' ? old('kategori') : ''),
          kategoriPengeluaran: @json(old('tipe') === 'pengeluaran' ? old('kategori') : '')
      }">
    @csrf
    <h2 class="text-sm font-semibold text-primary mb-4">Tambah Transaksi Manual</h2>

    @if($errors->any())
        <div class="mb-4 p-3 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm">
            <ul class="list-disc list-inside space-y-0.5">
                @foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 sm:items-end">
        <div>
            <label class="block text-xs font-semibold text-warmgray-500 mb-1">Tipe</label>
            <select name="tipe" x-model="tipe" class="w-full rounded-lg border-warmgray-200 bg-warmgray-50 text-sm" required>
                <option value="pemasukan">Pemasukan</option>
                <option value="pengeluaran">Pengeluaran</option>
            </select>
        </div>
        <div>
            <label class="block text-xs font-semibold text-warmgray-500 mb-1">Kategori</label>
            <select x-model="kategoriPemasukan"
                    x-bind:name="tipe === 'pemasukan' ? 'kategori' : null"
                    x-bind:required="tipe === 'pemasukan'"
                    x-bind:disabled="tipe !== 'pemasukan'"
                    x-show="tipe === 'pemasukan'"
                    class="w-full rounded-lg border-warmgray-200 bg-warmgray-50 text-sm">
                <option value="" disabled>Pilih kategori</option>
                @foreach($kategoriPemasukan as $item)
                    <option value="{{ $item }}">{{ $item }}</option>
                @endforeach
            </select>
            <select x-model="kategoriPengeluaran"
                    x-bind:name="tipe === 'pengeluaran' ? 'kategori' : null"
                    x-bind:required="tipe === 'pengeluaran'"
                    x-bind:disabled="tipe !== 'pengeluaran'"
                    x-show="tipe === 'pengeluaran'"
                    class="w-full rounded-lg border-warmgray-200 bg-warmgray-50 text-sm"
                    style="display: none;">
                <option value="" disabled>Pilih kategori</option>
                @foreach($kategoriPengeluaran as $item)
                    <option value="{{ $item }}">{{ $item }}</option>
                @endforeach
            </select>
        </div>
        <div class="lg:col-span-2">
            <label class="block text-xs font-semibold text-warmgray-500 mb-1">Keterangan</label>
            <input type="text" name="keterangan" placeholder="contoh: Beli pomade"
                   class="w-full rounded-lg border-warmgray-200 bg-warmgray-50 text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold text-warmgray-500 mb-1">Jumlah (Rp)</label>
            <input type="number" name="jumlah" min="1" placeholder="150000" required
                   class="w-full rounded-lg border-warmgray-200 bg-warmgray-50 text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold text-warmgray-500 mb-1">Tanggal</label>
            <input type="date" name="tanggal" value="{{ now()->toDateString() }}" required
                   class="w-full rounded-lg border-warmgray-200 bg-warmgray-50 text-sm">
        </div>
    </div>
    <button type="submit" class="mt-4 px-5 py-2 rounded-xl bg-accent hover:bg-accent-hover text-white font-bold text-sm transition-colors">
        Simpan Transaksi
    </button>
</form>

{{-- Tabel transaksi --}}
<div class="card p-5">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-[11px] uppercase tracking-wider text-warmgray-500 border-b border-warmgray-200">
                    <th class="py-2 pr-3 font-semibold">Tanggal</th>
                    <th class="py-2 pr-3 font-semibold">Tipe</th>
                    <th class="py-2 pr-3 font-semibold hidden md:table-cell">Kategori</th>
                    <th class="py-2 pr-3 font-semibold hidden lg:table-cell">Keterangan</th>
                    <th class="py-2 pr-3 font-semibold">Jumlah</th>
                    <th class="py-2 pr-3 font-semibold">Sumber</th>
                    <th class="py-2 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksi as $trx)
                    <tr class="border-b border-warmgray-100 last:border-0">
                        <td class="py-3 pr-3 font-medium text-primary whitespace-nowrap">{{ $trx->tanggal->format('d/m/Y') }}</td>
                        <td class="py-3 pr-3">
                            @if($trx->tipe === 'pemasukan')
                                <span class="badge-selesai">Pemasukan</span>
                            @else
                                <span class="badge-dibatalkan">Pengeluaran</span>
                            @endif
                        </td>
                        <td class="py-3 pr-3 text-warmgray-700 hidden md:table-cell">{{ $trx->kategori }}</td>
                        <td class="py-3 pr-3 text-warmgray-600 hidden lg:table-cell max-w-xs">{{ $trx->keterangan ?? '-' }}</td>
                        <td class="py-3 pr-3 font-semibold text-accent whitespace-nowrap">
                            {{ $trx->tipe === 'pemasukan' ? '+' : '-' }} {{ $trx->jumlah_format }}
                        </td>
                        <td class="py-3 pr-3">
                            @if($trx->isOtomatis())
                                <span class="text-[10px] font-bold bg-primary/10 text-primary px-2 py-0.5 rounded-full">Otomatis</span>
                            @else
                                <span class="text-[10px] font-bold bg-warmgray-100 text-warmgray-600 px-2 py-0.5 rounded-full">Manual</span>
                            @endif
                        </td>
                        <td class="py-3 text-right">
                            @if($trx->isOtomatis())
                                <span class="text-[11px] text-warmgray-400">Terproteksi</span>
                            @else
                                <form method="POST" action="{{ route('admin.keuangan.destroy', $trx) }}" class="inline" onsubmit="return confirm('Hapus transaksi ini?');">
                                    @csrf @method('DELETE')
                                    <button class="px-3 py-1.5 rounded-lg bg-red-50 border border-red-200 text-red-600 hover:bg-red-100 text-xs font-semibold transition-colors">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="py-8 text-center text-warmgray-500 text-sm">Belum ada transaksi pada filter ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $transaksi->links() }}</div>
</div>

</x-admin-layout>
