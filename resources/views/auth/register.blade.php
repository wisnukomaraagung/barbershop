<x-guest-layout>
    <div class="mb-6 text-center space-y-1">
        <h2 class="font-serif-vintage text-2xl font-bold text-slate-900">Daftar Akun Baru</h2>
        <p class="text-xs text-slate-500">Bergabung dan nikmati program loyalty diskon cukur otomatis.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <!-- Name -->
        <div>
            <label for="name" class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                class="w-full bg-white border border-slate-300 rounded-xl px-4 py-3 text-sm text-slate-900 focus:outline-none focus:border-steel-500 focus:ring-2 focus:ring-steel-500/20 transition-colors">
            <x-input-error :messages="$errors->get('name')" class="mt-1 text-xs text-rose-600" />
        </div>

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-xs font-semibold text-slate-700 mb-1">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                class="w-full bg-white border border-slate-300 rounded-xl px-4 py-3 text-sm text-slate-900 focus:outline-none focus:border-steel-500 focus:ring-2 focus:ring-steel-500/20 transition-colors">
            <x-input-error :messages="$errors->get('email')" class="mt-1 text-xs text-rose-600" />
        </div>

        <!-- Phone Number -->
        <div>
            <label for="phone" class="block text-xs font-semibold text-slate-700 mb-1">Nomor WhatsApp / HP</label>
            <input id="phone" type="text" name="phone" value="{{ old('phone') }}" placeholder="Contoh: 08123456789"
                class="w-full bg-white border border-slate-300 rounded-xl px-4 py-3 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-steel-500 focus:ring-2 focus:ring-steel-500/20 transition-colors">
            <x-input-error :messages="$errors->get('phone')" class="mt-1 text-xs text-rose-600" />
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block text-xs font-semibold text-slate-700 mb-1">Password</label>
            <input id="password" type="password" name="password" required autocomplete="new-password"
                class="w-full bg-white border border-slate-300 rounded-xl px-4 py-3 text-sm text-slate-900 focus:outline-none focus:border-steel-500 focus:ring-2 focus:ring-steel-500/20 transition-colors">
            <x-input-error :messages="$errors->get('password')" class="mt-1 text-xs text-rose-600" />
        </div>

        <!-- Confirm Password -->
        <div>
            <label for="password_confirmation" class="block text-xs font-semibold text-slate-700 mb-1">Konfirmasi Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                class="w-full bg-white border border-slate-300 rounded-xl px-4 py-3 text-sm text-slate-900 focus:outline-none focus:border-steel-500 focus:ring-2 focus:ring-steel-500/20 transition-colors">
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1 text-xs text-rose-600" />
        </div>

        <button type="submit" class="w-full py-3.5 rounded-xl bg-gradient-to-r from-steel-500 to-steel-600 hover:from-steel-600 hover:to-steel-700 text-white font-bold text-sm shadow-lg shadow-steel-500/25 transition-all hover:scale-[1.01]">
            Daftar & Lanjut Booking
        </button>

        <div class="text-center pt-2">
            <span class="text-xs text-slate-500">Sudah punya akun?</span>
            <a href="{{ route('login') }}" class="text-xs font-semibold text-steel-600 hover:underline ms-1">
                Masuk di Sini
            </a>
        </div>
    </form>
</x-guest-layout>
