<x-admin-layout title="Tambah Kapster - Admin Vintage Blade" header="Tambah Kapster Baru">
    <div class="max-w-2xl space-y-6">
        <a href="{{ route('admin.kapsters.index') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-slate-500 hover:text-steel-600 transition-colors">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
            Kembali ke Daftar Kapster
        </a>

        <form method="POST" action="{{ route('admin.kapsters.store') }}" enctype="multipart/form-data" class="bg-white border border-slate-200 rounded-3xl p-8 shadow-sm space-y-6">
            @csrf

            <!-- Name -->
            <div>
                <label for="name" class="block text-xs font-semibold text-slate-700 mb-1">Nama Kapster</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Contoh: Rian Pratama" required
                    class="w-full bg-white border border-slate-300 rounded-xl px-4 py-3 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-steel-500 focus:ring-2 focus:ring-steel-500/20 transition-colors">
                @error('name')
                    <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Specialization -->
            <div>
                <label for="specialization" class="block text-xs font-semibold text-slate-700 mb-1">Spesialisasi / Keahlian</label>
                <textarea id="specialization" name="specialization" rows="3" placeholder="Contoh: Fade Cut, Pompadour, Beard Sculpting, Hot Towel Treatment"
                    class="w-full bg-white border border-slate-300 rounded-xl px-4 py-3 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-steel-500 focus:ring-2 focus:ring-steel-500/20 transition-colors">{{ old('specialization') }}</textarea>
                @error('specialization')
                    <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Photo Upload -->
            <div>
                <label for="photo" class="block text-xs font-semibold text-slate-700 mb-1">Foto Profil Kapster (Opsional)</label>
                <input type="file" id="photo" name="photo" accept="image/jpeg,image/png,image/jpg,image/webp"
                    class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-2.5 text-xs text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-steel-500 file:text-white hover:file:bg-steel-600 cursor-pointer">
                <span class="text-[11px] text-slate-400 mt-1 block">Format: JPG, PNG, WEBP. Maksimal 2MB.</span>
                @error('photo')
                    <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Active Status -->
            <div class="pt-2">
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" checked
                        class="w-4 h-4 rounded bg-white border-slate-300 text-steel-600 focus:ring-steel-500">
                    <span class="text-xs font-semibold text-slate-700">Kapster Aktif Bekerja (Tampil di opsi reservasi)</span>
                </label>
            </div>

            <div class="pt-4 border-t border-slate-200 flex justify-end gap-3">
                <a href="{{ route('admin.kapsters.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-steel-500 hover:bg-steel-600 text-white font-bold text-xs shadow-md shadow-steel-500/20 transition-all">
                    Simpan Kapster
                </button>
            </div>
        </form>
    </div>
</x-admin-layout>
