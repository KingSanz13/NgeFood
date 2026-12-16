@php
    $hour = (int) now()->format('H');
    $sapaan = match (true) {
        $hour < 11 => 'Selamat Pagi',
        $hour < 15 => 'Selamat Siang',
        $hour < 18 => 'Selamat Sore',
        default => 'Selamat Malam',
    };
    $steps = [1 => 'Menunggu', 2 => 'Diproses', 3 => 'Dikirim', 4 => 'Selesai'];
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="font-extrabold text-xl text-denim-900 leading-tight">
                    Beranda
                </h2>
                <p class="text-xs text-slate-500 mt-0.5">Ringkasan aktivitas kuliner dan pesananmu</p>
            </div>
            <a href="{{ route('menus.index') }}"
               class="inline-flex items-center gap-2 rounded-full bg-denim-700 px-4 py-2 text-xs font-bold text-white shadow-sm hover:bg-denim-800 transition">
                <span>🍽️</span> Eksplorasi Menu
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            {{-- Hero Greeting & Quick Search --}}
            <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-denim-900 via-denim-800 to-slate-800 p-6 sm:p-8 text-white shadow-card">
                <div class="pointer-events-none absolute -right-12 -top-12 h-48 w-48 rounded-full bg-amber-400/20 blur-2xl"></div>
                <div class="relative z-10 grid gap-6 lg:grid-cols-12 lg:items-center">
                    <div class="lg:col-span-7">
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-white/15 px-3 py-1 text-xs font-semibold text-amber-300">
                            👋 {{ $sapaan }}
                        </span>
                        <h3 class="mt-3 text-2xl sm:text-3xl font-extrabold tracking-tight">
                            Selamat datang, {{ auth()->user()->name }}!
                        </h3>
                        <p class="mt-1.5 text-sm text-denim-200">
                            Mau pesan apa hari ini? Cari hidangan favoritmu atau ulangi pesanan sebelumnya dalam satu klik.
                        </p>

                        <form action="{{ route('menus.index') }}" method="GET" class="mt-5 flex max-w-lg gap-2">
                            <input type="text" name="q" placeholder="Cari nasi goreng, kopi, burger..."
                                   class="w-full rounded-xl border-0 bg-white/95 px-4 py-2.5 text-sm text-denim-900 placeholder:text-slate-400 focus:ring-2 focus:ring-amber-400">
                            <button type="submit"
                                    class="shrink-0 rounded-xl bg-amber-400 px-5 py-2.5 text-sm font-bold text-denim-950 hover:bg-amber-300 transition">
                                Cari
                            </button>
                        </form>
                    </div>

                    <div class="lg:col-span-5 grid grid-cols-3 gap-3">
                        <a href="{{ route('menus.index') }}"
                           class="group rounded-2xl border border-white/15 bg-white/10 p-4 backdrop-blur-sm hover:bg-white/20 transition">
                            <div class="text-2xl mb-2">🍱</div>
                            <div class="text-sm font-bold">Lihat Menu</div>
                            <p class="mt-0.5 text-[11px] text-denim-200">Pilih hidangan</p>
                        </a>
                        <a href="{{ route('cart.index') }}"
                           class="group rounded-2xl border border-white/15 bg-white/10 p-4 backdrop-blur-sm hover:bg-white/20 transition">
                            <div class="text-2xl mb-2">🛒</div>
                            <div class="text-sm font-bold">Keranjang</div>
                            <p class="mt-0.5 text-[11px] text-denim-200">{{ array_sum(session('cart', [])) }} item</p>
                        </a>
                        <a href="{{ route('orders.index') }}"
                           class="group rounded-2xl border border-white/15 bg-white/10 p-4 backdrop-blur-sm hover:bg-white/20 transition">
                            <div class="text-2xl mb-2">📦</div>
                            <div class="text-sm font-bold">Pesanan Saya</div>
                            <p class="mt-0.5 text-[11px] text-denim-200">Lacak status</p>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Summary Stats --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="rounded-2xl border border-denim-100 bg-white p-5 shadow-soft">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Pesanan</p>
                    <p class="mt-2 text-2xl font-extrabold text-denim-900">{{ $stats['total_orders'] }}</p>
                    <p class="mt-1 text-xs text-slate-500">Riwayat transaksi</p>
                </div>
                <div class="rounded-2xl border border-denim-100 bg-white p-5 shadow-soft">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Sedang Berjalan</p>
                    <p class="mt-2 text-2xl font-extrabold text-amber-600">{{ $stats['active_orders'] }}</p>
                    <p class="mt-1 text-xs text-slate-500">Pesanan aktif</p>
                </div>
                <div class="rounded-2xl border border-denim-100 bg-white p-5 shadow-soft">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Menu Favorit</p>
                    <p class="mt-2 text-2xl font-extrabold text-rose-600">{{ $stats['favorites_count'] }}</p>
                    <p class="mt-1 text-xs text-slate-500">Disimpan olehmu</p>
                </div>
                <div class="rounded-2xl border border-denim-100 bg-white p-5 shadow-soft">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Belanja</p>
                    <p class="mt-2 text-2xl font-extrabold text-emerald-700">Rp {{ number_format($stats['total_spent'], 0, ',', '.') }}</p>
                    <p class="mt-1 text-xs text-slate-500">Akumulasi pesanan</p>
                </div>
            </div>

            {{-- Active Order Live Tracker --}}
            @if ($activeOrder)
                <div class="rounded-3xl border border-denim-200 bg-white p-6 shadow-soft">
                    <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
                        <div class="flex items-center gap-3">
                            <span class="flex h-10 w-10 items-center justify-center rounded-2xl bg-amber-100 text-lg">🛵</span>
                            <div>
                                <div class="flex items-center gap-2">
                                    <h3 class="font-extrabold text-denim-900">Pesanan Aktif #{{ $activeOrder->id }}</h3>
                                    <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $activeOrder->status_class }}">
                                        {{ $activeOrder->status_label }}
                                    </span>
                                </div>
                                <p class="text-xs text-slate-500 mt-0.5">
                                    Estimasi tiba ~{{ $activeOrder->estimasi_menit ?? 25 }} menit • Total Rp {{ number_format($activeOrder->total_harga, 0, ',', '.') }}
                                </p>
                            </div>
                        </div>
                        <a href="{{ route('orders.index') }}"
                           class="rounded-xl bg-denim-50 px-4 py-2 text-xs font-bold text-denim-700 hover:bg-denim-100 transition">
                            Detail & Lacak &rarr;
                        </a>
                    </div>

                    <div class="grid grid-cols-4 gap-2">
                        @foreach ($steps as $stepNum => $stepLabel)
                            @php $done = $activeOrder->progress_step >= $stepNum; @endphp
                            <div class="flex flex-col gap-1.5">
                                <div class="h-2 rounded-full {{ $done ? 'bg-denim-700' : 'bg-denim-100' }}"></div>
                                <span class="text-[11px] font-semibold {{ $done ? 'text-denim-800' : 'text-slate-400' }}">
                                    {{ $stepLabel }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Promo Vouchers --}}
            @if ($activeVouchers->isNotEmpty())
                <div class="grid gap-4 sm:grid-cols-2">
                    @foreach ($activeVouchers as $voucher)
                        <div x-data="{ copied: false }"
                             class="flex items-center justify-between gap-4 rounded-2xl border border-amber-200 bg-gradient-to-r from-amber-50 to-orange-50 p-4">
                            <div class="flex items-center gap-3">
                                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-amber-400/30 text-xl">🎟️</span>
                                <div>
                                    <p class="text-sm font-bold text-denim-900">{{ $voucher->nama }}</p>
                                    <p class="text-xs text-slate-600">{{ $voucher->discount_summary }} • Min Rp {{ number_format($voucher->min_order, 0, ',', '.') }}</p>
                                </div>
                            </div>
                            <button type="button"
                                    @click="navigator.clipboard?.writeText('{{ $voucher->code }}'); copied = true; setTimeout(() => copied = false, 1800)"
                                    class="shrink-0 rounded-xl border border-amber-300 bg-white px-3.5 py-2 font-mono text-xs font-extrabold text-denim-900 shadow-sm hover:bg-amber-100 transition">
                                <span x-text="copied ? 'Tersalin!' : '{{ $voucher->code }}'">{{ $voucher->code }}</span>
                            </button>
                        </div>
                    @endforeach
                </div>
            @endif

            {{-- Recommended & Favorite Menus --}}
            @if ($favoriteMenus->isNotEmpty() || $recommendedMenus->isNotEmpty())
                <div class="grid gap-8 lg:grid-cols-12">
                    <div class="{{ $favoriteMenus->isNotEmpty() ? 'lg:col-span-7' : 'lg:col-span-12' }}">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-extrabold text-denim-900">Rekomendasi Untukmu</h3>
                            <a href="{{ route('menus.index') }}" class="text-xs font-bold text-denim-600 hover:underline">Lihat semua</a>
                        </div>
                        <div class="grid gap-4 sm:grid-cols-2">
                            @foreach ($recommendedMenus as $menu)
                                <div class="flex items-center gap-3.5 rounded-2xl border border-denim-100 bg-white p-3.5 shadow-soft hover:shadow-card transition">
                                    @if ($menu->gambar)
                                        <img src="{{ asset('storage/' . $menu->gambar) }}" alt="{{ $menu->nama }}" class="h-16 w-16 shrink-0 rounded-full border-2 border-[#80B93F] object-cover">
                                    @else
                                        <x-menu-artwork :kategori="$menu->kategori" :nama="$menu->nama" class="h-16 w-16 shrink-0 rounded-full border-2 border-[#80B93F] [&_.text-4xl]:text-2xl [&_.h-16]:h-10 [&_.h-16]:w-10 [&_.uppercase]:hidden" />
                                    @endif
                                    <div class="min-w-0 flex-1">
                                        <p class="text-[11px] font-semibold text-denim-600">{{ $menu->kategori }}</p>
                                        <p class="truncate text-sm font-bold text-denim-900">{{ $menu->nama }}</p>
                                        <p class="mt-0.5 text-sm font-extrabold text-denim-800">Rp {{ number_format($menu->harga, 0, ',', '.') }}</p>
                                    </div>
                                    <form action="{{ route('cart.add', $menu) }}" method="POST">
                                        @csrf
                                        <button type="submit" title="Tambah ke keranjang"
                                                class="flex h-9 w-9 items-center justify-center rounded-xl bg-denim-700 text-white hover:bg-denim-800 transition">
                                            +
                                        </button>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    @if ($favoriteMenus->isNotEmpty())
                        <div class="lg:col-span-5">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-lg font-extrabold text-denim-900">Favoritmu ❤️</h3>
                                <a href="{{ route('menus.index', ['favorit' => 1]) }}" class="text-xs font-bold text-denim-600 hover:underline">Semua favorit</a>
                            </div>
                            <div class="space-y-3">
                                @foreach ($favoriteMenus as $fav)
                                    <div class="flex items-center justify-between gap-3 rounded-2xl border border-denim-100 bg-white p-3.5 shadow-soft">
                                        <div class="min-w-0">
                                            <p class="truncate text-sm font-bold text-denim-900">{{ $fav->nama }}</p>
                                            <p class="text-xs text-slate-500">Rp {{ number_format($fav->harga, 0, ',', '.') }}</p>
                                        </div>
                                        <form action="{{ route('cart.add', $fav) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="rounded-xl bg-denim-50 px-3 py-1.5 text-xs font-bold text-denim-700 hover:bg-denim-100 transition">
                                                + Pesan
                                            </button>
                                        </form>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            @endif

            {{-- Recent Orders --}}
            <div class="rounded-3xl border border-denim-100 bg-white p-6 shadow-soft">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-extrabold text-denim-900">Pesanan Terakhir</h3>
                    <a href="{{ route('orders.index') }}" class="text-xs font-bold text-denim-600 hover:underline">Lihat semua pesanan &rarr;</a>
                </div>

                @forelse ($recentOrders as $order)
                    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-denim-50 py-4 last:border-b-0 text-sm">
                        <div>
                            <div class="flex items-center gap-2.5">
                                <p class="font-bold text-denim-900">Pesanan #{{ $order->id }}</p>
                                <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full {{ $order->status_class }}">{{ $order->status_label }}</span>
                            </div>
                            <p class="text-xs text-slate-500 mt-1">
                                {{ $order->created_at->format('d M Y H:i') }} • {{ $order->details->count() }} menu
                            </p>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="whitespace-nowrap font-bold text-denim-900">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</span>
                            <form action="{{ route('orders.reorder', $order) }}" method="POST">
                                @csrf
                                <button type="submit" class="rounded-xl border border-denim-200 bg-denim-50 px-3 py-1.5 text-xs font-bold text-denim-700 hover:bg-denim-100 transition">
                                    Pesan Lagi
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="rounded-2xl bg-denim-50/70 p-6 text-center text-sm text-slate-600">
                        <p>Belum ada pesanan.</p>
                        <a href="{{ route('menus.index') }}" class="mt-2 inline-block font-bold text-denim-700 underline">Lihat menu sekarang</a>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
