<x-admin-layout title="Kelola Pelanggan">

<div class="card p-5 mb-6">
    <h2 class="text-sm font-semibold text-primary mb-1">Program Loyalitas Kartu 8 Cap</h2>
    <p class="text-xs text-warmgray-500">Cap ke-3: Only 10K &middot; Cap ke-6: Gratis cuci &middot; Cap ke-8: Gratis pangkas.</p>
</div>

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
                    <th class="py-2 pr-3 font-semibold">Cap Loyalitas</th>
                    <th class="py-2 pr-3 font-semibold">Hadiah Tersedia</th>
                    <th class="py-2 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($customers as $c)
                    @php
                        $stamps = (int) ($c->loyalty_stamps ?? 0);
                        $claimed = $c->loyalty_claimed_milestones ?? [];
                        $available = collect([3, 6, 8])->first(fn ($milestone) => $stamps >= $milestone && ! in_array($milestone, $claimed, true));
                    @endphp
                    <tr class="border-b border-warmgray-100 last:border-0">
                        <td class="py-3 pr-3 font-medium text-primary">{{ $c->user->name }}</td>
                        <td class="py-3 pr-3 text-warmgray-600 hidden md:table-cell">{{ $c->user->email }}</td>
                        <td class="py-3 pr-3 text-warmgray-700">{{ $c->no_hp ?? '-' }}</td>
                        <td class="py-3 pr-3 text-warmgray-700 whitespace-nowrap">{{ $c->jumlah_selesai ?? $c->total_kunjungan }}</td>
                        <td class="py-3 pr-3">
                            <span class="text-xs font-bold text-accent">{{ $stamps }} / 8</span>
                        </td>
                        <td class="py-3 pr-3">
                            @if($available)
                                <span class="badge-selesai">Cap ke-{{ $available }}</span>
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
