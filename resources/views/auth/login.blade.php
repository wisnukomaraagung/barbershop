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

        <div>
            <label for="password" class="block text-sm font-medium text-primary mb-1">Password</label>
            <input id="password" type="password" name="password" required
                class="w-full rounded-lg border-warmgray-200 bg-warmgray-50 focus:border-primary focus:ring-primary @error('password') border-red-400 @enderror"
                placeholder="••••••••">
            @error('password') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <label class="flex items-center gap-2 text-sm text-warmgray-700 select-none">
            <input type="checkbox" name="remember" class="rounded border-warmgray-300 text-primary focus:ring-primary">
            Ingat saya
        </label>

        @error('email') <p class="text-sm text-red-600">{{ $message }}</p> @enderror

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
