<x-admin-layout title="Detail Booking {{ $booking->booking_code }} - Vintage Blade" header="Detail Booking">
    <div class="max-w-4xl space-y-6">
        <div class="flex items-center justify-between">
            <a href="{{ route('admin.bookings.index') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-slate-500 hover:text-steel-600 transition-colors">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                Kembali ke Daftar Booking
            </a>

            <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold {{ $booking->status_badge_class }}">
                Status: {{ $booking->status }}
            </span>
        </div>

        <!-- Main Card -->
        <div class="bg-white border border-slate-200 rounded-3xl p-8 shadow-sm space-y-8">
            <!-- Header Info -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between border-b border-slate-200 pb-6 gap-4">
                <div>
                    <span class="text-[11px] text-slate-400 uppercase font-mono tracking-widest">KODE RESERVASI</span>
                    <h2 class="font-mono text-2xl font-bold text-steel-700">{{ $booking->booking_code }}</h2>
                </div>
                <div class="text-left sm:text-right">
                    <span class="text-[11px] text-slate-400 uppercase font-semibold">Waktu Pembuatan</span>
                    <p class="text-xs text-slate-600">{{ $booking->created_at->isoFormat('D MMMM Y, HH:mm') }} WIB</p>
                </div>
            </div>

            <!-- Details Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-8">
                <!-- Customer Information -->
                <div class="space-y-4">
                    <h3 class="text-xs font-bold text-steel-600 uppercase tracking-wider flex items-center gap-2">
                        <span>👤</span> Informasi Pelanggan
                    </h3>
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-2 text-xs">
                        <div class="flex justify-between">
                            <span class="text-slate-500">Nama Lengkap:</span>
                            <span class="font-semibold text-slate-900">{{ $booking->customer->user->name }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-500">Email:</span>
                            <span class="text-slate-700">{{ $booking->customer->user->email }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-500">No. WhatsApp / HP:</span>
                            <span class="text-steel-600 font-semibold">{{ $booking->customer->phone ?? 'Belum diisi' }}</span>
                        </div>
                        <div class="flex justify-between pt-2 border-t border-slate-200">
                            <span class="text-slate-500">Kunjungan Selesai:</span>
                            <span class="text-emerald-600 font-semibold">{{ $booking->customer->visit_count }} kali</span>
                        </div>
                    </div>
                </div>

                <!-- Service & Kapster -->
                <div class="space-y-4">
                    <h3 class="text-xs font-bold text-steel-600 uppercase tracking-wider flex items-center gap-2">
                        <span>✂</span> Layanan & Kapster
                    </h3>
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-2 text-xs">
                        <div class="flex justify-between">
                            <span class="text-slate-500">Layanan:</span>
                            <span class="font-semibold text-slate-900">{{ $booking->layanan->name }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-500">Estimasi Durasi:</span>
                            <span class="text-slate-700">{{ $booking->layanan->duration_minutes }} Menit</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-500">Kapster Ditugaskan:</span>
                            <span class="text-slate-900 font-medium">{{ $booking->kapster->name ?? 'Siapa Saja (Tersedia)' }}</span>
                        </div>
                        <div class="flex justify-between pt-2 border-t border-slate-200">
                            <span class="text-slate-500">Jadwal Booking:</span>
                            <span class="text-steel-700 font-semibold">{{ $booking->booking_date->isoFormat('D MMM Y') }} ({{ substr($booking->booking_time, 0, 5) }} - {{ substr($booking->end_time, 0, 5) }} WIB)</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Notes -->
            @if($booking->notes)
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200">
                    <span class="text-[11px] font-semibold text-slate-400 uppercase block mb-1">Catatan Khusus Pelanggan:</span>
                    <p class="text-xs text-slate-700 italic">{{ $booking->notes }}</p>
                </div>
            @endif

            <!-- Pricing Breakdown -->
            <div class="p-6 rounded-2xl bg-steel-50/60 border border-steel-200 space-y-3">
                <h3 class="font-serif-vintage text-sm font-bold text-slate-900 uppercase tracking-wider">Rincian Pembayaran</h3>

                <div class="space-y-2 text-xs">
                    <div class="flex justify-between text-slate-600">
                        <span>Harga Asli Layanan</span>
                        <span class="text-slate-900 font-medium">Rp {{ number_format($booking->original_price, 0, ',', '.') }}</span>
                    </div>

                    @if($booking->discount_applied)
                        <div class="flex justify-between text-emerald-600 font-semibold">
                            <span>🎁 Potongan Diskon Loyalty Program</span>
                            <span>- Rp {{ number_format($booking->discount_amount, 0, ',', '.') }}</span>
                        </div>
                    @endif

                    <div class="pt-3 border-t border-steel-200 flex justify-between items-center text-sm">
                        <span class="font-bold text-slate-900">Total Tagihan</span>
                        <span class="font-bold text-steel-700 text-xl">{{ $booking->formatted_total_price }}</span>
                    </div>
                </div>

                @if($booking->keuangan)
                    <div class="mt-4 pt-3 border-t border-steel-200/70 flex items-center justify-between text-[11px] text-slate-500">
                        <span class="flex items-center gap-1.5 text-emerald-600 font-semibold">
                            ✓ Pemasukan Kas Tercatat (ID Kas: #{{ $booking->keuangan->id }})
                        </span>
                        <span>Tanggal: {{ $booking->keuangan->transaction_date->format('d/m/Y') }}</span>
                    </div>
                @endif
            </div>

            <!-- Status Controls -->
            <div class="pt-4 border-t border-slate-200 flex flex-wrap items-center justify-between gap-4">
                <span class="text-xs text-slate-500">Ubah Status Reservasi Ini:</span>

                <div class="flex items-center gap-3">
                    @if($booking->status === 'Menunggu Konfirmasi')
                        <form method="POST" action="{{ route('admin.bookings.status', $booking) }}">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="Terkonfirmasi">
                            <button type="submit" class="px-5 py-2.5 rounded-xl bg-steel-500 hover:bg-steel-600 text-white font-bold text-xs shadow-md shadow-steel-500/20 transition-all">
                                ✓ Konfirmasi Booking
                            </button>
                        </form>
                    @endif

                    @if($booking->status === 'Terkonfirmasi')
                        <form method="POST" action="{{ route('admin.bookings.status', $booking) }}" onsubmit="return confirm('Tandai booking selesai? Sistem otomatis mencatat kas dan menambah kunjungan loyalty pelanggan.')">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="Selesai">
                            <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-md shadow-emerald-600/20 transition-all">
                                ✓ Tandai Pelanggan Selesai Cukur
                            </button>
                        </form>
                    @endif

                    @if(in_array($booking->status, ['Menunggu Konfirmasi', 'Terkonfirmasi']))
                        <form method="POST" action="{{ route('admin.bookings.status', $booking) }}" onsubmit="return confirm('Batalkan booking ini?')">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="Dibatalkan">
                            <button type="submit" class="px-4 py-2.5 rounded-xl bg-rose-50 border border-rose-200 hover:bg-rose-600 hover:text-white text-rose-600 text-xs font-semibold transition-all">
                                Batalkan Reservasi
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
