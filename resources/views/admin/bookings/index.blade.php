<x-admin-layout title="Kelola Booking - Admin Vintage Blade" header="Kelola Reservasi Booking">
    <div class="space-y-6">
        <!-- Filter Card -->
        <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm">
            <form method="GET" action="{{ route('admin.bookings.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 items-end">
                <!-- Search -->
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Cari Kode / Customer</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Kode atau nama..."
                        class="w-full bg-white border border-slate-300 rounded-xl px-3.5 py-2.5 text-xs text-slate-900 placeholder-slate-400 focus:outline-none focus:border-steel-500 focus:ring-2 focus:ring-steel-500/20">
                </div>

                <!-- Status Filter -->
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Status Booking</label>
                    <select name="status" class="w-full bg-white border border-slate-300 rounded-xl px-3.5 py-2.5 text-xs text-slate-900 focus:outline-none focus:border-steel-500 focus:ring-2 focus:ring-steel-500/20">
                        <option value="">Semua Status</option>
                        @foreach($statuses as $st)
                            <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ $st }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Date Filter -->
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Tanggal</label>
                    <input type="date" name="date" value="{{ request('date') }}"
                        class="w-full bg-white border border-slate-300 rounded-xl px-3.5 py-2.5 text-xs text-slate-900 focus:outline-none focus:border-steel-500 focus:ring-2 focus:ring-steel-500/20">
                </div>

                <!-- Kapster Filter -->
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Kapster</label>
                    <select name="kapster_id" class="w-full bg-white border border-slate-300 rounded-xl px-3.5 py-2.5 text-xs text-slate-900 focus:outline-none focus:border-steel-500 focus:ring-2 focus:ring-steel-500/20">
                        <option value="">Semua Kapster</option>
                        @foreach($kapsters as $kp)
                            <option value="{{ $kp->id }}" {{ request('kapster_id') == $kp->id ? 'selected' : '' }}>{{ $kp->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Actions -->
                <div class="flex gap-2">
                    <button type="submit" class="flex-1 py-2.5 rounded-xl bg-steel-500 hover:bg-steel-600 text-white font-bold text-xs transition-colors shadow-sm">
                        Filter
                    </button>
                    <a href="{{ route('admin.bookings.index') }}" class="px-3 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition-colors">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- Bookings Table Card -->
        <div class="bg-white border border-slate-200 rounded-3xl overflow-hidden shadow-sm">
            <div class="p-6 border-b border-slate-200 flex items-center justify-between">
                <div>
                    <h2 class="font-serif-vintage text-base font-bold text-slate-900">Seluruh Reservasi Booking</h2>
                    <p class="text-xs text-slate-500">Total data ditemukan: {{ $bookings->total() }} booking</p>
                </div>
            </div>

            @if($bookings->isEmpty())
                <div class="p-12 text-center text-xs text-slate-400">
                    Tidak ada data booking yang sesuai dengan kriteria filter.
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-slate-600">
                        <thead class="bg-slate-50 text-xs text-slate-500 uppercase tracking-wider border-b border-slate-200">
                            <tr>
                                <th class="py-4 px-6">Kode & Pelanggan</th>
                                <th class="py-4 px-6">Layanan</th>
                                <th class="py-4 px-6">Kapster</th>
                                <th class="py-4 px-6">Jadwal Cukur</th>
                                <th class="py-4 px-6">Total Harga</th>
                                <th class="py-4 px-6">Status</th>
                                <th class="py-4 px-6 text-right">Kelola Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($bookings as $booking)
                                <tr class="hover:bg-steel-50/40 transition-colors">
                                    <td class="py-4 px-6">
                                        <div class="flex items-center gap-2">
                                            <a href="{{ route('admin.bookings.show', $booking) }}" class="font-mono text-xs font-bold text-steel-600 hover:underline">
                                                {{ $booking->booking_code }}
                                            </a>
                                        </div>
                                        <div class="text-xs text-slate-900 font-semibold mt-0.5">
                                            {{ $booking->customer->user->name }}
                                        </div>
                                        <div class="text-[11px] text-slate-400">
                                            {{ $booking->customer->phone ?? $booking->customer->user->email }}
                                        </div>
                                    </td>

                                    <td class="py-4 px-6">
                                        <span class="font-semibold text-slate-900 block">{{ $booking->layanan->name }}</span>
                                        <span class="text-xs text-slate-500">⏱ {{ $booking->layanan->duration_minutes }} menit</span>
                                    </td>

                                    <td class="py-4 px-6">
                                        @if($booking->kapster)
                                            <span class="text-slate-700 font-medium">{{ $booking->kapster->name }}</span>
                                        @else
                                            <span class="text-slate-400 italic">Siapa Saja</span>
                                        @endif
                                    </td>

                                    <td class="py-4 px-6">
                                        <span class="text-slate-900 block font-medium">{{ $booking->booking_date->isoFormat('D MMM Y') }}</span>
                                        <span class="text-xs text-slate-500">{{ substr($booking->booking_time, 0, 5) }} - {{ substr($booking->end_time, 0, 5) }} WIB</span>
                                    </td>

                                    <td class="py-4 px-6">
                                        <span class="font-bold text-steel-700 block">{{ $booking->formatted_total_price }}</span>
                                        @if($booking->discount_applied)
                                            <span class="text-[10px] text-emerald-600 font-semibold">
                                                🎁 Diskon Loyalty (Rp {{ number_format($booking->discount_amount, 0, ',', '.') }})
                                            </span>
                                        @endif
                                    </td>

                                    <td class="py-4 px-6">
                                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold {{ $booking->status_badge_class }}">
                                            {{ $booking->status }}
                                        </span>
                                    </td>

                                    <td class="py-4 px-6 text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            @if($booking->status === 'Menunggu Konfirmasi')
                                                <!-- Konfirmasi -->
                                                <form method="POST" action="{{ route('admin.bookings.status', $booking) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="Terkonfirmasi">
                                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-steel-50 text-steel-700 border border-steel-200 hover:bg-steel-500 hover:text-white text-xs font-semibold transition-all">
                                                        Konfirmasi
                                                    </button>
                                                </form>

                                                <!-- Tolak -->
                                                <form method="POST" action="{{ route('admin.bookings.status', $booking) }}" onsubmit="return confirm('Tolak booking ini?')">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="Dibatalkan">
                                                    <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-rose-50 text-rose-600 border border-rose-200 hover:bg-rose-600 hover:text-white text-xs font-semibold transition-all">
                                                        Tolak
                                                    </button>
                                                </form>
                                            @elseif($booking->status === 'Terkonfirmasi')
                                                <!-- Selesai (Trigger logic otomatis keuangan & loyalty) -->
                                                <form method="POST" action="{{ route('admin.bookings.status', $booking) }}" onsubmit="return confirm('Tandai booking selesai? Sistem akan otomatis mencatat kas masuk dan mengupdate program loyalitas pelanggan.')">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="Selesai">
                                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-emerald-600 text-white font-bold hover:bg-emerald-700 text-xs shadow-sm transition-all">
                                                        ✓ Tandai Selesai
                                                    </button>
                                                </form>

                                                <form method="POST" action="{{ route('admin.bookings.status', $booking) }}" onsubmit="return confirm('Batalkan booking terkonfirmasi ini?')">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="Dibatalkan">
                                                    <button type="submit" class="px-2 py-1.5 text-slate-400 hover:text-rose-600 text-xs font-medium">
                                                        Batal
                                                    </button>
                                                </form>
                                            @else
                                                <a href="{{ route('admin.bookings.show', $booking) }}" class="text-xs text-slate-500 hover:text-steel-600 font-medium">
                                                    Detail &rarr;
                                                </a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="p-6 border-t border-slate-200">
                    {{ $bookings->links() }}
                </div>
            @endif
        </div>
    </div>
</x-admin-layout>
