<x-admin-layout title="Jadwal Kerja {{ $kapster->name }} - Vintage Blade" header="Atur Jadwal Kerja: {{ $kapster->name }}">
    <div class="max-w-4xl space-y-6">
        <div class="flex items-center justify-between">
            <a href="{{ route('admin.kapsters.index') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-slate-500 hover:text-steel-600 transition-colors">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                Kembali ke Daftar Kapster
            </a>

            <div class="flex items-center gap-2 text-xs text-slate-500">
                <span>Kapster:</span>
                <strong class="text-slate-900">{{ $kapster->name }}</strong>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.kapsters.schedule.update', $kapster) }}" class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm space-y-6">
            @csrf
            @method('PUT')

            <div class="border-b border-slate-200 pb-4">
                <h2 class="font-serif-vintage text-base font-bold text-slate-900">Jam Kerja Mingguan (Senin - Minggu)</h2>
                <p class="text-xs text-slate-500 mt-1">Centang "Libur" pada hari saat kapster tidak masuk, atau atur rentang jam kerja aktif.</p>
            </div>

            <div class="space-y-4">
                @foreach($schedules as $sched)
                    <div class="p-4 rounded-2xl bg-slate-50/70 border border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4" x-data="{ isOff: {{ $sched->is_off ? 'true' : 'false' }} }">
                        <div class="w-32">
                            <span class="font-serif-vintage text-sm font-bold text-slate-900 block">
                                {{ $days[$sched->day_of_week] }}
                            </span>
                            <span class="text-[10px] text-slate-400 font-mono">Hari ke-{{ $sched->day_of_week }}</span>
                        </div>

                        <!-- Off Checkbox -->
                        <div class="flex items-center gap-2">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="schedules[{{ $sched->id }}][is_off]" value="1" x-model="isOff"
                                    class="w-4 h-4 rounded bg-white border-slate-300 text-rose-600 focus:ring-rose-500">
                                <span class="text-xs font-semibold" :class="isOff ? 'text-rose-600' : 'text-slate-600'">Libur / Off</span>
                            </label>
                        </div>

                        <!-- Working Hours Range -->
                        <div class="flex items-center gap-3" :class="isOff ? 'opacity-40 pointer-events-none' : ''">
                            <div>
                                <label class="block text-[10px] text-slate-500 uppercase font-semibold mb-0.5">Jam Buka</label>
                                <input type="time" name="schedules[{{ $sched->id }}][start_time]" value="{{ substr($sched->start_time, 0, 5) }}"
                                    class="bg-white border border-slate-300 rounded-xl px-3 py-1.5 text-xs text-slate-900 focus:outline-none focus:border-steel-500 focus:ring-2 focus:ring-steel-500/20">
                            </div>
                            <span class="text-xs text-slate-400 self-end mb-2">—</span>
                            <div>
                                <label class="block text-[10px] text-slate-500 uppercase font-semibold mb-0.5">Jam Tutup</label>
                                <input type="time" name="schedules[{{ $sched->id }}][end_time]" value="{{ substr($sched->end_time, 0, 5) }}"
                                    class="bg-white border border-slate-300 rounded-xl px-3 py-1.5 text-xs text-slate-900 focus:outline-none focus:border-steel-500 focus:ring-2 focus:ring-steel-500/20">
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="pt-4 border-t border-slate-200 flex justify-end gap-3">
                <a href="{{ route('admin.kapsters.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-steel-500 hover:bg-steel-600 text-white font-bold text-xs shadow-md shadow-steel-500/20 transition-all">
                    Simpan Perubahan Jadwal
                </button>
            </div>
        </form>
    </div>
</x-admin-layout>
