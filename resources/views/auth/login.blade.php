<x-guest-layout title="Masuk">
    <h1 class="text-xl font-bold text-primary text-center">Masuk ke Akun Anda</h1>
    <p class="text-sm text-warmgray-600 text-center mt-1 mb-6">Silakan masuk untuk melakukan reservasi</p>

    @if (session('status'))
        <p class="mb-4 text-sm text-green-600">{{ session('status') }}</p>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf
        <div>
            <label for="email" class="block text-sm font-medium text-primary mb-1">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                class="w-full rounded-lg border-warmgray-200 bg-warmgray-50 focus:border-primary focus:ring-primary @error('email') border-red-400 @enderror"
                placeholder="nama@email.com">
            @error('email') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div x-data="{ showPassword: false }">
            <label for="password" class="block text-sm font-medium text-primary mb-1">Password</label>
            <div class="relative">
                <input id="password" :type="showPassword ? 'text' : 'password'" name="password" required autocomplete="current-password"
                    class="w-full rounded-lg border-warmgray-200 bg-warmgray-50 pr-12 focus:border-primary focus:ring-primary @error('password') border-red-400 @enderror"
                    placeholder="••••••••">
                <button type="button" @click="showPassword = !showPassword"
                    class="absolute inset-y-0 right-0 flex items-center px-3 text-warmgray-500 hover:text-primary focus:outline-none"
                    :aria-label="showPassword ? 'Sembunyikan password' : 'Tampilkan password'"
                    :title="showPassword ? 'Sembunyikan password' : 'Tampilkan password'">
                    <svg x-show="!showPassword" class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .638C20.573 16.49 16.638 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <svg x-show="showPassword" class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true" x-cloak>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.98 8.223A10.477 10.477 0 001.934 12.77a1.012 1.012 0 000 .639C3.423 17.51 7.36 20.5 12 20.5c1.703 0 3.318-.403 4.74-1.123M6.228 6.228A10.451 10.451 0 0112 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .638a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m0 0a3 3 0 004.244 4.244m0 0l4.878 4.878M12.878 9.878L9.122 13.122"/>
                    </svg>
                </button>
            </div>
            @error('password') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <label class="flex items-center gap-2 text-sm text-warmgray-700 select-none">
            <input type="checkbox" name="remember" class="rounded border-warmgray-300 text-primary focus:ring-primary">
            Ingat saya
        </label>

        <button type="submit" class="w-full py-3 rounded-xl bg-primary hover:bg-primary-dark text-white font-semibold transition-colors">
            Masuk
        </button>
    </form>

    <div class="flex flex-col gap-2 mt-6 text-sm text-center">
        <a href="{{ route('password.request') }}" class="text-warmgray-600 hover:text-primary">Lupa password?</a>
        <p class="text-warmgray-600">
            Belum punya akun?
            <a href="{{ route('register') }}" class="font-semibold text-accent hover:text-accent-hover">Daftar sekarang</a>
        </p>
        <a href="{{ route('home') }}" class="text-warmgray-500 hover:text-primary mt-2">&larr; Kembali ke beranda</a>
    </div>
</x-guest-layout>
