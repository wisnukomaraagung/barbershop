<x-admin-layout title="Kelola Layanan - Admin Vintage Blade" header="Kelola Layanan Barbershop">
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <p class="text-xs text-slate-500">Atur daftar jenis layanan, harga pangkas, dan estimasi durasi waktu.</p>
            </div>
            <a href="{{ route('admin.layanans.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-steel-500 hover:bg-steel-600 text-white font-bold text-xs shadow-md shadow-steel-500/20 transition-all hover:scale-105 active:scale-95">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                Tambah Layanan Baru
            </a>
        </div>

        <div class="bg-white border border-slate-200 rounded-3xl overflow-hidden shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-xs text-slate-500 uppercase tracking-wider border-b border-slate-200">
                        <tr>
                            <th class="py-4 px-6">Nama Layanan</th>
                            <th class="py-4 px-6">Harga</th>
                            <th class="py-4 px-6">Durasi</th>
                            <th class="py-4 px-6">Total Booking</th>
                            <th class="py-4 px-6">Status</th>
                            <th class="py-4 px-6 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($layanans as $layanan)
                            <tr class="hover:bg-steel-50/40 transition-colors">
                                <td class="py-4 px-6">
                                    <span class="font-bold text-slate-900 block">{{ $layanan->name }}</span>
                                    <span class="text-xs text-slate-500 line-clamp-1 mt-0.5">{{ $layanan->description }}</span>
                                </td>
                                <td class="py-4 px-6 font-bold text-steel-700">
                                    {{ $layanan->formatted_price }}
                                </td>
                                <td class="py-4 px-6 text-xs text-slate-600">
                                    ⏱ {{ $layanan->duration_minutes }} Menit
                                </td>
                                <td class="py-4 px-6 text-xs text-slate-500">
                                    {{ $layanan->bookings_count }} kali
                                </td>
                                <td class="py-4 px-6">
                                    @if($layanan->is_active)
                                        <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-slate-100 text-slate-500 border border-slate-200">
                                            Non-Aktif
                                        </span>
                                    @endif
                                </td>
                                <td class="py-4 px-6 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.layanans.edit', $layanan) }}" class="p-2 text-slate-400 hover:text-steel-600 rounded-lg hover:bg-steel-50 transition-colors" title="Edit">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                                        </a>

                                        <form method="POST" action="{{ route('admin.layanans.destroy', $layanan) }}" onsubmit="return confirm('Hapus layanan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-2 text-slate-400 hover:text-rose-600 rounded-lg hover:bg-rose-50 transition-colors" title="Hapus">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-6 border-t border-slate-200">
                {{ $layanans->links() }}
            </div>
        </div>
    </div>
</x-admin-layout>
