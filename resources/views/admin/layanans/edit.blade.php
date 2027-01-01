<x-admin-layout title="Edit Layanan">

<a href="{{ route('admin.layanans.index') }}" class="text-sm text-warmgray-600 hover:text-primary mb-4 inline-block">&larr; Kembali</a>

<form method="POST" action="{{ route('admin.layanans.update', $layanan) }}" class="card p-6 max-w-2xl space-y-5">
    @csrf @method('PUT')
    <h1 class="text-lg font-bold text-primary">Edit Layanan</h1>

    @if($errors->any())
        <div class="p-3 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm">
            <ul class="list-disc list-inside space-y-0.5">
                @foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach
            </ul>
        </div>
    @endif

    <div>
        <label class="block text-sm font-medium text-primary mb-1">Nama Layanan</label>
        <input type="text" name="nama" value="{{ old('nama', $layanan->nama) }}" required
               class="w-full rounded-lg border-warmgray-200 bg-warmgray-50 focus:border-primary focus:ring-primary">
    </div>

    <div>
        <label class="block text-sm font-medium text-primary mb-1">Deskripsi</label>
        <textarea name="deskripsi" rows="3"
                  class="w-full rounded-lg border-warmgray-200 bg-warmgray-50 focus:border-primary focus:ring-primary">{{ old('deskripsi', $layanan->deskripsi) }}</textarea>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-primary mb-1">Harga (Rp)</label>
            <input type="number" name="harga" value="{{ old('harga', $layanan->harga) }}" required min="0"
                   class="w-full rounded-lg border-warmgray-200 bg-warmgray-50 focus:border-primary focus:ring-primary">
        </div>
        <div>
            <label class="block text-sm font-medium text-primary mb-1">Durasi (menit)</label>
            <input type="number" name="durasi_menit" value="{{ old('durasi_menit', $layanan->durasi_menit) }}" required min="5" max="480"
                   class="w-full rounded-lg border-warmgray-200 bg-warmgray-50 focus:border-primary focus:ring-primary">
        </div>
    </div>

    <label class="flex items-center gap-2 text-sm text-warmgray-700">
        <input type="hidden" name="aktif" value="0">
        <input type="checkbox" name="aktif" value="1"
               {{ (old('aktif') !== null ? old('aktif') : $layanan->aktif) ? 'checked' : '' }}
               class="rounded border-warmgray-300 text-primary focus:ring-primary">
        Layanan aktif (tampil di halaman pelanggan)
    </label>

    <div class="flex gap-3">
        <button type="submit" class="px-6 py-2.5 rounded-xl bg-primary hover:bg-primary-dark text-white font-semibold text-sm transition-colors">
            Simpan Perubahan
        </button>
        <a href="{{ route('admin.layanans.index') }}" class="px-6 py-2.5 rounded-xl bg-white border border-warmgray-200 text-warmgray-600 hover:bg-warmgray-50 font-medium text-sm">
            Batal
        </a>
    </div>
</form>

</x-admin-layout>
