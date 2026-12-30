<x-customer-layout title="Booking Reservasi">

<section class="py-8 sm:py-12" x-data="bookingStepper()" x-init="init()">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="mb-8">
            <h1 class="text-2xl font-bold text-primary">Booking Reservasi</h1>
            <p class="text-sm text-warmgray-600 mt-1">Pilih layanan, kapster, tanggal, dan jam kunjungan Anda.</p>
        </div>

        {{-- Indikator langkah --}}
        <div class="mb-8">
            <div class="flex items-center justify-between gap-2">
                @php $steps = [1 => 'Layanan', 2 => 'Kapster', 3 => 'Tanggal', 4 => 'Jam']; @endphp
                @foreach($steps as $no => $label)
                    <div class="flex-1 flex flex-col items-center gap-1.5" :class="step >= {{ $no }} ? '' : 'opacity-40'">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold transition-colors"
                             :class="step > {{ $no }} ? 'bg-green-500 text-white' : (step === {{ $no }} ? 'bg-accent text-white' : 'bg-warmgray-200 text-warmgray-600')">
                            <span x-show="step > {{ $no }}">✓</span>
                            <span x-show="step <= {{ $no }}">{{ $no }}</span>
                        </div>
                        <span class="text-[10px] sm:text-xs font-medium text-warmgray-600">{{ $label }}</span>
                    </div>
                @endforeach
            </div>
            <div class="mt-3 h-1 bg-warmgray-200 rounded-full overflow-hidden">
                <div class="h-full bg-accent transition-all duration-300" :style="'width:' + (step / 4 * 100) + '%'"></div>
            </div>
        </div>

        {{-- Info loyalitas --}}
        @if($statusLoyalitas['eligible'])
            <div class="mb-6 p-4 rounded-xl bg-green-50 border border-green-200 flex items-center gap-3">
                <span class="text-xl">🎉</span>
                <p class="text-sm text-green-800">
                    <strong>Anda berhak diskon {{ $statusLoyalitas['persen_diskon'] }}%!</strong>
                    Diskon akan otomatis diterapkan pada booking ini.
                </p>
            </div>
        @endif

        {{-- Error --}}
        @if($errors->any())
            <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- STEP 1: Layanan --}}
        <div x-show="step === 1" class="space-y-4">
            <h2 class="font-semibold text-primary">1. Pilih Layanan</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @foreach($layanans as $layanan)
                    <button type="button" @click="pilihLayanan({{ $layanan->id }}, {{ $layanan->harga }}, '{{ $layanan->nama }}')"
                            class="card p-4 text-left hover:border-accent transition-colors"
                            :class="layanan_id === {{ $layanan->id }} ? 'border-accent ring-2 ring-accent/30' : ''">
                        <div class="flex justify-between items-start gap-2">
                            <h3 class="font-semibold text-primary text-sm">{{ $layanan->nama }}</h3>
                            <span class="text-[10px] bg-warmgray-100 text-warmgray-600 px-2 py-0.5 rounded-full whitespace-nowrap">{{ $layanan->durasi_menit }} mnt</span>
                        </div>
                        <p class="text-xs text-warmgray-600 mt-1.5 leading-relaxed">{{ \Illuminate\Support\Str::limit($layanan->deskripsi, 90) }}</p>
                        <p class="text-accent font-bold text-sm mt-2">{{ $layanan->harga_format }}</p>
                    </button>
                @endforeach
            </div>
        </div>

        {{-- STEP 2: Kapster --}}
        <div x-show="step === 2" class="space-y-4">
            <h2 class="font-semibold text-primary">2. Pilih Kapster</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @foreach($kapsters as $kapster)
                    <button type="button" @click="pilihKapster({{ $kapster->id }}, '{{ $kapster->nama }}')"
                            class="card p-4 text-left hover:border-accent transition-colors flex items-center gap-4"
                            :class="kapster_id === {{ $kapster->id }} ? 'border-accent ring-2 ring-accent/30' : ''">
                        <div class="w-12 h-12 rounded-full bg-primary/10 text-primary font-bold flex items-center justify-center flex-shrink-0 overflow-hidden">
                            @if($kapster->foto)
                                <img src="{{ asset('storage/'.$kapster->foto) }}" alt="{{ $kapster->nama }}" class="w-full h-full object-cover">
                            @else
                                {{ substr($kapster->nama, 0, 1) }}
                            @endif
                        </div>
                        <div class="min-w-0">
                            <h3 class="font-semibold text-primary text-sm">{{ $kapster->nama }}</h3>
                            <p class="text-xs text-warmgray-600 mt-0.5">{{ $kapster->spesialisasi ?? 'Kapster profesional' }}</p>
                        </div>
                    </button>
                @endforeach
            </div>
        </div>

        {{-- STEP 3: Tanggal --}}
        <div x-show="step === 3" class="space-y-4">
            <h2 class="font-semibold text-primary">3. Pilih Tanggal Kunjungan</h2>
            <div class="card p-5">
                <label class="block text-sm font-medium text-primary mb-2">Tanggal</label>
                <input type="date" x-model="tanggal" :min="'{{ $minTanggal }}'" :max="'{{ $maxTanggal }}'"
                       class="w-full sm:max-w-xs rounded-lg border-warmgray-200 bg-warmgray-50 focus:border-primary focus:ring-primary">
                <p class="text-xs text-warmgray-500 mt-2">Booking maksimal 30 hari ke depan. Hari ini juga bisa (jika jam masih tersedia).</p>
            </div>
        </div>

        {{-- STEP 4: Jam --}}
        <div x-show="step === 4" class="space-y-4">
            <h2 class="font-semibold text-primary">4. Pilih Jam</h2>
            <div class="card p-5">
                <template x-if="loadingSlots">
                    <div class="flex items-center gap-2 text-sm text-warmgray-600 py-6 justify-center">
                        <svg class="w-5 h-5 animate-spin text-accent" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path></svg>
                        Memuat ketersediaan jam...
                    </div>
                </template>

                <template x-if="slotError">
                    <div class="mb-4 p-3 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm" x-text="slotError"></div>
                </template>

                <template x-if="!loadingSlots && !slotError && slots.length === 0">
                    <p class="text-sm text-warmgray-600 py-4 text-center">Tidak ada jam tersedia pada tanggal ini. Silakan ganti tanggal atau kapster.</p>
                </template>

                <div class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-5 gap-2">
                    <template x-for="slot in slots" :key="slot.jam_mulai">
                        <button type="button"
                                @click="slot.is_available && (jam_mulai = slot.jam_mulai)"
                                :disabled="!slot.is_available"
                                :class="[
                                    jam_mulai === slot.jam_mulai
                                        ? 'bg-accent text-white font-bold border-accent'
                                        : (slot.is_available
                                            ? 'bg-white text-primary border-warmgray-200 hover:border-accent'
                                            : 'bg-warmgray-100 text-warmgray-400 border-warmgray-200 cursor-not-allowed')
                                ]"
                                class="py-2.5 px-2 rounded-lg border text-sm transition-colors">
                            <span x-text="slot.jam_mulai"></span>
                        </button>
                    </template>
                </div>

                {{-- Ringkasan --}}
                <div class="mt-6 pt-4 border-t border-warmgray-100 space-y-2" x-show="jam_mulai !== ''">
                    <h3 class="font-semibold text-primary text-sm mb-2">Ringkasan Booking</h3>
                    <div class="flex justify-between text-sm"><span class="text-warmgray-600">Layanan</span><span class="font-medium text-primary" x-text="layanan_nama"></span></div>
                    <div class="flex justify-between text-sm"><span class="text-warmgray-600">Kapster</span><span class="font-medium text-primary" x-text="kapster_nama"></span></div>
                    <div class="flex justify-between text-sm"><span class="text-warmgray-600">Tanggal</span><span class="font-medium text-primary" x-text="tanggal"></span></div>
                    <div class="flex justify-between text-sm"><span class="text-warmgray-600">Jam</span><span class="font-medium text-primary" x-text="jam_mulai"></span></div>

                    @if($statusLoyalitas['eligible'])
                        <div class="flex justify-between text-sm">
                            <span class="text-warmgray-600">Harga Normal</span>
                            <span class="text-warmgray-400 line-through" x-text="formatRp(harga_awal)"></span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-green-700 font-medium">Diskon {{ $statusLoyalitas['persen_diskon'] }}%</span>
                            <span class="text-green-700 font-medium">- <span x-text="formatRp(Math.round(harga_awal * {{ $statusLoyalitas['persen_diskon'] }} / 100))"></span></span>
                        </div>
                        <div class="flex justify-between text-base font-bold pt-2 border-t border-warmgray-100">
                            <span class="text-primary">Harga Akhir</span>
                            <span class="text-accent" x-text="formatRp(harga_awal - Math.round(harga_awal * {{ $statusLoyalitas['persen_diskon'] }} / 100))"></span>
                        </div>
                    @else
                        <div class="flex justify-between text-base font-bold pt-2 border-t border-warmgray-100">
                            <span class="text-primary">Total Harga</span>
                            <span class="text-accent" x-text="formatRp(harga_awal)"></span>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Navigasi --}}
        <div class="mt-8 flex items-center justify-between gap-3">
            <button type="button" @click="step--" x-show="step > 1"
                    class="px-5 py-2.5 rounded-xl bg-white border border-warmgray-200 text-warmgray-600 hover:bg-warmgray-50 font-medium text-sm transition-colors">
                &larr; Kembali
            </button>
            <span x-show="step === 1" class="text-sm text-warmgray-400">Pilih layanan untuk melanjutkan</span>
            <button type="button"
                    x-show="step === 3"
                    @click="fetchSlots()"
                    :disabled="!tanggal || loadingSlots"
                    class="ml-auto px-6 py-2.5 rounded-xl bg-accent text-white font-bold text-sm transition-colors disabled:bg-warmgray-200 disabled:text-warmgray-400 disabled:cursor-not-allowed hover:bg-accent-hover">
                <span x-show="!loadingSlots">Lanjut &rarr;</span>
                <span x-show="loadingSlots">Memuat...</span>
            </button>
        </div>

        {{-- Form tersembunyi: submit saat step 4 --}}
        <form x-show="step === 4" method="POST" action="{{ route('customer.booking.store') }}" class="mt-6">
            @csrf
            <input type="hidden" name="layanan_id" :value="layanan_id">
            <input type="hidden" name="kapster_id" :value="kapster_id">
            <input type="hidden" name="tanggal" :value="tanggal">
            <input type="hidden" name="jam_mulai" :value="jam_mulai">
            <button type="submit" :disabled="jam_mulai === ''"
                    class="w-full sm:w-auto px-8 py-3 rounded-xl bg-accent text-white font-bold transition-colors disabled:bg-warmgray-200 disabled:text-warmgray-400 disabled:cursor-not-allowed hover:bg-accent-hover">
                Konfirmasi Booking
            </button>
        </form>
    </div>
