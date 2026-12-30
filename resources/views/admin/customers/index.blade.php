<x-admin-layout title="Kelola Pelanggan">

{{-- Pengaturan loyalitas --}}
<form method="POST" action="{{ route('admin.customers.loyalty') }}" class="card p-5 mb-6">
    @csrf
    <h2 class="text-sm font-semibold text-primary mb-1">Aturan Program Loyalitas</h2>
    <p class="text-xs text-warmgray-500 mb-4">Diskon otomatis diberikan saat progres kunjungan pelanggan mencapai kelipatan yang ditentukan.</p>

    @if($errors->any())
        <div class="mb-4 p-3 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm">
            <ul class="list-disc list-inside space-y-0.5">
                @foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach
            </ul>
        </div>
    @endif

    <div class="flex flex-col sm:flex-row sm:items-end gap-4">
        <div>
            <label class="block text-xs font-semibold text-warmgray-500 mb-1">Kelipatan Kunjungan</label>
            <input type="number" name="kelipatan_kunjungan" value="{{ old('kelipatan_kunjungan', $setting->kelipatan_kunjungan) }}"
                   min="1" max="100" required
                   class="w-32 rounded-lg border-warmgray-200 bg-warmgray-50 text-sm">
            <p class="text-[10px] text-warmgray-500 mt-1">contoh: 5 = setiap kunjungan ke-5</p>
        </div>
        <div>
            <label class="block text-xs font-semibold text-warmgray-500 mb-1">Persentase Diskon (%)</label>
            <input type="number" name="persen_diskon" value="{{ old('persen_diskon', $setting->persen_diskon) }}"
                   min="1" max="100" required
                   class="w-32 rounded-lg border-warmgray-200 bg-warmgray-50 text-sm">
            <p class="text-[10px] text-warmgray-500 mt-1">contoh: 20 = potongan 20%</p>
        </div>
        <button type="submit" class="px-5 py-2 rounded-xl bg-primary hover:bg-primary-dark text-white font-semibold text-sm transition-colors whitespace-nowrap">
            Simpan Aturan
        </button>
    </div>
</form>

{{-- Filter pencarian --}}
<form method="GET" class="card p-4 mb-6 flex flex-col sm:flex-row gap-3 sm:items-center">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, email, atau no HP pelanggan..."
           class="flex-1 rounded-lg border-warmgray-200 bg-warmgray-50 text-sm">
    <div class="flex gap-2">
        <button type="submit" class="px-5 py-2 rounded-lg bg-primary hover:bg-primary-dark text-white text-sm font-semibold transition-colors">Cari</button>
        <a href="{{ route('admin.customers.index') }}" class="px-4 py-2 rounded-lg bg-white border border-warmgray-200 text-warmgray-600 hover:bg-warmgray-50 text-sm font-medium">Reset</a>
    </div>
</form>

{{-- Tabel pelanggan --}}
<div class="card p-5">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-[11px] uppercase tracking-wider text-warmgray-500 border-b border-warmgray-200">
                    <th class="py-2 pr-3 font-semibold">Nama</th>
                    <th class="py-2 pr-3 font-semibold hidden md:table-cell">Email</th>
                    <th class="py-2 pr-3 font-semibold">No. HP</th>
                    <th class="py-2 pr-3 font-semibold">Total Kunjungan</th>
                    <th class="py-2 pr-3 font-semibold">Progres Diskon</th>
                    <th class="py-2 pr-3 font-semibold">Eligible Diskon</th>
                    <th class="py-2 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($customers as $c)
                    @php $eligible = $c->isEligibleDiskon($setting); @endphp
                    <tr class="border-b border-warmgray-100 last:border-0">
                        <td class="py-3 pr-3 font-medium text-primary">{{ $c->user->name }}</td>
                        <td class="py-3 pr-3 text-warmgray-600 hidden md:table-cell">{{ $c->user->email }}</td>
                        <td class="py-3 pr-3 text-warmgray-700">{{ $c->no_hp ?? '-' }}</td>
                        <td class="py-3 pr-3 text-warmgray-700 whitespace-nowrap">{{ $c->jumlah_selesai ?? $c->total_kunjungan }}</td>
                        <td class="py-3 pr-3">
                            <div class="flex items-center gap-2 whitespace-nowrap">
                                <div class="w-20 h-1.5 bg-warmgray-200 rounded-full overflow-hidden inline-block">
                                    @php
                                        $persen = min(100, (int) round($c->progres_kunjungan / max(1, $setting->kelipatan_kunjungan) * 100));
                                    @endphp
                                    <div class="h-full bg-accent rounded-full" style="width: {{ $persen }}%"></div>
                                </div>
                                <span class="text-xs text-warmgray-600">{{ $c->progres_kunjungan }}/{{ $setting->kelipatan_kunjungan }}</span>
                            </div>
                        </td>
                        <td class="py-3 pr-3">
                            @if($eligible)
                                <span class="badge-selesai">Ya</span>
                            @else
                                <span class="badge-menunggu">Tidak</span>
                            @endif
                        </td>
                        <td class="py-3 text-right">
                            <a href="{{ route('admin.customers.show', $c) }}"
                               class="px-3 py-1.5 rounded-lg bg-white border border-warmgray-200 text-warmgray-600 hover:bg-warmgray-50 text-xs font-semibold transition-colors">Riwayat</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="py-8 text-center text-warmgray-500 text-sm">Belum ada pelanggan terdaftar.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $customers->links() }}</div>
</div>

</x-admin-layout>
