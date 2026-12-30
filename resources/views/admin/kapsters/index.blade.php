<x-admin-layout title="Kelola Kapster">

<div class="flex items-center justify-between gap-3 mb-6">
    <p class="text-sm text-warmgray-600">{{ $kapsters->total() }} kapster terdaftar</p>
    <a href="{{ route('admin.kapsters.create') }}"
       class="px-4 py-2 rounded-xl bg-accent hover:bg-accent-hover text-white font-bold text-sm transition-colors">
        + Tambah Kapster
    </a>
</div>

<div class="card p-5">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-[11px] uppercase tracking-wider text-warmgray-500 border-b border-warmgray-200">
                    <th class="py-2 pr-3 font-semibold">Kapster</th>
                    <th class="py-2 pr-3 font-semibold hidden lg:table-cell">Spesialisasi</th>
                    <th class="py-2 pr-3 font-semibold hidden md:table-cell">Total Booking</th>
                    <th class="py-2 pr-3 font-semibold">Status</th>
                    <th class="py-2 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kapsters as $kapster)
                    <tr class="border-b border-warmgray-100 last:border-0">
                        <td class="py-3 pr-3">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-full bg-primary/10 text-primary font-bold text-sm flex items-center justify-center flex-shrink-0 overflow-hidden">
                                    @if($kapster->foto)
                                        <img src="{{ asset('storage/'.$kapster->foto) }}" alt="{{ $kapster->nama }}" class="w-full h-full object-cover">
                                    @else
                                        {{ substr($kapster->nama, 0, 1) }}
                                    @endif
                                </div>
                                <span class="font-medium text-primary">{{ $kapster->nama }}</span>
                            </div>
                        </td>
                        <td class="py-3 pr-3 text-warmgray-600 hidden lg:table-cell max-w-xs">{{ \Illuminate\Support\Str::limit($kapster->spesialisasi, 60) }}</td>
                        <td class="py-3 pr-3 text-warmgray-700 hidden md:table-cell">{{ $kapster->bookings_count }}</td>
                        <td class="py-3 pr-3">
                            @if($kapster->aktif)
                                <span class="badge-selesai">Aktif</span>
                            @else
                                <span class="badge-dibatalkan">Non-Aktif</span>
                            @endif
                        </td>
                        <td class="py-3 text-right whitespace-nowrap">
                            <a href="{{ route('admin.kapsters.schedule', $kapster) }}"
                               class="px-3 py-1.5 rounded-lg bg-blue-50 border border-blue-200 text-blue-700 hover:bg-blue-100 text-xs font-bold transition-colors">Jadwal</a>
                            <a href="{{ route('admin.kapsters.edit', $kapster) }}"
                               class="px-3 py-1.5 rounded-lg bg-white border border-warmgray-200 text-warmgray-600 hover:bg-warmgray-50 text-xs font-semibold transition-colors">Edit</a>
                            <form method="POST" action="{{ route('admin.kapsters.destroy', $kapster) }}" class="inline" onsubmit="return confirm('Hapus kapster ini?');">
                                @csrf @method('DELETE')
                                <button class="px-3 py-1.5 rounded-lg bg-red-50 border border-red-200 text-red-600 hover:bg-red-100 text-xs font-semibold transition-colors">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-8 text-center text-warmgray-500 text-sm">Belum ada kapster.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $kapsters->links() }}</div>
</div>

</x-admin-layout>