</section>

<script>
    function bookingStepper() {
        return {
            step: 1,
            layanan_id: {{ old('layanan_id', $selectedLayananId) ? (int) old('layanan_id', $selectedLayananId) : 'null' }},
            layanan_nama: '',
            kapster_id: {{ old('kapster_id') ? (int) old('kapster_id') : 'null' }},
            kapster_nama: '',
            tanggal: @json(old('tanggal', '')),
            jam_mulai: @json(old('jam_mulai', '')),
            harga_awal: 0,
            slots: [],
            loadingSlots: false,
            slotError: '',

            init() {
                @php
                    $preselectedLayananId = old('layanan_id', $selectedLayananId);
                    $preselectedKapsterId = old('kapster_id');
                @endphp
                @if($preselectedLayananId)
                    @foreach($layanans as $layanan)
                        if ({{ $layanan->id }} === {{ (int) $preselectedLayananId }}) {
                            this.layanan_id = {{ $layanan->id }};
                            this.layanan_nama = @json($layanan->nama);
                            this.harga_awal = {{ $layanan->harga }};
                            this.step = 2;
                        }
                    @endforeach
                @endif
                @if($preselectedKapsterId)
                    @foreach($kapsters as $kapster)
                        if ({{ $kapster->id }} === {{ (int) $preselectedKapsterId }}) {
                            this.kapster_id = {{ $kapster->id }};
                            this.kapster_nama = @json($kapster->nama);
                            if (this.layanan_id) this.step = 3;
                        }
                    @endforeach
                @endif
                if (this.layanan_id && this.kapster_id && this.tanggal) {
                    this.fetchSlots();
                }
            },

            pilihLayanan(id, harga, nama) {
                this.layanan_id = id;
                this.harga_awal = harga;
                this.layanan_nama = nama;
                this.step = 2;
            },

            pilihKapster(id, nama) {
                this.kapster_id = id;
                this.kapster_nama = nama;
                this.step = 3;
            },

            async fetchSlots() {
                if (!this.tanggal || !this.layanan_id || !this.kapster_id) return;
                this.loadingSlots = true;
                this.slotError = '';
                this.jam_mulai = '';
                this.slots = [];
                try {
                    const params = new URLSearchParams({
                        tanggal: this.tanggal,
                        layanan_id: this.layanan_id,
                        kapster_id: this.kapster_id,
                    });
                    const res = await fetch('{{ route('customer.booking.slots') }}?' + params, {
                        headers: { 'Accept': 'application/json' },
                    });
                    const data = await res.json();
                    if (!res.ok) {
                        this.slotError = data.message || 'Gagal memuat ketersediaan jam.';
                        this.step = 4;
                        return;
                    }
                    this.slots = data.slots ?? [];
                    this.step = 4;
                } catch (e) {
                    console.error('Gagal memuat slot:', e);
                    this.slotError = 'Koneksi terganggu saat memuat jadwal. Silakan coba lagi.';
                    this.step = 4;
                } finally {
                    this.loadingSlots = false;
                }
            },

            formatRp(num) {
                return 'Rp ' + Number(num || 0).toLocaleString('id-ID');
            },
        };
    }
</script>

</x-customer-layout>
