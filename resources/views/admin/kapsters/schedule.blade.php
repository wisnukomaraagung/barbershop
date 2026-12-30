<x-admin-layout title="Jadwal Kerja Kapster">

<a href="{{ route('admin.kapsters.index') }}" class="text-sm text-warmgray-600 hover:text-primary mb-4 inline-block">&larr; Kembali</a>

<div class="mb-4 flex items-center gap-3">
    <div class="w-10 h-10 rounded-full bg-primary/10 text-primary font-bold flex items-center justify-center overflow-hidden flex-shrink-0">
        @if($kapster->foto)
            <img src="{{ asset('storage/'.$kapster->foto) }}" alt="{{ $kapster->nama }}" class="w-full h-full object-cover">
        @else
            {{ substr($kapster->nama, 0, 1) }}
        @endif
    </div>
    <div>
        <h1 class="text-lg font-bold text-primary leading-tight">Jadwal Kerja: {{ $kapster->nama }}</h1>
        <p class="text-xs text-warmgray-600">{{ $kapster->spesialisasi ?? 'Kapster profesional' }}</p>
    </div>
</div>

<form method="POST" action="{{ route('admin.kapsters.schedule.update', $kapster) }}" class="card p-5 max-w-3xl">
    @csrf @method('PUT')

    <p class="text-xs text-warmgray-500 mb-4">Slot booking dihitung dari jadwal di bawah dengan interval 30 menit. Hari dengan status libur tidak bisa di booking.</p>

    <div class="space-y-2">
        @foreach($jadwals as $jadwal)
            <div class="flex flex-col sm:flex-row sm:items-center gap-3 p-3 rounded-xl border border-warmgray-200 bg-warmgray-50">
                <span class="w-24 font-semibold text-primary text-sm">{{ \App\Models\JadwalKapster::namaHari($jadwal->hari) }}</span>

                <div class="flex items-center gap-2 flex-1">
                    <label class="text-xs text-warmgray-600">Mulai</label>
                    <input type="time" name="jadwal[{{ $jadwal->id }}][jam_mulai]" value="{{ substr($jadwal->jam_mulai, 0, 5) }}"
                           class="rounded-lg border-warmgray-200 bg-white text-sm">
                    <label class="text-xs text-warmgray-600">Selesai</label>
                    <input type="time" name="jadwal[{{ $jadwal->id }}][jam_selesai]" value="{{ substr($jadwal->jam_selesai, 0, 5) }}"
                           class="rounded-lg border-warmgray-200 bg-white text-sm">
                </div>

                <label class="flex items-center gap-2 text-xs font-medium text-warmgray-700 whitespace-nowrap">
                    <input type="hidden" name="jadwal[{{ $jadwal->id }}][aktif]" value="0">
                    <input type="checkbox" name="jadwal[{{ $jadwal->id }}][aktif]" value="1" {{ $jadwal->aktif ? 'checked' : '' }}
                           class="rounded border-warmgray-300 text-green-600 focus:ring-green-500">
                    {{ $jadwal->aktif ? 'Aktif' : 'Libur' }}
                </label>
            </div>
        @endforeach
    </div>

    <button type="submit" class="mt-5 px-6 py-2.5 rounded-xl bg-accent hover:bg-accent-hover text-white font-bold text-sm transition-colors">
        Simpan Jadwal
    </button>
</form>

</x-admin-layout>
