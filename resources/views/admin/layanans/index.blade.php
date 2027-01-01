<x-admin-layout title="Kelola Layanan">

@if(session('success'))
    <div class="mb-4 p-3 rounded-xl bg-green-50 border border-green-200 text-green-800 text-sm font-medium">
        {{ session('success') }}
    </div>
@endif

<div class="flex items-center justify-between gap-3 mb-6">
    <p class="text-sm text-warmgray-600">{{ $layanans->total() }} layanan terdaftar</p>
    <a href="{{ route('admin.layanans.create') }}"
       class="px-4 py-2 rounded-xl bg-accent hover:bg-accent-hover text-white font-bold text-sm transition-colors">
        + Tambah Layanan
    </a>
</div>

<div class="card p-5">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-[11px] uppercase tracking-wider text-warmgray-500 border-b border-warmgray-200">
                    <th class="py-2 pr-3 font-semibold">Nama Layanan</th>
                    <th class="py-2 pr-3 font-semibold hidden lg:table-cell">Deskripsi</th>
                    <th class="py-2 pr-3 font-semibold">Harga</th>
                    <th class="py-2 pr-3 font-semibold">Durasi</th>
                    <th class="py-2 pr-3 font-semibold">Status</th>
                    <th class="py-2 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($layanans as $layanan)
                    <tr class="border-b border-warmgray-100 last:border-0">
                        <td class="py-3 pr-3 font-medium text-primary">{{ $layanan->nama }}</td>
                        <td class="py-3 pr-3 text-warmgray-600 hidden lg:table-cell max-w-xs">{{ \Illuminate\Support\Str::limit($layanan->deskripsi, 70) }}</td>
                        <td class="py-3 pr-3 font-bold text-accent whitespace-nowrap">{{ $layanan->harga_format }}</td>
                        <td class="py-3 pr-3 text-warmgray-700 whitespace-nowrap">{{ $layanan->durasi_menit }} mnt</td>
                        <td class="py-3 pr-3">
                            <form method="POST" action="{{ route('admin.layanans.toggle', $layanan) }}" class="inline">
                                @csrf @method('PATCH')
                                <button type="submit"
                                        title="{{ $layanan->aktif ? 'Klik untuk nonaktifkan' : 'Klik untuk aktifkan' }}"
                                        class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-semibold transition-colors
                                            {{ $layanan->aktif
                                                ? 'bg-green-50 border border-green-200 text-green-700 hover:bg-red-50 hover:border-red-200 hover:text-red-600'
                                                : 'bg-warmgray-100 border border-warmgray-200 text-warmgray-500 hover:bg-green-50 hover:border-green-200 hover:text-green-700' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $layanan->aktif ? 'bg-green-500' : 'bg-warmgray-400' }}"></span>
                                    {{ $layanan->aktif ? 'Aktif' : 'Non-Aktif' }}
                                </button>
                            </form>
                        </td>
                        <td class="py-3 text-right whitespace-nowrap">
                            <a href="{{ route('admin.layanans.edit', $layanan) }}"
                               class="px-3 py-1.5 rounded-lg bg-white border border-warmgray-200 text-warmgray-600 hover:bg-warmgray-50 text-xs font-semibold transition-colors">Edit</a>
                            <form method="POST" action="{{ route('admin.layanans.destroy', $layanan) }}" class="inline" onsubmit="return confirm('Hapus layanan ini?');">
                                @csrf @method('DELETE')
                                <button class="px-3 py-1.5 rounded-lg bg-red-50 border border-red-200 text-red-600 hover:bg-red-100 text-xs font-semibold transition-colors">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="py-8 text-center text-warmgray-500 text-sm">Belum ada layanan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $layanans->links() }}</div>
</div>

</x-admin-layout>
