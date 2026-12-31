<x-customer-layout title="Profil Saya">

<section class="py-8 sm:py-12">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

        <h1 class="text-2xl font-bold text-primary mb-1">Profil Saya</h1>
        <p class="text-sm text-warmgray-600 mb-8">Kelola data akun dan informasi pribadi Anda.</p>

        {{-- Statistik loyalitas --}}
        @php
            $loyaltyStamps = (int) ($customer->loyalty_stamps ?? 0);
            $claimedMilestones = $customer->loyalty_claimed_milestones ?? [];
        @endphp
        <div class="card p-5 mb-8">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-sm font-semibold text-primary">Kartu Loyalitas Edo Paras</p>
                    <p class="mt-1 text-xs text-warmgray-600">Setiap selesai cukur, minta 1 cap ke kapster.</p>
                </div>
                <div class="text-right">
                    <p class="text-[10px] uppercase tracking-wider text-warmgray-500">Total Cukur</p>
                    <p class="text-2xl font-bold text-accent">{{ $customer->total_kunjungan }}</p>
                </div>
            </div>
            <div class="mt-5 grid grid-cols-4 gap-2 sm:gap-3">
                @for($stamp = 1; $stamp <= 8; $stamp++)
                    @php
                        $filled = $stamp <= $loyaltyStamps;
                        $reward = in_array($stamp, [3, 6, 8], true);
                        $claimed = in_array($stamp, $claimedMilestones, true);
                    @endphp
                    <div class="text-center">
                        <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full border-2 {{ $filled ? 'border-accent bg-accent text-white' : 'border-warmgray-300 bg-white text-primary' }} {{ $claimed ? 'ring-2 ring-green-500 ring-offset-2' : '' }}">
                            <span class="text-lg font-bold">{{ $stamp }}</span>
                        </div>
                        @if($reward)
                            <p class="mt-1 text-[9px] font-semibold {{ $claimed ? 'text-green-700' : 'text-accent' }}">
                                {{ $stamp === 3 ? 'Only 10K' : ($stamp === 6 ? 'Gratis cuci' : 'Gratis pangkas') }}
                            </p>
                        @endif
                    </div>
                @endfor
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

        <form method="POST" action="{{ route('customer.profile.update') }}" class="card p-6 sm:p-8 space-y-5">
            @csrf
            @method('PATCH')

            <div>
                <label for="name" class="block text-sm font-medium text-primary mb-1">Nama Lengkap</label>
                <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required
                    class="w-full rounded-lg border-warmgray-200 bg-warmgray-50 focus:border-primary focus:ring-primary">
                @error('name') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-primary mb-1">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required
                    class="w-full rounded-lg border-warmgray-200 bg-warmgray-50 focus:border-primary focus:ring-primary">
                @error('email') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="no_hp" class="block text-sm font-medium text-primary mb-1">No. HP</label>
                <input id="no_hp" type="tel" name="no_hp" value="{{ old('no_hp', $customer->no_hp) }}"
                    class="w-full rounded-lg border-warmgray-200 bg-warmgray-50 focus:border-primary focus:ring-primary"
                    placeholder="08xxxxxxxxxx">
                @error('no_hp') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="pt-2 border-t border-warmgray-100">
                <p class="text-sm font-semibold text-primary mb-3">Ubah Password <span class="font-normal text-warmgray-500">(kosongkan bila tidak ingin mengganti)</span></p>
                <div class="space-y-4">
                    <div>
                        <label for="password" class="block text-sm font-medium text-primary mb-1">Password Baru</label>
                        <input id="password" type="password" name="password"
                            class="w-full rounded-lg border-warmgray-200 bg-warmgray-50 focus:border-primary focus:ring-primary">
                        @error('password') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-primary mb-1">Ulangi Password Baru</label>
                        <input id="password_confirmation" type="password" name="password_confirmation"
                            class="w-full rounded-lg border-warmgray-200 bg-warmgray-50 focus:border-primary focus:ring-primary">
                    </div>
                </div>
            </div>

            <button type="submit"
                    class="w-full sm:w-auto px-8 py-3 rounded-xl bg-accent hover:bg-accent-hover text-white font-bold text-sm transition-colors">
                Simpan Perubahan
            </button>
        </form>
    </div>
</section>

</x-customer-layout>
