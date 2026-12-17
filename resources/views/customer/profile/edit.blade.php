<x-customer-layout title="Profil Saya - Vintage Blade Barbershop">
    <div class="py-12 max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <div>
            <span class="text-xs font-bold uppercase tracking-widest text-steel-600">Pengaturan Akun</span>
            <h1 class="font-serif-vintage text-3xl font-bold text-slate-900 mt-1">Profil Saya</h1>
            <p class="text-sm text-slate-600">Kelola informasi data diri dan nomor kontak untuk kemudahan reservasi.</p>
        </div>

        <form method="POST" action="{{ route('customer.profile.update') }}" class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-10 shadow-xl shadow-steel-900/5 space-y-6">
            @csrf
            @method('PATCH')

            <!-- Name -->
            <div>
                <label for="name" class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap</label>
                <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required
                    class="w-full bg-white border border-slate-300 rounded-xl px-4 py-3 text-sm text-slate-900 focus:outline-none focus:border-steel-500 focus:ring-2 focus:ring-steel-500/20 transition-colors">
                @error('name')
                    <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Email -->
            <div>
                <label for="email" class="block text-xs font-semibold text-slate-700 mb-1">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required
                    class="w-full bg-white border border-slate-300 rounded-xl px-4 py-3 text-sm text-slate-900 focus:outline-none focus:border-steel-500 focus:ring-2 focus:ring-steel-500/20 transition-colors">
                @error('email')
                    <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Phone Number -->
            <div>
                <label for="phone" class="block text-xs font-semibold text-slate-700 mb-1">Nomor WhatsApp / HP</label>
                <input type="text" id="phone" name="phone" value="{{ old('phone', $customer->phone) }}" placeholder="Contoh: 081234567890"
                    class="w-full bg-white border border-slate-300 rounded-xl px-4 py-3 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-steel-500 focus:ring-2 focus:ring-steel-500/20 transition-colors">
                <span class="text-[11px] text-slate-500 mt-1 block">Nomor ini digunakan untuk konfirmasi reservasi dan pengingat jadwal cukur.</span>
                @error('phone')
                    <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Password Section -->
            <div class="pt-4 border-t border-slate-200 space-y-4">
                <h3 class="text-sm font-semibold text-slate-900">Ganti Password (Kosongkan jika tidak ingin mengubah)</h3>

                <div>
                    <label for="password" class="block text-xs font-semibold text-slate-700 mb-1">Password Baru</label>
                    <input type="password" id="password" name="password" autocomplete="new-password"
                        class="w-full bg-white border border-slate-300 rounded-xl px-4 py-3 text-sm text-slate-900 focus:outline-none focus:border-steel-500 focus:ring-2 focus:ring-steel-500/20 transition-colors">
                    @error('password')
                        <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-semibold text-slate-700 mb-1">Konfirmasi Password Baru</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password"
                        class="w-full bg-white border border-slate-300 rounded-xl px-4 py-3 text-sm text-slate-900 focus:outline-none focus:border-steel-500 focus:ring-2 focus:ring-steel-500/20 transition-colors">
                </div>
            </div>

            <div class="pt-4">
                <button type="submit" class="w-full sm:w-auto px-8 py-3 rounded-xl bg-steel-500 hover:bg-steel-600 text-white font-bold text-sm shadow-lg shadow-steel-500/20 transition-all hover:scale-105 active:scale-95">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</x-customer-layout>
