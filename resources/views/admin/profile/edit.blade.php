<x-admin-layout title="Profil Admin">

<div class="max-w-3xl">
    <div class="mb-6">
        <h2 class="text-xl font-bold text-primary">Profil Admin</h2>
        <p class="text-sm text-warmgray-600 mt-1">Kelola informasi akun, nomor HP/WhatsApp, dan password administrator.</p>
    </div>

    {{-- Ringkasan Akun --}}
    <div class="card p-5 mb-6 flex flex-col sm:flex-row sm:items-center gap-4">
        <div class="w-14 h-14 rounded-full bg-primary/10 text-primary font-bold text-xl flex items-center justify-center flex-shrink-0">
            {{ substr($user->name, 0, 1) }}
        </div>
        <div class="flex-1 min-w-0">
            <div class="flex items-center gap-2 flex-wrap">
                <p class="text-base font-bold text-primary truncate">{{ $user->name }}</p>
                <span class="badge-terkonfirmasi">Admin</span>
            </div>
            <p class="text-xs text-warmgray-600 mt-1">{{ $user->email }} &middot; {{ $user->no_hp ?? 'No. HP belum diisi' }}</p>
        </div>
        <div class="text-xs text-warmgray-500">
            Terdaftar sejak {{ $user->created_at?->translatedFormat('d M Y') ?? '-' }}
        </div>
    </div>

    @if($errors->any())
        <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.profile.update') }}" class="card p-6 sm:p-8 space-y-5">
        @csrf
        @method('PATCH')

        <div>
            <label for="name" class="block text-sm font-medium text-primary mb-1">Nama Lengkap</label>
            <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required
                   class="w-full rounded-lg border-warmgray-200 bg-warmgray-50 focus:border-primary focus:ring-primary">
            @error('name') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="email" class="block text-sm font-medium text-primary mb-1">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required
                       class="w-full rounded-lg border-warmgray-200 bg-warmgray-50 focus:border-primary focus:ring-primary">
                @error('email') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="no_hp" class="block text-sm font-medium text-primary mb-1">No. HP / WhatsApp</label>
                <input id="no_hp" type="tel" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}"
                       class="w-full rounded-lg border-warmgray-200 bg-warmgray-50 focus:border-primary focus:ring-primary"
                       placeholder="08xxxxxxxxxx">
                @error('no_hp') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="pt-3 border-t border-warmgray-200">
            <p class="text-sm font-semibold text-primary mb-3">
                Ubah Password <span class="font-normal text-warmgray-500">(kosongkan bila tidak ingin mengganti)</span>
            </p>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="password" class="block text-sm font-medium text-primary mb-1">Password Baru</label>
                    <input id="password" type="password" name="password" autocomplete="new-password"
                           class="w-full rounded-lg border-warmgray-200 bg-warmgray-50 focus:border-primary focus:ring-primary"
                           placeholder="Minimal 8 karakter">
                    @error('password') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-primary mb-1">Ulangi Password Baru</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password"
                           class="w-full rounded-lg border-warmgray-200 bg-warmgray-50 focus:border-primary focus:ring-primary"
                           placeholder="Ulangi password baru">
                </div>
            </div>
        </div>

        <div class="pt-2 flex items-center gap-3">
            <button type="submit"
                    class="px-6 py-2.5 rounded-xl bg-accent hover:bg-accent-hover text-white font-bold text-sm transition-colors">
                Simpan Perubahan
            </button>
            <a href="{{ route('admin.dashboard') }}"
               class="px-5 py-2.5 rounded-xl bg-white border border-warmgray-200 text-warmgray-600 hover:bg-warmgray-50 text-sm font-medium transition-colors">
                Kembali ke Dashboard
            </a>
        </div>
    </form>
</div>

</x-admin-layout>
