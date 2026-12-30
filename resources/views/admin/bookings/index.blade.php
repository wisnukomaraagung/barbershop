<x-admin-layout title="Kelola Booking">

{{-- Filter --}}
<form method="GET" class="card p-4 mb-6 flex flex-col lg:flex-row gap-3 lg:items-end lg:flex-wrap">
    <div class="flex-[2] min-w-[220px]">
        <label class="block text-xs font-semibold text-warmgray-500 mb-1">Cari Kode Booking / Nama / No. HP</label>
        <input type="text" name="search" value="{{ request('search') }}" placeholder="EP-20261218-A1B2 / nama / 08xx"
               class="w-full rounded-lg border-warmgray-200 bg-warmgray-50 text-sm">
    </div>
    <div class="flex-1 min-w-[160px]">
        <label class="block text-xs font-semibold text-warmgray-500 mb-1">Status</label>
        <select name="status" class="w-full rounded-lg border-warmgray-200 bg-warmgray-50 text-sm">
            <option value="">Semua Status</option>
            @foreach($statuses as $val => $label)
                <option value="{{ $val }}" {{ request('status') === $val ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="flex-1 min-w-[160px]">
        <label class="block text-xs font-semibold text-warmgray-500 mb-1">Tanggal</label>
        <input type="date" name="tanggal" value="{{ request('tanggal') }}"
               class="w-full rounded-lg border-warmgray-200 bg-warmgray-50 text-sm">
    </div>
    <div class="flex-1 min-w-[160px]">
        <label class="block text-xs font-semibold text-warmgray-500 mb-1">Kapster</label>
        <select name="kapster_id" class="w-full rounded-lg border-warmgray-200 bg-warmgray-50 text-sm">
            <option value="">Semua Kapster</option>
            @foreach($kapsters as $k)
                <option value="{{ $k->id }}" {{ request('kapster_id') == $k->id ? 'selected' : '' }}>{{ $k->nama }}</option>
            @endforeach
        </select>
    </div>
    <button type="submit" class="px-5 py-2 rounded-lg bg-primary hover:bg-primary-dark text-white text-sm font-semibold transition-colors">
        Filter
    </button>
    <a href="{{ route('admin.bookings.index') }}" class="px-4 py-2 rounded-lg bg-white border border-warmgray-200 text-warmgray-600 hover:bg-warmgray-50 text-sm font-medium text-center">
        Reset
    </a>
</form>

{{-- Tabel --}}
<div class="card p-5">
    @if($bookings->isEmpty())
        <p class="text-sm text-warmgray-500 py-8 text-center">Tidak ada reservasi yang cocok dengan filter pencarian.</p>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-[11px] uppercase tracking-wider text-warmgray-500 border-b border-warmgray-200">
                        <th class="py-2 pr-3 font-semibold">Kode</th>
                        <th class="py-2 pr-3 font-semibold">Tanggal</th>
                        <th class="py-2 pr-3 font-semibold">Jam</th>
                        <th class="py-2 pr-3 font-semibold">Pelanggan</th>
                        <th class="py-2 pr-3 font-semibold hidden lg:table-cell">Layanan</th>
                        <th class="py-2 pr-3 font-semibold hidden md:table-cell">Kapster</th>
                        <th class="py-2 pr-3 font-semibold">Status</th>
                        <th class="py-2 pr-3 font-semibold">Harga</th>
                        <th class="py-2 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bookings as $b)
                        <tr class="border-b border-warmgray-100 last:border-0 align-middle">
                            <td class="py-3 pr-3 font-mono text-xs font-bold text-primary whitespace-nowrap">{{ $b->kode_booking }}</td>
                            <td class="py-3 pr-3 whitespace-nowrap font-medium text-primary">{{ $b->tanggal->format('d/m/Y') }}</td>
                            <td class="py-3 pr-3 whitespace-nowrap text-warmgray-700">{{ substr($b->jam_mulai, 0, 5) }}</td>
                            <td class="py-3 pr-3">
                                <a href="{{ route('admin.customers.show', $b->customer_id) }}" class="text-warmgray-700 hover:text-accent font-medium">
                                    {{ $b->customer->user->name }}
                                </a>
                            </td>
                            <td class="py-3 pr-3 text-warmgray-700 hidden lg:table-cell">{{ $b->layanan->nama }}</td>
                            <td class="py-3 pr-3 text-warmgray-700 hidden md:table-cell">{{ $b->kapster->nama }}</td>
                            <td class="py-3 pr-3"><span class="{{ $b->badge_class }}">{{ $b->label_status }}</span></td>
                            <td class="py-3 pr-3 whitespace-nowrap font-semibold text-accent">
                                {{ $b->harga_akhir_format }}
                                @if($b->pakai_diskon)
                                    <span class="block text-[10px] text-green-700">diskon</span>
                                @endif
                            </td>
                            <td class="py-3 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('admin.bookings.show', $b) }}" class="px-2.5 py-1.5 rounded-lg bg-white border border-warmgray-200 text-warmgray-600 hover:bg-warmgray-50 text-xs font-semibold transition-colors">Detail</a>
                                    @if(! $b->isFinal())
                                        @if($b->status === 'menunggu_konfirmasi')
                                            <form method="POST" action="{{ route('admin.bookings.status', $b) }}">
                                                @csrf @method('PATCH')
                                                <input type="hidden" name="aksi" value="konfirmasi">
                                                <button class="px-3 py-1.5 rounded-lg bg-blue-50 border border-blue-200 text-blue-700 hover:bg-blue-100 text-xs font-bold transition-colors">Konfirmasi</button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.bookings.status', $b) }}" onsubmit="return confirm('Tolak booking ini? Status akan menjadi Dibatalkan.');">
                                                @csrf @method('PATCH')
                                                <input type="hidden" name="aksi" value="batalkan">
                                                <button class="px-3 py-1.5 rounded-lg bg-red-50 border border-red-200 text-red-600 hover:bg-red-100 text-xs font-bold transition-colors">Tolak</button>
                                            </form>
                                        @elseif($b->status === 'terkonfirmasi')
                                            <form method="POST" action="{{ route('admin.bookings.status', $b) }}">
                                                @csrf @method('PATCH')
                                                <input type="hidden" name="aksi" value="selesai">
                                                <button class="px-3 py-1.5 rounded-lg bg-green-50 border border-green-200 text-green-700 hover:bg-green-100 text-xs font-bold transition-colors">Tandai Selesai</button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.bookings.status', $b) }}" onsubmit="return confirm('Batalkan booking ini?');">
                                                @csrf @method('PATCH')
                                                <input type="hidden" name="aksi" value="batalkan">
                                                <button class="px-3 py-1.5 rounded-lg bg-red-50 border border-red-200 text-red-600 hover:bg-red-100 text-xs font-bold transition-colors">Batalkan</button>
                                            </form>
                                        @endif
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $bookings->links() }}</div>
    @endif
</div>

</x-admin-layout>
