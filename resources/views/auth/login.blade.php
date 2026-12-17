<x-guest-layout>
    <div class="mb-6 text-center space-y-1">
        <h2 class="font-serif-vintage text-2xl font-bold text-slate-900">Selamat Datang Kembali</h2>
        <p class="text-xs text-slate-500">Masuk ke akun Anda untuk melakukan reservasi & cek poin loyalty.</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-xs font-semibold text-slate-700 mb-1">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                class="w-full bg-white border border-slate-300 rounded-xl px-4 py-3 text-sm text-slate-900 focus:outline-none focus:border-steel-500 focus:ring-2 focus:ring-steel-500/20 transition-colors">
            <x-input-error :messages="$errors->get('email')" class="mt-1 text-xs text-rose-600" />
        </div>

        <!-- Password -->
        <div>
            <div class="flex items-center justify-between mb-1">
                <label for="password" class="block text-xs font-semibold text-slate-700">Password</label>
                @if (Route::has('password.request'))
                    <a class="text-xs text-steel-600 hover:text-steel-700 font-medium" href="{{ route('password.request') }}">
                        Lupa password?
                    </a>
                @endif
            </div>
            <input id="password" type="password" name="password" required autocomplete="current-password"
                class="w-full bg-white border border-slate-300 rounded-xl px-4 py-3 text-sm text-slate-900 focus:outline-none focus:border-steel-500 focus:ring-2 focus:ring-steel-500/20 transition-colors">
            <x-input-error :messages="$errors->get('password')" class="mt-1 text-xs text-rose-600" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center justify-between pt-1">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me" type="checkbox" class="w-4 h-4 rounded bg-white border-slate-300 text-steel-600 focus:ring-steel-500" name="remember">
                <span class="ms-2 text-xs text-slate-600">Ingat Saya</span>
            </label>
        </div>

        <button type="submit" class="w-full py-3.5 rounded-xl bg-gradient-to-r from-steel-500 to-steel-600 hover:from-steel-600 hover:to-steel-700 text-white font-bold text-sm shadow-lg shadow-steel-500/25 transition-all hover:scale-[1.01]">
            Masuk ke Akun
        </button>

        <div class="text-center pt-2">
            <span class="text-xs text-slate-500">Belum punya akun?</span>
            <a href="{{ route('register') }}" class="text-xs font-semibold text-steel-600 hover:underline ms-1">
                Daftar Sekarang
            </a>
        </div>
    </form>

    <!-- Demo Accounts Info -->
    <div class="mt-6 pt-5 border-t border-slate-200 text-[11px] space-y-2">
        <span class="text-slate-500 font-semibold block uppercase tracking-wider text-[10px]">Akun Demo untuk Pengujian:</span>
        <div class="p-3 rounded-xl bg-steel-50/70 border border-steel-100 space-y-1">
            <div class="flex justify-between">
                <span class="text-slate-600">Admin/Owner:</span>
                <span class="font-mono font-semibold text-steel-700">admin@barbershop.com</span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-600">Customer Normal:</span>
                <span class="font-mono text-slate-700">customer@barbershop.com</span>
            </div>
            <div class="flex justify-between pt-1 border-t border-steel-100">
                <span class="text-slate-500">Password semua akun:</span>
                <span class="font-mono font-bold text-slate-900">password</span>
            </div>
        </div>
    </div>
</x-guest-layout>
