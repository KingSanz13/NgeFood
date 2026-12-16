<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="font-extrabold text-xl text-denim-900 leading-tight">Dashboard Admin</h2>
                <p class="text-xs text-slate-500 mt-0.5">Pantau performa penjualan, pesanan masuk, dan katalog menu</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('admin.menus.create') }}"
                   class="rounded-full bg-denim-700 px-4 py-2 text-xs font-bold text-white hover:bg-denim-800 transition">
                    + Tambah Menu
                </a>
                <a href="{{ route('admin.vouchers.index') }}"
                   class="rounded-full border border-denim-200 bg-white px-4 py-2 text-xs font-bold text-denim-700 hover:bg-denim-50 transition">
                    🎟️ Kelola Promo
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            {{-- Welcome Banner --}}
            <div class="rounded-3xl bg-gradient-to-r from-denim-900 via-denim-800 to-slate-800 p-6 sm:p-8 text-white shadow-card">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                    <div>
                        <span class="inline-flex items-center rounded-full bg-amber-400/20 px-3 py-1 text-xs font-bold text-amber-300 border border-amber-300/30">
                            ADMIN CONTROL CENTER
                        </span>
                        <h3 class="mt-3 text-2xl font-extrabold">Selamat datang, {{ auth()->user()->name }}!</h3>
                        <p class="mt-1 text-sm text-denim-200">
                            Kelola menu, verifikasi bukti pembayaran, dan pantau tren pesanan pelanggan secara real-time.
                        </p>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('admin.orders.index', ['pembayaran' => 'menunggu_verifikasi']) }}"
                           class="rounded-2xl border border-white/15 bg-white/10 px-4 py-3 text-xs font-bold hover:bg-white/20 transition">
                            <span class="block text-lg font-extrabold text-amber-300">{{ $pembayaranMenunggu }}</span>
                            <span>Verifikasi Bayar</span>
                        </a>
                        <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}"
                           class="rounded-2xl border border-white/15 bg-white/10 px-4 py-3 text-xs font-bold hover:bg-white/20 transition">
                            <span class="block text-lg font-extrabold text-emerald-300">{{ $pesananPerluProses }}</span>
                            <span>Perlu Diproses</span>
                        </a>
                    </div>
                </div>
            </div>

            {{-- KPI Cards --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="rounded-2xl border border-denim-100 bg-white p-5 shadow-soft">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Pendapatan</span>
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 text-lg">💰</span>
                    </div>
                    <p class="mt-3 text-2xl font-extrabold text-denim-900">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</p>
                    <p class="mt-1 text-xs text-slate-500">Hari ini: Rp {{ number_format($pendapatanHariIni, 0, ',', '.') }}</p>
                </div>

                <div class="rounded-2xl border border-denim-100 bg-white p-5 shadow-soft">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Pesanan Masuk</span>
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-denim-50 text-denim-600 text-lg">📦</span>
                    </div>
                    <p class="mt-3 text-2xl font-extrabold text-denim-900">{{ $totalPesanan }}</p>
                    <p class="mt-1 text-xs text-slate-500">Hari ini: {{ $pesananHariIni }} pesanan</p>
                </div>

                <div class="rounded-2xl border border-denim-100 bg-white p-5 shadow-soft">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Katalog Menu</span>
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-amber-50 text-amber-600 text-lg">🍽️</span>
                    </div>
                    <p class="mt-3 text-2xl font-extrabold text-denim-900">{{ $menuAktif }} <span class="text-sm font-semibold text-slate-400">/ {{ $totalMenu }}</span></p>
                    <p class="mt-1 text-xs text-slate-500">Menu aktif tersedia</p>
                </div>

                <div class="rounded-2xl border border-denim-100 bg-white p-5 shadow-soft">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Pelanggan & Promo</span>
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-rose-50 text-rose-600 text-lg">🎟️</span>
                    </div>
                    <p class="mt-3 text-2xl font-extrabold text-denim-900">{{ $totalPelanggan }} <span class="text-sm font-semibold text-slate-400">user</span></p>
                    <p class="mt-1 text-xs text-slate-500">{{ $voucherAktif }} voucher promo aktif</p>
                </div>
            </div>

            {{-- Analytics Chart + Top Menus --}}
            <div class="grid gap-6 lg:grid-cols-12">
                <div class="lg:col-span-7 rounded-3xl border border-denim-100 bg-white p-6 shadow-soft">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <h3 class="text-base font-extrabold text-denim-900">Pendapatan 7 Hari Terakhir</h3>
                            <p class="text-xs text-slate-500">Omzet harian pesanan aktif & selesai</p>
                        </div>
                        <span class="rounded-full bg-denim-50 px-3 py-1 text-xs font-bold text-denim-700">7 Hari</span>
                    </div>

                    <div class="grid grid-cols-7 gap-3 items-end h-52 pt-4">
                        @foreach ($chartDays as $day)
                            @php
                                $pct = $day['revenue'] > 0 ? max(12, round(($day['revenue'] / $maxRevenue) * 100)) : 6;
                            @endphp
                            <div class="group flex flex-col items-center gap-2 h-full justify-end">
                                <div class="relative w-full flex flex-col items-center justify-end h-full">
                                    <div class="hidden group-hover:block absolute -top-9 z-10 whitespace-nowrap rounded-lg bg-denim-900 px-2 py-1 text-[10px] font-bold text-white shadow">
                                        Rp {{ number_format($day['revenue'], 0, ',', '.') }} ({{ $day['orders_count'] }})
                                    </div>
                                    <div class="w-full max-w-[38px] rounded-t-xl transition-all duration-300 {{ $day['revenue'] > 0 ? 'bg-gradient-to-t from-denim-700 to-denim-500 group-hover:from-amber-500 group-hover:to-amber-400' : 'bg-denim-100' }}"
                                         style="height: {{ $pct }}%"></div>
                                </div>
                                <div class="text-center">
                                    <p class="text-[11px] font-bold text-denim-900">{{ $day['label'] }}</p>
                                    <p class="text-[10px] text-slate-400">{{ $day['date'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="lg:col-span-5 rounded-3xl border border-denim-100 bg-white p-6 shadow-soft">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-base font-extrabold text-denim-900">Menu Terlaris</h3>
                        <a href="{{ route('admin.menus.index') }}" class="text-xs font-bold text-denim-600 hover:underline">Kelola Menu</a>
                    </div>

                    <div class="space-y-3">
                        @forelse ($topMenus as $idx => $row)
                            <div class="flex items-center justify-between gap-3 rounded-2xl border border-denim-50 bg-slate-50/60 p-3">
                                <div class="flex items-center gap-3 min-w-0">
                                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl font-extrabold text-xs {{ $idx === 0 ? 'bg-amber-400 text-denim-950' : 'bg-denim-100 text-denim-800' }}">
                                        #{{ $idx + 1 }}
                                    </span>
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-bold text-denim-900">{{ $row->menu?->nama ?? 'Menu dihapus' }}</p>
                                        <p class="text-xs text-slate-500">{{ $row->total_terjual }} porsi terjual</p>
                                    </div>
                                </div>
                                <span class="text-xs font-extrabold text-denim-800 whitespace-nowrap">
                                    Rp {{ number_format($row->total_omzet, 0, ',', '.') }}
                                </span>
                            </div>
                        @empty
                            <div class="rounded-2xl bg-denim-50/70 p-6 text-center text-xs text-slate-500">
                                Belum ada data penjualan menu.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- Action Queue + Shortcut Cards --}}
            <div class="grid gap-6 lg:grid-cols-12">
                <div class="lg:col-span-8 rounded-3xl border border-denim-100 bg-white p-6 shadow-soft">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h3 class="text-base font-extrabold text-denim-900">Pesanan Perlu Tindakan</h3>
                            <p class="text-xs text-slate-500">Pesanan baru, sedang diproses, atau menunggu verifikasi transfer</p>
                        </div>
                        <a href="{{ route('admin.orders.index') }}" class="text-xs font-bold text-denim-600 hover:underline">Semua Pesanan &rarr;</a>
                    </div>

                    @forelse ($pendingOrders as $order)
                        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-denim-50 py-3.5 last:border-b-0 text-sm">
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="font-extrabold text-denim-900">#{{ $order->id }}</span>
                                    <span class="font-semibold text-slate-700">{{ $order->user?->name ?? 'Pelanggan' }}</span>
                                    <span class="rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $order->status_class }}">{{ $order->status_label }}</span>
                                    <span class="rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $order->payment_class }}">{{ $order->payment_label }}</span>
                                </div>
                                <p class="text-xs text-slate-400 mt-0.5">{{ $order->created_at->format('d M Y H:i') }} • {{ $order->metode_label }}</p>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="font-bold text-denim-900">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</span>
                                <a href="{{ route('admin.orders.show', $order) }}"
                                   class="rounded-xl bg-denim-700 px-3.5 py-1.5 text-xs font-bold text-white hover:bg-denim-800 transition">
                                    Proses
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="rounded-2xl bg-emerald-50/60 p-6 text-center text-sm text-emerald-800">
                            Semua pesanan sudah tertangani dengan baik! 🎉
                        </div>
                    @endforelse
                </div>

                <div class="lg:col-span-4 space-y-4">
                    <a href="{{ route('admin.menus.index') }}"
                       class="block rounded-3xl border border-denim-100 bg-white p-5 shadow-soft hover:border-denim-300 hover:shadow-card transition">
                        <div class="text-2xl mb-2">🍱</div>
                        <div class="text-base font-extrabold text-denim-900">Kelola Menu</div>
                        <p class="mt-1 text-xs text-slate-500">Tambah, ubah, atur ketersediaan, dan badge menu makanan.</p>
                    </a>
                    <a href="{{ route('admin.orders.index') }}"
                       class="block rounded-3xl border border-denim-100 bg-white p-5 shadow-soft hover:border-denim-300 hover:shadow-card transition">
                        <div class="text-2xl mb-2">🧾</div>
                        <div class="text-base font-extrabold text-denim-900">Pesanan Masuk</div>
                        <p class="mt-1 text-xs text-slate-500">Lihat checkout pelanggan, bukti bayar, dan proses status pesanan.</p>
                    </a>
                    <a href="{{ route('admin.vouchers.index') }}"
                       class="block rounded-3xl border border-denim-100 bg-white p-5 shadow-soft hover:border-denim-300 hover:shadow-card transition">
                        <div class="text-2xl mb-2">🎟️</div>
                        <div class="text-base font-extrabold text-denim-900">Promo Voucher</div>
                        <p class="mt-1 text-xs text-slate-500">Buat kode diskon persentase atau potongan harga langsung.</p>
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
