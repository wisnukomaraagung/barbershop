<x-admin-layout title="Detail Pelanggan">

<a href="{{ route('admin.customers.index') }}" class="text-sm text-warmgray-600 hover:text-primary mb-4 inline-block">&larr; Kembali ke daftar pelanggan</a>

{{-- Info pelanggan + loyalitas --}}
<div class="card p-6 mb-6">
    <div class="flex flex-col sm:flex-row sm:items-center gap-4 mb-5">
        <div class="w-14 h-14 rounded-full bg-primary/10 text-primary font-bold text-lg flex items-center justify-center flex-shrink-0">
            {{ substr($customer->user->name, 0, 1) }}
        </div>
        <div class="flex-1">
            <h1 class="text-lg font-bold text-primary">{{ $customer->user->name }}</h1>
            <p class="text-sm text-warmgray-600">{{ $customer->user->email }} &middot; {{ $customer->no_hp ?? 'No. HP belum diisi' }}</p>
        </div>
        @php $eligible = $customer->isEligibleDiskon(); @endphp
        <div class="flex-shrink-0">
            @if($eligible)
                <span class="badge-selesai text-xs">Eligible Diskon {{ $setting->persen_diskon }}%</span>
            @else
                <span class="badge-menunggu text-xs">Belum Eligible Diskon</span>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-4 border-t border-warmgray-100">
        <div>
            <p class="text-[11px] font-semibold uppercase tracking-wider text-warmgray-500">Total Kunjungan</p>
            <p class="text-xl font-bold text-primary mt-0.5">{{ $customer->total_kunjungan }}</p>
        </div>
        <div>
            <p class="text-[11px] font-semibold uppercase tracking-wider text-warmgray-500">Progres Menuju Diskon</p>
            <p class="text-xl font-bold text-primary mt-0.5">{{ $customer->progres_kunjungan }} <span class="text-sm text-warmgray-500">/ {{ $setting->kelipatan_kunjungan }}</span></p>
        </div>
        <div>
            <p class="text-[11px] font-semibold uppercase tracking-wider text-warmgray-500">Aturan Loyalitas</p>
            <p class="text-sm text-warmgray-700 mt-1.5">Diskon {{ $setting->persen_diskon }}% setiap {{ $setting->kelipatan_kunjungan }} kunjungan</p>
        </div>
    </div>
</div>

{{-- Kartu loyalitas 8 cap --}}
@php
    $loyaltyStamps = (int) ($customer->loyalty_stamps ?? 0);
    $claimedMilestones = $customer->loyalty_claimed_milestones ?? [];
@endphp
<div class="card p-6 mb-6">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-sm font-semibold text-primary">Kartu Loyalitas 8 Cap</h2>
            <p class="mt-1 text-xs text-warmgray-600">Cap bertambah otomatis saat reservasi ditandai selesai.</p>
        </div>
        <p class="text-sm font-bold text-accent">{{ $loyaltyStamps }} / 8 cap</p>
    </div>
    <div class="mt-5 grid grid-cols-4 gap-3 sm:grid-cols-8">
        @for($stamp = 1; $stamp <= 8; $stamp++)
            @php
                $filled = $stamp <= $loyaltyStamps;
                $milestone = in_array($stamp, [3, 6, 8], true);
                $claimed = in_array($stamp, $claimedMilestones, true);
            @endphp
            <div class="text-center">
                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full border-2 {{ $filled ? 'border-accent bg-accent text-white' : 'border-warmgray-300 bg-white text-primary' }} {{ $claimed ? 'ring-2 ring-green-500 ring-offset-2' : '' }}">
                    <span class="font-bold">{{ $stamp }}</span>
                </div>
                @if($milestone)
                    @if($claimed)
                        <p class="mt-2 text-[9px] font-bold text-green-700">Sudah klaim</p>
                    @elseif($loyaltyStamps >= $stamp)
                        <form method="POST" action="{{ route('admin.customers.loyalty.claim', $customer) }}" class="mt-2">
                            @csrf
                            <input type="hidden" name="milestone" value="{{ $stamp }}">
                            <button type="submit" class="rounded-md bg-accent px-2 py-1 text-[9px] font-bold text-white hover:bg-accent-hover">Klaim</button>
                        </form>
                    @else
                        <p class="mt-2 text-[9px] text-warmgray-500">{{ $stamp === 3 ? 'Only 10K' : ($stamp === 6 ? 'Gratis cuci' : 'Gratis pangkas') }}</p>
                    @endif
                @endif
            </div>
        @endfor
    </div>
</div>

{{-- Riwayat reservasi --}}
<div class="card p-5">
    <h2 class="text-sm font-semibold text-primary mb-4">Riwayat Reservasi ({{ $customer->bookings->count() }})</h2>

    @if($customer->bookings->isEmpty())
        <p class="text-sm text-warmgray-500 py-6 text-center">Pelanggan ini belum memiliki reservasi.</p>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-[11px] uppercase tracking-wider text-warmgray-500 border-b border-warmgray-200">
                        <th class="py-2 pr-3 font-semibold">Tanggal</th>
                        <th class="py-2 pr-3 font-semibold">Jam</th>
                        <th class="py-2 pr-3 font-semibold hidden md:table-cell">Layanan</th>
                        <th class="py-2 pr-3 font-semibold hidden lg:table-cell">Kapster</th>
                        <th class="py-2 pr-3 font-semibold">Status</th>
                        <th class="py-2 pr-3 font-semibold">Harga</th>
                        <th class="py-2 font-semibold text-right">Detail</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($customer->bookings as $b)
                        <tr class="border-b border-warmgray-100 last:border-0">
                            <td class="py-3 pr-3 font-medium text-primary whitespace-nowrap">{{ $b->tanggal->format('d/m/Y') }}</td>
                            <td class="py-3 pr-3 text-warmgray-700 whitespace-nowrap">{{ substr($b->jam_mulai, 0, 5) }}</td>
                            <td class="py-3 pr-3 text-warmgray-700 hidden md:table-cell">{{ $b->layanan->nama }}</td>
                            <td class="py-3 pr-3 text-warmgray-700 hidden lg:table-cell">{{ $b->kapster->nama }}</td>
                            <td class="py-3 pr-3"><span class="{{ $b->badge_class }}">{{ $b->label_status }}</span></td>
                            <td class="py-3 pr-3 font-semibold text-primary whitespace-nowrap">
                                {{ $b->harga_akhir_format }}
                                @if($b->pakai_diskon)<span class="block text-[10px] text-green-700">pakai diskon</span>@endif
                            </td>
                            <td class="py-3 text-right">
                                <a href="{{ route('admin.bookings.show', $b) }}" class="text-xs font-semibold text-accent hover:text-accent-hover">Lihat &rarr;</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

</x-admin-layout>
