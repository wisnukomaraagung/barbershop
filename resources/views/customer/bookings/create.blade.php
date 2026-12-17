<x-customer-layout title="Reservasi Booking - Vintage Blade Barbershop">
    <div class="py-12 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8" x-data="bookingApp()">
        <!-- Header -->
        <div class="text-center mb-10 space-y-3">
            <span class="text-xs font-bold uppercase tracking-widest text-steel-600">Reservasi Mudah & Praktis</span>
            <h1 class="font-serif-vintage text-3xl sm:text-4xl font-bold text-slate-900">Booking Jadwal Cukur</h1>
            <p class="text-sm text-slate-600 max-w-lg mx-auto">
                Tentukan layanan, kapster favorit, serta jam yang sesuai dengan agenda Anda tanpa perlu antre di lokasi.
            </p>
        </div>

        <!-- Loyalty Alert Banner if Eligible -->
        @if($loyaltyStatus['is_eligible'])
            <div class="mb-8 p-5 rounded-2xl bg-gradient-to-r from-steel-50 via-white to-steel-50 border-2 border-steel-400 shadow-lg shadow-steel-500/10 flex items-start gap-4">
                <div class="p-3 rounded-xl bg-steel-500 text-white text-2xl flex-shrink-0">
                    🎉
                </div>
                <div class="space-y-1">
                    <div class="flex items-center gap-2">
                        <h2 class="text-base font-bold text-steel-700">SELAMAT! DISKON LOYALTY {{ $loyaltyStatus['percentage'] }}% AKTIF</h2>
                        <span class="px-2 py-0.5 text-[10px] font-bold uppercase bg-steel-500 text-white rounded-full">Reward</span>
                    </div>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Anda telah memenuhi syarat program reward (mencapai kelipatan {{ $loyaltyStatus['interval'] }} kunjungan). 
                        Potongan harga sebesar <strong class="text-steel-700">{{ $loyaltyStatus['percentage'] }}%</strong> akan langsung dipotong otomatis dari total booking Anda kali ini!
                    </p>
                </div>
            </div>
        @else
            <!-- Loyalty Progress Notice -->
            <div class="mb-8 p-4 rounded-2xl bg-white border border-slate-200 shadow-sm flex items-center justify-between text-xs text-slate-600">
                <div class="flex items-center gap-3">
                    <span class="text-steel-600 text-lg">✂</span>
                    <span>Status Loyalitas: <strong class="text-slate-900">{{ $loyaltyStatus['current_visits'] }}</strong> dari {{ $loyaltyStatus['interval'] }} kunjungan menuju diskon {{ $loyaltyStatus['percentage'] }}%.</span>
                </div>
                <div class="w-32 bg-slate-200 rounded-full h-2 hidden sm:block overflow-hidden">
                    <div class="bg-steel-500 h-2 rounded-full" style="width: {{ $loyaltyStatus['progress_percentage'] }}%"></div>
                </div>
            </div>
        @endif

        @if($errors->any())
            <div class="mb-8 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-sm space-y-1">
                <p class="font-semibold">Mohon perbaiki kesalahan berikut:</p>
                <ul class="list-disc pl-5 text-xs space-y-1">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Booking Form Container -->
        <form method="POST" action="{{ route('customer.booking.store') }}" class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-10 shadow-xl shadow-steel-900/5 space-y-8">
            @csrf

            <!-- STEP 1: Pilih Layanan -->
            <div class="space-y-4">
                <div class="flex items-center gap-2 border-b border-slate-200 pb-3">
                    <span class="w-6 h-6 rounded-full bg-steel-100 text-steel-700 font-bold text-xs flex items-center justify-center">1</span>
                    <h2 class="text-base font-bold text-slate-900 uppercase tracking-wider">Pilih Layanan</h2>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @foreach($layanans as $item)
                        <label class="relative flex flex-col justify-between p-4 rounded-2xl border cursor-pointer transition-all"
                            :class="selectedLayananId == {{ $item->id }} ? 'bg-steel-50 border-steel-500 shadow-md shadow-steel-500/10' : 'bg-slate-50/70 border-slate-200 hover:border-steel-300'">
                            <input type="radio" name="layanan_id" value="{{ $item->id }}" class="sr-only"
                                @change="selectLayanan({{ $item->id }}, {{ $item->price }}, {{ $item->duration_minutes }})"
                                {{ (old('layanan_id', $selectedLayananId) == $item->id || $loop->first && !old('layanan_id') && !$selectedLayananId) ? 'checked' : '' }}>
                            
                            <div>
                                <div class="flex items-start justify-between gap-2">
                                    <span class="font-serif-vintage text-sm font-bold text-slate-900">{{ $item->name }}</span>
                                    <span class="text-xs text-steel-600 font-semibold">⏱ {{ $item->duration_minutes }}m</span>
                                </div>
                                <p class="text-xs text-slate-600 mt-1 line-clamp-2">{{ $item->description }}</p>
                            </div>

                            <div class="mt-4 pt-3 border-t border-slate-200/80 flex items-center justify-between">
                                <span class="text-sm font-bold text-steel-700">{{ $item->formatted_price }}</span>
                                <span x-show="selectedLayananId == {{ $item->id }}" class="text-xs font-semibold text-steel-600 flex items-center gap-1">
                                    ✓ Dipilih
                                </span>
                            </div>
                        </label>
                    @endforeach
                </div>
            </div>

            <!-- STEP 2: Pilih Kapster -->
            <div class="space-y-4">
                <div class="flex items-center gap-2 border-b border-slate-200 pb-3">
                    <span class="w-6 h-6 rounded-full bg-steel-100 text-steel-700 font-bold text-xs flex items-center justify-center">2</span>
                    <h2 class="text-base font-bold text-slate-900 uppercase tracking-wider">Pilih Kapster</h2>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    <!-- Option: Siapa Saja -->
                    <label class="flex flex-col items-center justify-center p-3 text-center rounded-2xl border cursor-pointer transition-all"
                        :class="selectedKapsterId === '' ? 'bg-steel-50 border-steel-500 shadow-md shadow-steel-500/10' : 'bg-slate-50/70 border-slate-200 hover:border-steel-300'">
                        <input type="radio" name="kapster_id" value="" class="sr-only" @change="selectKapster('')" checked>
                        <div class="w-12 h-12 rounded-full bg-steel-100 text-steel-600 flex items-center justify-center text-xl font-bold mb-2">
                            ✂
                        </div>
                        <span class="text-xs font-bold text-slate-900">Siapa Saja</span>
                        <span class="text-[10px] text-slate-500">Kapster tersedia</span>
                    </label>

                    @foreach($kapsters as $k)
                        <label class="flex flex-col items-center justify-center p-3 text-center rounded-2xl border cursor-pointer transition-all"
                            :class="selectedKapsterId == {{ $k->id }} ? 'bg-steel-50 border-steel-500 shadow-md shadow-steel-500/10' : 'bg-slate-50/70 border-slate-200 hover:border-steel-300'">
                            <input type="radio" name="kapster_id" value="{{ $k->id }}" class="sr-only" @change="selectKapster({{ $k->id }})">
                            <div class="w-12 h-12 rounded-full bg-white border border-slate-200 flex items-center justify-center text-steel-600 font-bold mb-2 overflow-hidden shadow-sm">
                                @if($k->photo)
                                    <img src="{{ asset('storage/' . $k->photo) }}" alt="{{ $k->name }}" class="w-full h-full object-cover">
                                @else
                                    <span class="text-xs">{{ substr($k->name, 0, 1) }}</span>
                                @endif
                            </div>
                            <span class="text-xs font-bold text-slate-900 truncate max-w-full">{{ $k->name }}</span>
                            <span class="text-[10px] text-slate-500 truncate max-w-full">Master Barber</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <!-- STEP 3: Pilih Tanggal & Jam -->
            <div class="space-y-4">
                <div class="flex items-center gap-2 border-b border-slate-200 pb-3">
                    <span class="w-6 h-6 rounded-full bg-steel-100 text-steel-700 font-bold text-xs flex items-center justify-center">3</span>
                    <h2 class="text-base font-bold text-slate-900 uppercase tracking-wider">Pilih Tanggal & Jam Reservasi</h2>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="sm:col-span-1">
                        <label class="block text-xs font-semibold text-slate-700 mb-2">Tanggal Cukur</label>
                        <input type="date" name="booking_date" x-model="selectedDate" @change="fetchSlots()" min="{{ date('Y-m-d') }}"
                            class="w-full bg-white border border-slate-300 rounded-xl px-4 py-3 text-sm text-slate-900 focus:outline-none focus:border-steel-500 focus:ring-2 focus:ring-steel-500/20 transition-colors">
                    </div>

                    <div class="sm:col-span-2">
                        <div class="flex items-center justify-between mb-2">
                            <label class="block text-xs font-semibold text-slate-700">Pilih Jam (Sesuai Ketersediaan)</label>
                            <span x-show="loadingSlots" class="text-xs text-steel-600 animate-pulse">Mengecek jadwal kapster...</span>
                        </div>

                        <!-- Slots Grid -->
                        <div class="grid grid-cols-3 sm:grid-cols-4 gap-2.5 max-h-48 overflow-y-auto p-2 bg-slate-50 rounded-xl border border-slate-200">
                            <template x-for="slot in slots" :key="slot.time">
                                <button type="button" 
                                    @click="if(slot.is_available) { selectedTime = slot.time; }"
                                    :disabled="!slot.is_available"
                                    :class="{
                                        'bg-steel-500 text-white font-bold border-steel-600 shadow-md shadow-steel-500/20': selectedTime === slot.time,
                                        'bg-white border-slate-200 text-slate-700 hover:border-steel-400 hover:text-steel-700': slot.is_available && selectedTime !== slot.time,
                                        'bg-slate-100 border-slate-200 text-slate-400 cursor-not-allowed opacity-60': !slot.is_available
                                    }"
                                    class="py-2.5 px-2 rounded-xl text-xs border text-center transition-all flex flex-col items-center">
                                    <span class="font-semibold" x-text="slot.time"></span>
                                    <span class="text-[9px] mt-0.5 opacity-80" x-text="slot.is_available ? 'Tersedia' : 'Penuh'"></span>
                                </button>
                            </template>
                            
                            <template x-if="slots.length === 0 && !loadingSlots">
                                <div class="col-span-full py-6 text-center text-xs text-slate-500">
                                    Pilih tanggal untuk melihat slot waktu.
                                </div>
                            </template>
                        </div>
                        <input type="hidden" name="booking_time" x-model="selectedTime" required>
                    </div>
                </div>
            </div>

            <!-- STEP 4: Catatan Tambahan (Optional) -->
            <div class="space-y-2">
                <label for="notes" class="block text-xs font-semibold text-slate-700">Catatan Khusus (Opsional)</label>
                <textarea id="notes" name="notes" rows="2" placeholder="Contoh: Model rambut low fade, potong tipis samping, cukur kumis rapi."
                    class="w-full bg-white border border-slate-300 rounded-xl px-4 py-3 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-steel-500 focus:ring-2 focus:ring-steel-500/20 transition-colors">{{ old('notes') }}</textarea>
            </div>

            <!-- STEP 5: Ringkasan Biaya & Diskon Loyalty -->
            <div class="p-6 rounded-2xl bg-steel-50/70 border border-steel-200 space-y-3">
                <h3 class="font-serif-vintage text-sm font-bold text-slate-900 uppercase tracking-wider">Ringkasan Pembayaran</h3>

                <div class="space-y-2 text-sm">
                    <div class="flex justify-between text-slate-600">
                        <span>Harga Layanan</span>
                        <span class="text-slate-900 font-medium" x-text="formatRupiah(originalPrice)"></span>
                    </div>

                    <div x-show="isEligible" class="flex justify-between text-emerald-600 font-medium">
                        <span class="flex items-center gap-1.5">
                            🎁 Diskon Loyalty (<span x-text="discountPercent"></span>%)
                        </span>
                        <span x-text="'- ' + formatRupiah(discountAmount)"></span>
                    </div>

                    <div class="pt-3 border-t border-steel-200 flex justify-between items-center">
                        <span class="font-bold text-slate-900 text-base">Total Bayar di Barbershop</span>
                        <span class="font-bold text-steel-700 text-2xl" x-text="formatRupiah(totalPrice)"></span>
                    </div>
                </div>

                <p class="text-[11px] text-slate-500 pt-2">
                    * Pembayaran dilakukan di kasir barbershop setelah pangkas rambut selesai (Cash, QRIS, Transfer, Debit).
                </p>
            </div>

            <!-- Submit Button -->
            <button type="submit" :disabled="!selectedTime"
                :class="selectedTime ? 'bg-gradient-to-r from-steel-500 to-steel-600 hover:from-steel-600 hover:to-steel-700 text-white cursor-pointer shadow-xl shadow-steel-500/25 hover:scale-[1.01]' : 'bg-slate-200 text-slate-400 cursor-not-allowed'"
                class="w-full py-4 rounded-2xl text-base font-bold transition-all text-center flex items-center justify-center gap-2">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                <span x-text="selectedTime ? 'Konfirmasi & Kirim Booking' : 'Pilih Jam Terlebih Dahulu'"></span>
            </button>
        </form>
    </div>

    <!-- Alpine App Script -->
    <script>
        function bookingApp() {
            return {
                selectedLayananId: {{ $selectedLayananId ?? ($layanans->first()->id ?? 'null') }},
                originalPrice: {{ $layanans->where('id', $selectedLayananId)->first()->price ?? ($layanans->first()->price ?? 0) }},
                durationMinutes: {{ $layanans->where('id', $selectedLayananId)->first()->duration_minutes ?? ($layanans->first()->duration_minutes ?? 30) }},
                selectedKapsterId: '',
                selectedDate: '{{ date('Y-m-d') }}',
                selectedTime: '',
                slots: [],
                loadingSlots: false,
                isEligible: {{ $loyaltyStatus['is_eligible'] ? 'true' : 'false' }},
                discountPercent: {{ $loyaltyStatus['percentage'] }},

                get discountAmount() {
                    if (!this.isEligible) return 0;
                    return Math.round((this.originalPrice * this.discountPercent) / 100);
                },

                get totalPrice() {
                    return Math.max(0, this.originalPrice - this.discountAmount);
                },

                selectLayanan(id, price, duration) {
                    this.selectedLayananId = id;
                    this.originalPrice = price;
                    this.durationMinutes = duration;
                    this.selectedTime = '';
                    this.fetchSlots();
                },

                selectKapster(id) {
                    this.selectedKapsterId = id;
                    this.selectedTime = '';
                    this.fetchSlots();
                },

                fetchSlots() {
                    if (!this.selectedDate || !this.selectedLayananId) return;

                    this.loadingSlots = true;
                    fetch('{{ route('customer.booking.slots') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            date: this.selectedDate,
                            layanan_id: this.selectedLayananId,
                            kapster_id: this.selectedKapsterId || null
                        })
                    })
                    .then(res => res.json())
                    .then(data => {
                        this.slots = data.slots || [];
                        this.loadingSlots = false;
                    })
                    .catch(err => {
                        console.error('Error fetching slots:', err);
                        this.loadingSlots = false;
                    });
                },

                formatRupiah(number) {
                    return 'Rp ' + new Intl.NumberFormat('id-ID').format(number);
                },

                init() {
                    this.fetchSlots();
                }
            }
        }
    </script>
</x-customer-layout>
