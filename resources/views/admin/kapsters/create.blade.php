<x-admin-layout title="Tambah Kapster">

<a href="{{ route('admin.kapsters.index') }}" class="text-sm text-warmgray-600 hover:text-primary mb-4 inline-block">&larr; Kembali</a>

<form method="POST" action="{{ route('admin.kapsters.store') }}" enctype="multipart/form-data" class="card p-6 max-w-2xl space-y-5">
    @csrf
    <h1 class="text-lg font-bold text-primary">Tambah Kapster Baru</h1>

    @if($errors->any())
        <div class="p-3 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm">
            <ul class="list-disc list-inside space-y-0.5">
                @foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach
            </ul>
        </div>
    @endif

    <div>
        <label class="block text-sm font-medium text-primary mb-1">Nama Kapster</label>
        <input type="text" name="nama" value="{{ old('nama') }}" required placeholder="contoh: Raka"
               class="w-full rounded-lg border-warmgray-200 bg-warmgray-50 focus:border-primary focus:ring-primary">
    </div>

    <div>
        <label class="block text-sm font-medium text-primary mb-1">Spesialisasi</label>
        <input type="text" name="spesialisasi" value="{{ old('spesialisasi') }}" placeholder="contoh: Fade Cut, Undercut"
               class="w-full rounded-lg border-warmgray-200 bg-warmgray-50 focus:border-primary focus:ring-primary">
    </div>

    <div>
        <label class="block text-sm font-medium text-primary mb-1">Foto <span class="font-normal text-warmgray-500">(opsional, JPG/PNG maks 2MB)</span></label>
        <input type="file" name="foto" accept="image/jpeg,image/png,image/jpg,image/webp"
               class="w-full rounded-lg border-warmgray-200 bg-warmgray-50 text-sm file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-primary file:text-white file:text-sm file:font-semibold file:cursor-pointer">
    </div>

    <label class="flex items-center gap-2 text-sm text-warmgray-700">
        <input type="hidden" name="aktif" value="0">
        <input type="checkbox" name="aktif" value="1" {{ old('aktif', '1') ? 'checked' : '' }}
               class="rounded border-warmgray-300 accent-[#D4AF6A] w-4 h-4">
        Kapster aktif (bisa dipilih saat booking)
    </label>

    <p class="text-xs text-warmgray-500">Jadwal kerja default (Senin–Sabtu 10:00–21:00, Minggu libur) otomatis dibuat. Atur detailnya lewat tombol "Jadwal".</p>

    <button type="submit" class="px-6 py-2.5 rounded-xl bg-primary hover:bg-primary-dark text-white font-semibold text-sm transition-colors">
        Simpan Kapster
    </button>
</form>

</x-admin-layout>
