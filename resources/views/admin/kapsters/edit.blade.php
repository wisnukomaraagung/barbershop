<x-admin-layout title="Edit Kapster">

<a href="{{ route('admin.kapsters.index') }}" class="text-sm text-warmgray-600 hover:text-primary mb-4 inline-block">&larr; Kembali</a>

<form method="POST" action="{{ route('admin.kapsters.update', $kapster) }}" enctype="multipart/form-data" class="card p-6 max-w-2xl space-y-5">
    @csrf @method('PUT')
    <h1 class="text-lg font-bold text-primary">Edit Kapster</h1>

    @if($errors->any())
        <div class="p-3 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm">
            <ul class="list-disc list-inside space-y-0.5">
                @foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach
            </ul>
        </div>
    @endif

    <div class="flex items-center gap-4">
        <div class="w-14 h-14 rounded-full bg-primary/10 text-primary font-bold text-lg flex items-center justify-center overflow-hidden flex-shrink-0">
            @if($kapster->foto)
                <img src="{{ asset('storage/'.$kapster->foto) }}" alt="{{ $kapster->nama }}" class="w-full h-full object-cover">
            @else
                {{ substr($kapster->nama, 0, 1) }}
            @endif
        </div>
        <p class="text-xs text-warmgray-500">Foto saat ini. Unggah file baru untuk mengganti.</p>
    </div>

    <div>
        <label class="block text-sm font-medium text-primary mb-1">Nama Kapster</label>
        <input type="text" name="nama" value="{{ old('nama', $kapster->nama) }}" required
               class="w-full rounded-lg border-warmgray-200 bg-warmgray-50 focus:border-primary focus:ring-primary">
    </div>

    <div>
        <label class="block text-sm font-medium text-primary mb-1">Spesialisasi</label>
        <input type="text" name="spesialisasi" value="{{ old('spesialisasi', $kapster->spesialisasi) }}"
               class="w-full rounded-lg border-warmgray-200 bg-warmgray-50 focus:border-primary focus:ring-primary">
    </div>

    <div>
        <label class="block text-sm font-medium text-primary mb-1">Foto Baru <span class="font-normal text-warmgray-500">(opsional)</span></label>
        <input type="file" name="foto" accept="image/jpeg,image/png,image/jpg,image/webp"
               class="w-full rounded-lg border-warmgray-200 bg-warmgray-50 text-sm file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-primary file:text-white file:text-sm file:font-semibold file:cursor-pointer">
    </div>

    <label class="flex items-center gap-2 text-sm text-warmgray-700">
        <input type="hidden" name="aktif" value="0">
        <input type="checkbox" name="aktif" value="1" {{ old('aktif', $kapster->aktif) ? 'checked' : '' }}
               class="rounded border-warmgray-300 text-primary focus:ring-primary">
        Kapster aktif (bisa dipilih saat booking)
    </label>

    <div class="flex gap-3">
        <button type="submit" class="px-6 py-2.5 rounded-xl bg-primary hover:bg-primary-dark text-white font-semibold text-sm transition-colors">
            Simpan Perubahan
        </button>
        <a href="{{ route('admin.kapsters.index') }}" class="px-6 py-2.5 rounded-xl bg-white border border-warmgray-200 text-warmgray-600 hover:bg-warmgray-50 font-medium text-sm">
            Batal
        </a>
    </div>
</form>

</x-admin-layout>
