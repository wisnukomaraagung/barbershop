<x-admin-layout title="Kelola Kapster - Admin Vintage Blade" header="Kelola Kapster & Jadwal Kerja">
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <p class="text-xs text-slate-500">Atur profil kapster, keahlian khusus, dan jam kerja aktif harian.</p>
            </div>
            <a href="{{ route('admin.kapsters.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-steel-500 hover:bg-steel-600 text-white font-bold text-xs shadow-md shadow-steel-500/20 transition-all hover:scale-105 active:scale-95">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                Tambah Kapster Baru
            </a>
        </div>

        <div class="bg-white border border-slate-200 rounded-3xl overflow-hidden shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-xs text-slate-500 uppercase tracking-wider border-b border-slate-200">
                        <tr>
                            <th class="py-4 px-6">Kapster</th>
                            <th class="py-4 px-6">Spesialisasi / Keahlian</th>
                            <th class="py-4 px-6">Total Booking</th>
                            <th class="py-4 px-6">Status</th>
                            <th class="py-4 px-6 text-right">Aksi & Jadwal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($kapsters as $kapster)
                            <tr class="hover:bg-steel-50/40 transition-colors">
                                <td class="py-4 px-6">
                                    <div class="flex items-center gap-3">
                                        <div class="w-12 h-12 rounded-xl bg-steel-50 border border-steel-200 flex items-center justify-center text-steel-700 font-bold overflow-hidden flex-shrink-0">
                                            @if($kapster->photo)
                                                <img src="{{ asset('storage/' . $kapster->photo) }}" alt="{{ $kapster->name }}" class="w-full h-full object-cover">
                                            @else
                                                <span class="text-sm">{{ substr($kapster->name, 0, 1) }}</span>
                                            @endif
                                        </div>
                                        <div>
                                            <span class="font-bold text-slate-900 block">{{ $kapster->name }}</span>
                                            <span class="text-xs text-slate-500">Master Barber</span>
                                        </div>
                                    </div>
                                </td>

                                <td class="py-4 px-6 text-xs text-slate-600">
                                    <p class="max-w-xs">{{ $kapster->specialization ?? 'Semua jenis potongan rambut pria.' }}</p>
                                </td>

                                <td class="py-4 px-6 text-xs text-slate-500">
                                    {{ $kapster->bookings_count }} kali
                                </td>

                                <td class="py-4 px-6">
                                    @if($kapster->is_active)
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
                                        <!-- Edit Jadwal -->
                                        <a href="{{ route('admin.kapsters.schedule', $kapster) }}" class="px-3 py-1.5 rounded-lg bg-steel-50 border border-steel-200 text-steel-700 hover:bg-steel-500 hover:text-white text-xs font-semibold transition-all flex items-center gap-1.5">
                                            <span>📅</span> Jadwal Kerja
                                        </a>

                                        <!-- Edit Profil -->
                                        <a href="{{ route('admin.kapsters.edit', $kapster) }}" class="p-2 text-slate-400 hover:text-steel-600 rounded-lg hover:bg-steel-50 transition-colors" title="Edit Data">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                                        </a>

                                        <!-- Hapus -->
                                        <form method="POST" action="{{ route('admin.kapsters.destroy', $kapster) }}" onsubmit="return confirm('Hapus kapster ini?')">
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
                {{ $kapsters->links() }}
            </div>
        </div>
    </div>
</x-admin-layout>
