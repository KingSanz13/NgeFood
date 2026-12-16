<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>GoFood — Pesan Makanan Favoritmu Tanpa Antre</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800|figtree:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-denim-900 antialiased bg-denim-50 selection:bg-denim-700 selection:text-white">

        {{-- Sticky Glass Header --}}
        <header class="sticky top-0 z-50 border-b border-white/10 bg-denim-950/90 backdrop-blur-md">
            <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3.5 sm:px-6 lg:px-8">
                <a href="/" class="flex items-center gap-3 group">
                    <x-application-logo class="h-9 w-9 text-denim-600 transition-transform duration-200 group-hover:scale-105" />
                    <span class="text-xl font-extrabold tracking-tight text-white">GoFood</span>
                </a>

                <div class="hidden md:flex items-center gap-8 text-sm font-medium text-denim-200">
                    <a href="#menu-unggulan" class="hover:text-white transition">Menu Unggulan</a>
                    <a href="#promo" class="hover:text-white transition">Promo</a>
                    <a href="#cara-kerja" class="hover:text-white transition">Cara Pesan</a>
                </div>

                <nav class="flex items-center gap-2.5">
                    @auth
                        <a href="{{ Auth::user()->role === 'admin' ? route('admin.dashboard') : route('dashboard') }}"
                           class="inline-flex items-center gap-2 rounded-full bg-white px-5 py-2 text-sm font-bold text-denim-900 shadow-sm hover:bg-denim-50 transition">
                            Buka beranda
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                           class="rounded-full px-4 py-2 text-sm font-semibold text-denim-100 hover:bg-white/10 hover:text-white transition">
                            Masuk
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}"
                               class="rounded-full bg-amber-400 px-5 py-2 text-sm font-bold text-denim-950 shadow-sm hover:bg-amber-300 transition">
                                Daftar Gratis
                            </a>
                        @endif
                    @endauth
                </nav>
            </div>
        </header>

        {{-- Hero Section --}}
        <section class="relative overflow-hidden bg-gradient-to-br from-denim-950 via-denim-900 to-denim-800 pb-20 pt-12 sm:pb-28 sm:pt-20">
            <div class="pointer-events-none absolute -right-32 -top-32 h-96 w-96 rounded-full bg-amber-400/15 blur-3xl"></div>
            <div class="pointer-events-none absolute -left-24 bottom-0 h-80 w-80 rounded-full bg-denim-500/20 blur-3xl"></div>

            <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="grid items-center gap-12 lg:grid-cols-12">
                    <div class="lg:col-span-7">
                        <div class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3.5 py-1.5 text-xs font-semibold text-amber-300 backdrop-blur-sm">
                            <span class="h-2 w-2 rounded-full bg-emerald-400 animate-pulse"></span>
                            {{ $totalAvailableMenus > 0 ? $totalAvailableMenus . '+ Menu Segar Siap Dipesan Hari Ini' : 'Kuliner Segar Siap Antar Setiap Hari' }}
                        </div>

                        <h1 class="mt-5 text-4xl font-extrabold leading-[1.12] tracking-tight text-white sm:text-5xl lg:text-6xl">
                            Pesan makanan favoritmu <span class="text-amber-300">tanpa antre</span>
                        </h1>

                        <p class="mt-5 max-w-xl text-base leading-relaxed text-denim-200 sm:text-lg">
                            Pilih hidangan pilihan, gunakan kode voucher promo, lalu bayar fleksibel lewat COD atau transfer bank. Pantau status masakan hingga tiba di depan pintu.
                        </p>

                        <div class="mt-8 flex flex-wrap items-center gap-3.5">
                            @auth
                                <a href="{{ route('menus.index') }}"
                                   class="inline-flex items-center gap-2 rounded-full bg-amber-400 px-7 py-3.5 text-sm font-bold text-denim-950 shadow-lg hover:bg-amber-300 transition">
                                    Lihat menu sekarang
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.4" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                                    </svg>
                                </a>
                            @else
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}"
                                       class="inline-flex items-center gap-2 rounded-full bg-amber-400 px-7 py-3.5 text-sm font-bold text-denim-950 shadow-lg hover:bg-amber-300 transition">
                                        Daftar dan mulai pesan
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.4" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                                        </svg>
                                    </a>
                                @endif
                                <a href="{{ route('login') }}"
                                   class="rounded-full border border-white/25 bg-white/5 px-6 py-3.5 text-sm font-semibold text-white backdrop-blur-sm hover:bg-white/15 transition">
                                    Masuk ke Akun
                                </a>
                            @endauth
                        </div>

                        <div class="mt-10 grid grid-cols-3 gap-4 border-t border-white/10 pt-7 max-w-lg">
                            <div>
                                <p class="text-2xl font-extrabold text-white">15-25<span class="text-sm font-semibold text-amber-300"> mnt</span></p>
                                <p class="text-xs text-denim-300 mt-0.5">Estimasi penyajian</p>
                            </div>
                            <div>
                                <p class="text-2xl font-extrabold text-white">COD / Bank</p>
                                <p class="text-xs text-denim-300 mt-0.5">Pembayaran aman</p>
                            </div>
                            <div>
                                <p class="text-2xl font-extrabold text-white">Real-time</p>
                                <p class="text-xs text-denim-300 mt-0.5">Lacak status order</p>
                            </div>
                        </div>
                    </div>

                    {{-- Visual Showcase Card --}}
                    <div class="lg:col-span-5">
                        <div class="relative mx-auto max-w-md">
                            <div class="rounded-3xl border border-white/15 bg-white/10 p-5 shadow-2xl backdrop-blur-xl">
                                <div class="flex items-center justify-between mb-4">
                                    <div>
                                        <p class="text-xs font-semibold uppercase tracking-wider text-amber-300">Rekomendasi Chef</p>
                                        <h2 class="text-lg font-bold text-white">Menu Terpopuler</h2>
                                    </div>
                                    <span class="rounded-full bg-emerald-400/20 px-3 py-1 text-xs font-semibold text-emerald-300 border border-emerald-400/30">
                                        Buka Sekarang
                                    </span>
                                </div>

                                <div class="space-y-3">
                                    @forelse ($featuredMenus->take(3) as $item)
                                        <div class="flex items-center gap-3.5 rounded-2xl bg-white/95 p-3 shadow-sm">
                                            @if ($item->gambar)
                                                <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->nama }}" class="h-14 w-14 rounded-xl object-cover shrink-0">
                                            @else
                                                <x-menu-artwork :kategori="$item->kategori" :nama="$item->nama" class="h-14 w-14 rounded-xl shrink-0 [&_.text-4xl]:text-2xl [&_.h-16]:h-10 [&_.h-16]:w-10 [&_.uppercase]:hidden" />
                                            @endif
                                            <div class="min-w-0 flex-1">
                                                <p class="truncate text-sm font-bold text-denim-900">{{ $item->nama }}</p>
                                                <div class="mt-0.5 flex items-center gap-2 text-xs text-slate-500">
                                                    <span>{{ $item->kategori }}</span>
                                                    <span>•</span>
                                                    <span>⏱ {{ $item->prep_time ?? 15 }} mnt</span>
                                                </div>
                                            </div>
                                            <span class="shrink-0 text-sm font-extrabold text-denim-800">
                                                Rp {{ number_format($item->harga, 0, ',', '.') }}
                                            </span>
                                        </div>
                                    @empty
                                        <div class="rounded-2xl bg-white/95 p-5 text-center text-sm text-slate-600">
                                            Beragam pilihan makanan & minuman segar menantimu.
                                        </div>
                                    @endforelse
                                </div>
                            </div>

                            {{-- Floating badge --}}
                            <div class="hidden sm:flex animate-float-slow absolute -bottom-5 -left-6 items-center gap-3 rounded-2xl border border-denim-100 bg-white px-4 py-3 shadow-card">
                                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-100 text-xl">🛵</span>
                                <div>
                                    <p class="text-xs font-bold text-denim-900">Pesanan Cepat Diproses</p>
                                    <p class="text-[11px] text-slate-500">Pantau langkah demi langkah</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Cara Kerja --}}
        <section id="cara-kerja" class="mx-auto -mt-10 max-w-7xl px-4 pb-16 sm:-mt-14 sm:px-6 lg:px-8 relative z-10">
            <div class="grid gap-5 sm:grid-cols-3">
                <div class="rounded-2xl border border-denim-100 bg-white p-6 shadow-soft hover:shadow-card transition">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-denim-100 text-denim-700 mb-4">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                        </svg>
                    </div>
                    <h2 class="text-lg font-bold text-denim-900">1. Pilih menu favorit</h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">Cari berdasarkan nama, kategori, rating tertinggi, atau simpan menu favoritmu ke keranjang.</p>
                </div>

                <div class="rounded-2xl border border-denim-100 bg-white p-6 shadow-soft hover:shadow-card transition">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-amber-100 text-amber-700 mb-4">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z" />
                        </svg>
                    </div>
                    <h2 class="text-lg font-bold text-denim-900">2. Pakai promo & bayar</h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">Gunakan kode voucher diskon, pilih alamat tersimpan, lalu bayar via COD atau transfer bank.</p>
                </div>

                <div class="rounded-2xl border border-denim-100 bg-white p-6 shadow-soft hover:shadow-card transition">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-100 text-emerald-700 mb-4">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h2 class="text-lg font-bold text-denim-900">3. Pantau real-time</h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">Lacak progres dari Menunggu, Diproses, Dikirim, hingga Selesai lengkap dengan struk & ulasan.</p>
                </div>
            </div>
        </section>

        {{-- Promo Vouchers Strip --}}
        @if ($activeVouchers->isNotEmpty())
            <section id="promo" class="mx-auto max-w-7xl px-4 pb-16 sm:px-6 lg:px-8">
                <div class="rounded-3xl bg-gradient-to-r from-denim-800 via-denim-700 to-slate-800 p-6 sm:p-10 text-white shadow-card">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">
                        <div>
                            <span class="inline-flex items-center rounded-full bg-amber-400/20 px-3 py-1 text-xs font-bold text-amber-300 border border-amber-300/30">
                                PROMO TERBARU
                            </span>
                            <h2 class="mt-3 text-2xl font-extrabold sm:text-3xl">Hemat Lebih Banyak dengan Kode Voucher</h2>
                            <p class="mt-1.5 text-sm text-denim-200">Masukkan kode berikut saat checkout di halaman Keranjang.</p>
                        </div>
                        <div class="grid gap-3 sm:grid-cols-2 lg:flex lg:flex-wrap">
                            @foreach ($activeVouchers as $voucher)
                                <div x-data="{ copied: false }" class="flex items-center justify-between gap-4 rounded-2xl border border-white/15 bg-white/10 px-4 py-3 backdrop-blur-sm">
                                    <div>
                                        <p class="text-xs text-denim-200">{{ $voucher->nama }}</p>
                                        <p class="font-mono text-base font-extrabold tracking-wider text-amber-300">{{ $voucher->code }}</p>
                                    </div>
                                    <button type="button"
                                            @click="navigator.clipboard?.writeText('{{ $voucher->code }}'); copied = true; setTimeout(() => copied = false, 1800)"
                                            class="rounded-xl bg-white px-3 py-1.5 text-xs font-bold text-denim-900 hover:bg-amber-300 transition">
                                        <span x-text="copied ? 'Tersalin!' : 'Salin'">Salin</span>
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>
        @endif

        {{-- Featured Menus Preview --}}
        @if ($featuredMenus->isNotEmpty())
            <section id="menu-unggulan" class="mx-auto max-w-7xl px-4 pb-20 sm:px-6 lg:px-8">
                <div class="flex flex-wrap items-end justify-between gap-4 mb-8">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-widest text-denim-600">Pilihan Favorit</p>
                        <h2 class="mt-1 text-2xl font-extrabold text-denim-900 sm:text-3xl">Menu Unggulan Hari Ini</h2>
                    </div>
                    <a href="{{ auth()->check() ? route('menus.index') : route('login') }}"
                       class="text-sm font-bold text-denim-700 hover:text-denim-900 hover:underline">
                        Jelajahi semua menu &rarr;
                    </a>
                </div>

                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($featuredMenus as $menu)
                        <div class="group overflow-hidden rounded-2xl border border-denim-100 bg-white shadow-soft transition duration-300 hover:-translate-y-1 hover:shadow-card">
                            <div class="relative h-48 overflow-hidden">
                                @if ($menu->gambar)
                                    <img src="{{ asset('storage/' . $menu->gambar) }}" alt="{{ $menu->nama }}"
                                         class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                                @else
                                    <x-menu-artwork :kategori="$menu->kategori" :nama="$menu->nama" class="h-full w-full transition duration-500 group-hover:scale-105" />
                                @endif
                                <div class="absolute left-3 top-3 flex items-center gap-1.5">
                                    <span class="rounded-full bg-white/90 px-3 py-1 text-xs font-bold text-denim-900 backdrop-blur-sm shadow-sm">
                                        {{ $menu->kategori }}
                                    </span>
                                    @if ($menu->badge)
                                        <span class="rounded-full bg-amber-400 px-2.5 py-1 text-[11px] font-bold text-denim-950 shadow-sm">
                                            {{ $menu->badge }}
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="p-5">
                                <div class="flex items-start justify-between gap-2">
                                    <h3 class="font-bold text-lg text-denim-900 line-clamp-1">{{ $menu->nama }}</h3>
                                    @if ($menu->average_rating)
                                        <span class="inline-flex shrink-0 items-center gap-1 rounded-full bg-amber-50 px-2 py-0.5 text-xs font-bold text-amber-700">
                                            ★ {{ number_format($menu->average_rating, 1) }}
                                        </span>
                                    @endif
                                </div>
                                <p class="mt-1.5 text-sm text-slate-600 line-clamp-2 min-h-[2.5rem]">{{ $menu->deskripsi ?: 'Hidangan lezat disiapkan segar setiap pesanan.' }}</p>
                                <div class="mt-4 flex items-center justify-between pt-3 border-t border-denim-50">
                                    <span class="text-lg font-extrabold text-denim-800">
                                        Rp {{ number_format($menu->harga, 0, ',', '.') }}
                                    </span>
                                    <a href="{{ auth()->check() ? route('menus.index') : route('login') }}"
                                       class="rounded-xl bg-denim-700 px-4 py-2 text-xs font-bold text-white hover:bg-denim-800 transition">
                                        Pesan
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        {{-- Footer --}}
        <footer class="border-t border-denim-100 bg-white py-10">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <x-application-logo class="h-8 w-8 text-denim-800" />
                    <div>
                        <p class="font-bold text-denim-900">GoFood</p>
                        <p class="text-xs text-slate-500">Platform pemesanan kuliner modern, cepat & terpercaya.</p>
                    </div>
                </div>
                <p class="text-xs text-slate-500">&copy; {{ date('Y') }} GoFood. Semua hak cipta dilindungi.</p>
            </div>
        </footer>
    </body>
</html>
