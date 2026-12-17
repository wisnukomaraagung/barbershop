<x-admin-layout title="Edit Layanan - Admin Vintage Blade" header="Edit Layanan: {{ $layanan->name }}">
    <div class="max-w-2xl space-y-6">
        <a href="{{ route('admin.layanans.index') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-slate-500 hover:text-steel-600 transition-colors">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
            Kembali ke Daftar Layanan
        </a>

        <form method="POST" action="{{ route('admin.layanans.update', $layanan) }}" class="bg-white border border-slate-200 rounded-3xl p-8 shadow-sm space-y-6">
            @csrf
            @method('PUT')

            <!-- Name -->
            <div>
                <label for="name" class="block text-xs font-semibold text-slate-700 mb-1">Nama Layanan</label>
                <input type="text" id="name" name="name" value="{{ old('name', $layanan->name) }}" required
                    class="w-full bg-white border border-slate-300 rounded-xl px-4 py-3 text-sm text-slate-900 focus:outline-none focus:border-steel-500 focus:ring-2 focus:ring-steel-500/20 transition-colors">
                @error('name')
                    <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Price & Duration -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="price" class="block text-xs font-semibold text-slate-700 mb-1">Harga (Rupiah)</label>
                    <input type="number" id="price" name="price" value="{{ old('price', (int) $layanan->price) }}" min="0" required
                        class="w-full bg-white border border-slate-300 rounded-xl px-4 py-3 text-sm text-slate-900 focus:outline-none focus:border-steel-500 focus:ring-2 focus:ring-steel-500/20 transition-colors">
                    @error('price')
                        <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="duration_minutes" class="block text-xs font-semibold text-slate-700 mb-1">Estimasi Durasi (Menit)</label>
                    <input type="number" id="duration_minutes" name="duration_minutes" value="{{ old('duration_minutes', $layanan->duration_minutes) }}" min="5" max="480" required
                        class="w-full bg-white border border-slate-300 rounded-xl px-4 py-3 text-sm text-slate-900 focus:outline-none focus:border-steel-500 focus:ring-2 focus:ring-steel-500/20 transition-colors">
                    @error('duration_minutes')
                        <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <!-- Description -->
            <div>
                <label for="description" class="block text-xs font-semibold text-slate-700 mb-1">Deskripsi Layanan</label>
                <textarea id="description" name="description" rows="3"
                    class="w-full bg-white border border-slate-300 rounded-xl px-4 py-3 text-sm text-slate-900 focus:outline-none focus:border-steel-500 focus:ring-2 focus:ring-steel-500/20 transition-colors">{{ old('description', $layanan->description) }}</textarea>
                @error('description')
                    <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Active Status -->
            <div class="pt-2">
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $layanan->is_active) ? 'checked' : '' }}
                        class="w-4 h-4 rounded bg-white border-slate-300 text-steel-600 focus:ring-steel-500">
                    <span class="text-xs font-semibold text-slate-700">Layanan Aktif (Dapat dipilih pelanggan di menu booking)</span>
                </label>
            </div>

            <div class="pt-4 border-t border-slate-200 flex justify-end gap-3">
                <a href="{{ route('admin.layanans.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-steel-500 hover:bg-steel-600 text-white font-bold text-xs shadow-md shadow-steel-500/20 transition-all">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</x-admin-layout>
