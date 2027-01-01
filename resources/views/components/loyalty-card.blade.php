@props([
    'stamps' => 0,
    'claimedMilestones' => [],
    'admin' => false,
    'customer' => null,
])

@php
    $loyaltyStamps = (int) $stamps;
    $claimedMilestones = is_array($claimedMilestones) ? $claimedMilestones : [];
@endphp

<div class="relative overflow-hidden rounded-3xl border border-[#d4af6a]/40 bg-[#171717] p-5 text-[#f5f0e6] shadow-xl sm:p-6">
    <div class="absolute -right-16 -top-20 h-44 w-44 rounded-full border border-[#d4af6a]/20"></div>
    <div class="absolute -right-8 -top-12 h-28 w-28 rounded-full border border-[#d4af6a]/20"></div>

    <div class="relative flex items-start justify-between gap-4">
        <div class="flex items-center gap-3">
            <img src="{{ asset('images/edo-paras-logo.png') }}" alt="Edo Paras Barbershop" class="h-12 w-12 rounded-full border border-[#d4af6a]/50 object-cover">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.22em] text-[#d4af6a]">Edo Paras</p>
                <h2 class="mt-1 text-lg font-bold">Kartu Loyalitas</h2>
            </div>
        </div>
        <div class="rounded-full border border-[#d4af6a]/40 px-3 py-1.5 text-right">
            <span class="text-xs font-bold text-[#d4af6a]">{{ $loyaltyStamps }} / 8</span>
        </div>
    </div>

    <div class="relative mt-6 grid grid-cols-4 gap-x-2 gap-y-4 sm:grid-cols-8 sm:gap-2">
        @for($stamp = 1; $stamp <= 8; $stamp++)
            @php
                $filled = $stamp <= $loyaltyStamps;
                $milestone = in_array($stamp, [3, 6, 8], true);
                $claimed = in_array($stamp, $claimedMilestones, true);
            @endphp
            <div class="min-w-0 text-center">
                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full border-2 {{ $filled ? 'border-[#d4af6a] bg-[#d4af6a] text-[#171717] shadow-[0_0_18px_rgba(212,175,106,.28)]' : 'border-[#d4af6a]/35 bg-[#242424] text-[#f5f0e6]/60' }} {{ $claimed ? 'ring-2 ring-green-500 ring-offset-2 ring-offset-[#171717]' : '' }}">
                    @if($filled)
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" aria-hidden="true">
                            <path d="m5 12 4 4L19 7" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    @else
                        <span class="text-sm font-bold">{{ $stamp }}</span>
                    @endif
                </div>

                @if($milestone)
                    @if($claimed)
                        <p class="mt-2 text-[9px] font-bold text-green-400">Sudah klaim</p>
                    @elseif($admin && $customer && $loyaltyStamps >= $stamp)
                        <form method="POST" action="{{ route('admin.customers.loyalty.claim', $customer) }}" class="mt-2">
                            @csrf
                            <input type="hidden" name="milestone" value="{{ $stamp }}">
                            <button type="submit" class="rounded-md bg-[#d4af6a] px-2 py-1 text-[9px] font-bold text-[#171717] hover:bg-[#b99550]">
                                Klaim
                            </button>
                        </form>
                    @else
                        <p class="mt-2 text-[9px] font-semibold {{ $filled ? 'text-[#d4af6a]' : 'text-[#f5f0e6]/45' }}">
                            {{ $stamp === 3 ? 'Only 10K' : ($stamp === 6 ? 'Gratis cuci' : 'Gratis pangkas') }}
                        </p>
                    @endif
                @endif
            </div>
        @endfor
    </div>
</div>
