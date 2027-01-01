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

{{-- Kartu Loyalitas – layout landscape dua kolom seperti kartu fisik --}}
<div class="overflow-hidden rounded-2xl shadow-2xl border border-[#d4af6a]/30"
     style="font-family: 'Arial', sans-serif;">
    <div class="flex flex-col sm:flex-row">

        {{-- SISI KIRI – Hitam dengan logo & hadiah --}}
        <div class="relative flex flex-col justify-between bg-[#111111] text-[#f5f0e6] sm:w-2/5 p-6"
             style="background: linear-gradient(145deg, #1a1a1a 0%, #0d0d0d 100%);">

            {{-- Diagonal stripe border kiri bawah (dekoratif) --}}
            <div class="absolute bottom-0 left-0 w-full h-1.5 opacity-80"
                 style="background: repeating-linear-gradient(135deg, #e63946 0px, #e63946 6px, #ffffff 6px, #ffffff 12px, #1d3a8a 12px, #1d3a8a 18px);"></div>

            {{-- Logo --}}
            <div>
                <div class="flex flex-col items-center mb-4">
                    <img src="{{ asset('images/edo-paras-logo.png') }}"
                         alt="Edpa Barber"
                         class="h-16 w-16 rounded-full border-2 border-[#d4af6a]/60 object-cover mb-2"
                         onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                    <div class="h-16 w-16 rounded-full border-2 border-[#d4af6a]/60 bg-[#222] items-center justify-center hidden"
                         aria-hidden="true">
                        <span class="text-[#d4af6a] font-black text-xl">E</span>
                    </div>
                    <div class="mt-2 border-b border-[#d4af6a]/40 pb-2 text-center w-full">
                        <p class="text-[10px] font-semibold tracking-[0.3em] uppercase text-[#d4af6a]/80">BARBER</p>
                    </div>
                </div>

                {{-- Hadiah spesial --}}
                <div class="mb-4">
                    <p class="text-center text-[10px] font-black uppercase tracking-[0.25em] text-[#d4af6a] mb-3">
                        — Hadiah Spesial —
                    </p>

                    @php
                        $hadiahs = [
                            ['cap' => 3, 'label' => 'Cukur Only 10K',   'icon' => 'M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 14.5v-9l6 4.5-6 4.5z'],
                            ['cap' => 6, 'label' => 'Gratis Cuci Rambut','icon' => 'M17 8C8 10 5.9 16.17 3.82 19.09L5.71 21l1-1c.91.91 1.96 1 3.29 1s2.38-.09 3.29-1c.91.91 1.96 1 3.29 1s2.38-.09 3.29-1l1 1 1.89-1.91C21.1 15.17 19 10 17 8zm-5 11c-.55 0-1-.45-1-1s.45-1 1-1 1 .45 1 1-.45 1-1 1z'],
                            ['cap' => 8, 'label' => 'Gratis Pangkas',   'icon' => 'M9.64 7.64c.23-.5.36-1.05.36-1.64 0-2.21-1.79-4-4-4S2 3.79 2 6s1.79 4 4 4c.59 0 1.14-.13 1.64-.36L10 12l-2.36 2.36C7.14 14.13 6.59 14 6 14c-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4c0-.59-.13-1.14-.36-1.64L12 14l7 7h3v-1L9.64 7.64zM6 8c-1.1 0-2-.89-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm0 12c-1.1 0-2-.89-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm6-7.5c-.28 0-.5-.22-.5-.5s.22-.5.5-.5.5.22.5.5-.22.5-.5.5zM19 3l-6 6 2 2 7-7V3z'],
                        ];
                    @endphp

                    <div class="space-y-2">
                        @foreach($hadiahs as $h)
                            <div class="flex items-center gap-2.5">
                                <div class="flex-shrink-0 w-7 h-7 rounded-full border border-[#d4af6a]/60 bg-[#d4af6a]/10 flex items-center justify-center">
                                    <svg class="w-3.5 h-3.5 text-[#d4af6a]" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                        <path d="{{ $h['icon'] }}"/>
                                    </svg>
                                </div>
                                <div class="flex items-center gap-1.5 text-xs font-bold uppercase tracking-wide">
                                    <span class="text-[#d4af6a]">Cap ke-{{ $h['cap'] }}</span>
                                    <span class="text-[#f5f0e6]/30">|</span>
                                    <span class="text-[#f5f0e6]">{{ $h['label'] }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <p class="text-[9px] text-[#f5f0e6]/50 italic">
                Tunjukkan kartu ke kapster untuk klaim hadiah.
            </p>
        </div>

        {{-- SISI KANAN – Putih/krem dengan grid stamp --}}
        <div class="relative flex flex-col bg-[#faf8f3] sm:w-3/5 p-5 sm:p-6">

            {{-- Diagonal stripe border kanan atas (dekoratif) --}}
            <div class="absolute top-0 right-0 w-full h-1.5 opacity-80"
                 style="background: repeating-linear-gradient(135deg, #e63946 0px, #e63946 6px, #ffffff 6px, #ffffff 12px, #1d3a8a 12px, #1d3a8a 18px);"></div>

            {{-- Header --}}
            <div class="mb-4 pt-2">
                <p class="text-[10px] font-bold uppercase tracking-[0.3em] text-[#8a7540]">Kartu Loyalitas</p>
                <h2 class="text-2xl font-black text-[#111111] leading-none">
                    KUMPULKAN
                    <span class="text-[#d4af6a]"> 8 CAP</span>
                </h2>
                <p class="text-[11px] text-[#555] mt-1">Setiap selesai cukur, minta 1 cap ke kapster.</p>
            </div>

            {{-- Grid stamp 4x2 --}}
            <div class="grid grid-cols-4 gap-2 mb-4">
                @for($stamp = 1; $stamp <= 8; $stamp++)
                    @php
                        $filled     = $stamp <= $loyaltyStamps;
                        $milestone  = in_array($stamp, [3, 6, 8], true);
                        $claimed    = in_array($stamp, $claimedMilestones, true);
                        $milestoneLabel = match($stamp) {
                            3 => 'Only 10K',
                            6 => 'Gratis cuci',
                            8 => 'Gratis pangkas',
                            default => ''
                        };
                    @endphp
                    <div class="flex flex-col items-center gap-1">
                        {{-- Lingkaran stamp --}}
                        <div class="w-12 h-12 rounded-full border-[3px] flex items-center justify-center
                            {{ $filled
                                ? 'border-[#d4af6a] bg-[#d4af6a] text-[#111111]'
                                : 'border-[#d4af6a]/50 bg-white text-[#333]' }}
                            {{ $claimed ? 'ring-2 ring-green-500 ring-offset-1' : '' }}
                            shadow-sm">
                            @if($filled && !$claimed)
                                {{-- Terisi tapi belum diklaim: tampilkan nomor dengan background emas --}}
                                <span class="text-sm font-black text-[#111]">{{ $stamp }}</span>
                            @elseif($claimed)
                                {{-- Sudah diklaim: centang hijau --}}
                                <svg class="w-5 h-5 text-green-600" viewBox="0 0 24 24" fill="none"
                                     stroke="currentColor" stroke-width="3" aria-hidden="true">
                                    <path d="m5 12 4 4L19 7" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            @else
                                <span class="text-sm font-black text-[#333]">{{ $stamp }}</span>
                            @endif
                        </div>

                        {{-- Label milestone / aksi klaim --}}
                        @if($milestone)
                            @if($claimed)
                                <p class="text-[8px] font-bold text-green-600 text-center leading-tight">Sudah klaim</p>
                            @elseif($admin && $customer && $loyaltyStamps >= $stamp)
                                <form method="POST" action="{{ route('admin.customers.loyalty.claim', $customer) }}">
                                    @csrf
                                    <input type="hidden" name="milestone" value="{{ $stamp }}">
                                    <button type="submit"
                                            class="rounded bg-[#d4af6a] px-1.5 py-0.5 text-[8px] font-black text-[#111] hover:bg-[#b99550] transition-colors">
                                        Klaim
                                    </button>
                                </form>
                            @else
                                <p class="text-[8px] font-bold text-center leading-tight
                                    {{ $filled ? 'text-[#8a7540]' : 'text-[#999]' }}">
                                    {{ $milestoneLabel }}
                                </p>
                            @endif
                        @endif
                    </div>
                @endfor
            </div>

            {{-- Divider --}}
            <hr class="border-[#d4af6a]/30 mb-3">

            {{-- Instruksi 3 langkah --}}
            <div class="grid grid-cols-3 gap-2 mb-4">
                @php
                    $steps = [
                        ['no' => 1, 'text' => 'Cukur di Edpa Barber'],
                        ['no' => 2, 'text' => 'Minta cap ke kapster'],
                        ['no' => 3, 'text' => 'Klaim hadiah di cap ke-3, 6, dan 8'],
                    ];
                @endphp
                @foreach($steps as $step)
                    <div class="flex items-start gap-1.5">
                        <div class="flex-shrink-0 w-5 h-5 rounded-full border-2 border-[#d4af6a]/60 bg-white flex items-center justify-center">
                            <span class="text-[9px] font-black text-[#8a7540]">{{ $step['no'] }}</span>
                        </div>
                        <p class="text-[9px] text-[#555] leading-tight">{{ $step['text'] }}</p>
                    </div>
                @endforeach
            </div>

            {{-- Nama pelanggan --}}
            <div class="flex items-end gap-2 mt-auto">
                <span class="text-[11px] font-semibold text-[#333] whitespace-nowrap">Nama:</span>
                @if($customer)
                    <span class="flex-1 border-b border-[#333]/40 pb-0.5 text-sm font-bold text-[#111]">
                        {{ $customer->user->name ?? $customer->name ?? '' }}
                    </span>
                @else
                    <span class="flex-1 border-b border-[#333]/40 pb-0.5 text-sm">&nbsp;</span>
                @endif
                {{-- Jumlah stamp saat ini --}}
                <span class="text-[10px] font-bold text-[#8a7540] whitespace-nowrap">{{ $loyaltyStamps }} / 8 cap</span>
            </div>
        </div>

    </div>
</div>
