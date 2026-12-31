<x-guest-layout title="Daftar Akun">
    <h1 class="text-xl font-bold text-primary text-center">Daftar Akun Baru</h1>
    <p class="text-sm text-warmgray-600 text-center mt-1 mb-6">Buat akun untuk booking dan dapatkan diskon loyalitas</p>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf
        <div>
            <label for="name" class="block text-sm font-medium text-primary mb-1">Nama Lengkap</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required
                class="w-full rounded-lg border-warmgray-200 bg-warmgray-50 focus:border-primary focus:ring-primary @error('name') border-red-400 @enderror"
                placeholder="Nama Anda">
            @error('name') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="email" class="block text-sm font-medium text-primary mb-1">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required
                class="w-full rounded-lg border-warmgray-200 bg-warmgray-50 focus:border-primary focus:ring-primary @error('email') border-red-400 @enderror"
                placeholder="nama@email.com">
            @error('email') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="no_hp" class="block text-sm font-medium text-primary mb-1">No. HP <span class="text-warmgray-500 font-normal">(opsional)</span></label>
            <input id="no_hp" type="tel" name="no_hp" value="{{ old('no_hp') }}"
                class="w-full rounded-lg border-warmgray-200 bg-warmgray-50 focus:border-primary focus:ring-primary @error('no_hp') border-red-400 @enderror"
                placeholder="08xxxxxxxxxx">
            @error('no_hp') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-primary mb-1">Password</label>
            <div class="relative" x-data="{ show: false }">
                <input id="password" :type="show ? 'text' : 'password'" name="password" required
                    class="w-full rounded-lg border-warmgray-200 bg-warmgray-50 pr-11 focus:border-primary focus:ring-primary @error('password') border-red-400 @enderror"
                    placeholder="••••••••">
                <button type="button" @click="show = !show"
                    class="absolute inset-y-0 right-0 flex w-11 items-center justify-center text-warmgray-500 hover:text-primary"
                    :aria-label="show ? 'Sembunyikan password' : 'Tampilkan password'">
                    <svg x-show="!show" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z"/><circle cx="12" cy="12" r="3"/></svg>
                    <svg x-show="show" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m3 3 18 18"/><path d="M10.6 6.2A10.9 10.9 0 0 1 12 6c6 0 9.5 6 9.5 6a16 16 0 0 1-2.1 2.8M6.6 6.6C4 8.4 2.5 12 2.5 12s3.5 6 9.5 6c1.1 0 2.1-.2 3-.5"/><path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/></svg>
                </button>
            </div>
            @error('password') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-primary mb-1">Ulangi Password</label>
            <div class="relative" x-data="{ show: false }">
                <input id="password_confirmation" :type="show ? 'text' : 'password'" name="password_confirmation" required
                    class="w-full rounded-lg border-warmgray-200 bg-warmgray-50 pr-11 focus:border-primary focus:ring-primary"
                    placeholder="••••••••">
                <button type="button" @click="show = !show"
                    class="absolute inset-y-0 right-0 flex w-11 items-center justify-center text-warmgray-500 hover:text-primary"
                    :aria-label="show ? 'Sembunyikan password' : 'Tampilkan password'">
                    <svg x-show="!show" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z"/><circle cx="12" cy="12" r="3"/></svg>
                    <svg x-show="show" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m3 3 18 18"/><path d="M10.6 6.2A10.9 10.9 0 0 1 12 6c6 0 9.5 6 9.5 6a16 16 0 0 1-2.1 2.8M6.6 6.6C4 8.4 2.5 12 2.5 12s3.5 6 9.5 6c1.1 0 2.1-.2 3-.5"/><path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/></svg>
                </button>
            </div>
        </div>

        <button type="submit" class="w-full py-3 rounded-xl bg-accent hover:bg-accent-hover text-white font-bold transition-colors">
            Daftar Sekarang
        </button>
    </form>

    <div class="mt-6 text-sm text-center space-y-1">
        <p class="text-warmgray-600">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-semibold text-primary hover:text-accent">Masuk</a>
        </p>
        <a href="{{ route('home') }}" class="text-warmgray-500 hover:text-primary">&larr; Kembali ke beranda</a>
    </div>
</x-guest-layout>
