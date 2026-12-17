<x-admin-layout title="Dashboard Admin - Vintage Blade Barbershop" header="Dashboard Overview">
    <div class="space-y-8">
        <!-- Top Stats Row -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <!-- 1. Booking Hari Ini -->
            <div class="p-6 rounded-2xl bg-white border border-slate-200 shadow-sm relative overflow-hidden group hover:border-steel-300 transition-all">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Booking Hari Ini</span>
                    <div class="w-10 h-10 rounded-xl bg-steel-50 text-steel-600 border border-steel-100 flex items-center justify-center text-lg">
                        📅
                    </div>
                </div>
                <div class="mt-4 flex items-baseline gap-2">
                    <span class="text-3xl font-bold text-slate-900 font-serif-vintage">{{ $bookingsTodayCount }}</span>
                    <span class="text-xs text-slate-500">Total reservasi</span>
                </div>
                <div class="mt-3 flex items-center gap-3 text-xs text-slate-500 pt-3 border-t border-slate-100">
                    <span class="text-emerald-600 font-semibold">{{ $completedTodayCount }} Selesai</span>
                    <span>•</span>
                    <span class="text-steel-600 font-semibold">{{ $confirmedTodayCount }} Terkonfirmasi</span>
                </div>
            </div>

            <!-- 2. Pendapatan Hari Ini -->
            <div class="p-6 rounded-2xl bg-white border border-slate-200 shadow-sm relative overflow-hidden group hover:border-steel-300 transition-all">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Pendapatan Hari Ini</span>
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 border border-emerald-100 flex items-center justify-center text-lg">
                        💰
                    </div>
                </div>
                <div class="mt-4">
                    <span class="text-2xl sm:text-3xl font-bold text-emerald-600 font-serif-vintage">
                        Rp {{ number_format($incomeToday, 0, ',', '.') }}
                    </span>
                </div>
                <div class="mt-3 text-xs text-slate-500 pt-3 border-t border-slate-100">
                    Dari booking selesai hari ini
                </div>
            </div>

            <!-- 3. Pendapatan Bulan Ini -->
            <div class="p-6 rounded-2xl bg-white border border-slate-200 shadow-sm relative overflow-hidden group hover:border-steel-300 transition-all">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Pendapatan Bulan Ini</span>
                    <div class="w-10 h-10 rounded-xl bg-steel-50 text-steel-600 border border-steel-100 flex items-center justify-center text-lg">
                        📈
                    </div>
                </div>
                <div class="mt-4">
                    <span class="text-2xl sm:text-3xl font-bold text-steel-700 font-serif-vintage">
                        Rp {{ number_format($incomeThisMonth, 0, ',', '.') }}
                    </span>
                </div>
                <div class="mt-3 text-xs text-slate-500 pt-3 border-t border-slate-100">
                    Pengeluaran: <span class="text-rose-600 font-semibold">Rp {{ number_format($expenseThisMonth, 0, ',', '.') }}</span>
                </div>
            </div>

            <!-- 4. Saldo Kas Terkini -->
            <div class="p-6 rounded-2xl bg-white border border-slate-200 shadow-sm relative overflow-hidden group hover:border-steel-300 transition-all">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Saldo Kas Terkini</span>
                    <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 border border-indigo-100 flex items-center justify-center text-lg">
                        🏦
                    </div>
                </div>
                <div class="mt-4">
                    <span class="text-2xl sm:text-3xl font-bold font-serif-vintage {{ $currentCashBalance >= 0 ? 'text-slate-900' : 'text-rose-600' }}">
                        Rp {{ number_format($currentCashBalance, 0, ',', '.') }}
                    </span>
                </div>
                <div class="mt-3 text-xs text-slate-500 pt-3 border-t border-slate-100">
                    Pemasukan bersih akumulatif
                </div>
            </div>
        </div>

        <!-- Pending Bookings Alert Card if Any -->
        @if($pendingBookingsCount > 0)
            <div class="p-6 rounded-3xl bg-steel-50 border-2 border-steel-300 shadow-sm flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-steel-500 text-white flex items-center justify-center text-2xl font-bold flex-shrink-0 animate-bounce shadow-md shadow-steel-500/20">
                        🔔
                    </div>
                    <div>
                        <h2 class="text-base font-bold text-slate-900">Ada {{ $pendingBookingsCount }} Booking Menunggu Konfirmasi</h2>
                        <p class="text-xs text-slate-600">Segera konfirmasi atau kelola booking agar jadwal kapster tidak tertahan.</p>
                    </div>
                </div>
                <a href="{{ route('admin.bookings.index', ['status' => 'Menunggu Konfirmasi']) }}" class="px-5 py-2.5 rounded-xl bg-steel-500 hover:bg-steel-600 text-white font-bold text-xs shadow-md shadow-steel-500/20 transition-colors flex items-center gap-1.5 flex-shrink-0">
                    Proses Sekarang
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                </a>
            </div>
        @endif

        <!-- Action / Booking Tables Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <!-- Left: Today's Schedule -->
            <div class="lg:col-span-7 bg-white border border-slate-200 rounded-3xl p-6 shadow-sm space-y-4">
                <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                    <div>
                        <h2 class="font-serif-vintage text-base font-bold text-slate-900">Jadwal Cukur Hari Ini</h2>
                        <p class="text-xs text-slate-500">{{ now()->isoFormat('D MMMM Y') }}</p>
                    </div>
                    <a href="{{ route('admin.bookings.index', ['date' => now()->toDateString()]) }}" class="text-xs font-semibold text-steel-600 hover:underline">
                        Lihat Semua
                    </a>
                </div>

                @if($todayBookings->isEmpty())
                    <div class="py-12 text-center text-xs text-slate-400">
                        Belum ada jadwal booking untuk hari ini.
                    </div>
                @else
                    <div class="space-y-3">
                        @foreach($todayBookings as $b)
                            <div class="p-4 rounded-2xl bg-slate-50/70 border border-slate-200/80 flex items-center justify-between gap-4 hover:border-steel-300 transition-colors">
                                <div class="flex items-center gap-3">
                                    <div class="w-12 h-12 rounded-xl bg-white border border-slate-200 flex flex-col items-center justify-center text-center shadow-sm">
                                        <span class="text-xs font-bold text-steel-600">{{ substr($b->booking_time, 0, 5) }}</span>
                                        <span class="text-[9px] text-slate-400">WIB</span>
                                    </div>
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <h4 class="text-sm font-bold text-slate-900">{{ $b->customer->user->name }}</h4>
                                            <span class="font-mono text-[10px] text-slate-400">({{ $b->booking_code }})</span>
                                        </div>
                                        <div class="flex items-center gap-3 text-xs text-slate-500 mt-0.5">
                                            <span>{{ $b->layanan->name }}</span>
                                            <span>•</span>
                                            <span>Kapster: <strong class="text-slate-700">{{ $b->kapster->name ?? 'Siapa Saja' }}</strong></span>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex items-center gap-3">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $b->status_badge_class }}">
                                        {{ $b->status }}
                                    </span>
                                    <a href="{{ route('admin.bookings.show', $b) }}" class="p-2 text-slate-400 hover:text-steel-600 rounded-lg hover:bg-steel-50">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Right: Recent Financial Transactions & Master Stats -->
            <div class="lg:col-span-5 space-y-6">
                <!-- Master Status Mini Card -->
                <div class="p-5 rounded-3xl bg-white border border-slate-200 shadow-sm grid grid-cols-2 gap-4">
                    <div class="p-3 rounded-2xl bg-slate-50 border border-slate-200/80 text-center">
                        <span class="text-[10px] text-slate-500 uppercase font-semibold">Total Pelanggan</span>
                        <span class="block text-2xl font-bold text-slate-900 font-serif-vintage mt-1">{{ $totalCustomers }}</span>
                        <span class="text-[10px] text-emerald-600 font-medium">{{ $eligibleDiscountsCount }} Diskon Siap Pakai</span>
                    </div>

                    <div class="p-3 rounded-2xl bg-steel-50/70 border border-steel-100 text-center">
                        <span class="text-[10px] text-slate-500 uppercase font-semibold">Kapster & Layanan</span>
                        <span class="block text-2xl font-bold text-steel-700 font-serif-vintage mt-1">{{ $totalKapsters }} / {{ $totalLayanans }}</span>
                        <span class="text-[10px] text-slate-500 font-medium">Aktif Beroperasi</span>
                    </div>
                </div>

                <!-- Recent Transactions -->
                <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                        <h2 class="font-serif-vintage text-base font-bold text-slate-900">Mutasi Kas Terbaru</h2>
                        <a href="{{ route('admin.keuangan.index') }}" class="text-xs font-semibold text-steel-600 hover:underline">
                            Kelola Kas
                        </a>
                    </div>

                    @if($recentTransactions->isEmpty())
                        <div class="py-8 text-center text-xs text-slate-400">
                            Belum ada catatan mutasi kas.
                        </div>
                    @else
                        <div class="space-y-3">
                            @foreach($recentTransactions as $tx)
                                <div class="flex items-center justify-between text-xs py-1.5 border-b border-slate-100 last:border-none">
                                    <div>
                                        <p class="font-semibold text-slate-900">{{ $tx->category }}</p>
                                        <p class="text-[11px] text-slate-500">{{ $tx->transaction_date->format('d/m/Y') }} • {{ Str::limit($tx->description ?? 'Tanpa catatan', 28) }}</p>
                                    </div>
                                    <span class="font-bold {{ $tx->type === 'pemasukan' ? 'text-emerald-600' : 'text-rose-600' }}">
                                        {{ $tx->type === 'pemasukan' ? '+' : '-' }} {{ $tx->formatted_amount }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
