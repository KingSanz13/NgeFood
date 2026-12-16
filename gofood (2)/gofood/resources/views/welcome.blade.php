@php
    $featuredCards = $featuredMenus->take(4);
    $featuredPhotoIds = [
        'photo-1568901346375-23c9450c58cd',
        'photo-1579751626657-72bc17010498',
        'photo-1512058564366-18510be2db19',
        'photo-1488477181946-6428a0291777',
    ];
    $specialMenus = [
        ['name' => 'Salads', 'price' => 28000, 'image' => 'photo-1512621776951-a57141f2eefd'],
        ['name' => 'Egg Masala', 'price' => 32000, 'image' => 'photo-1512058564366-18510be2db19'],
        ['name' => 'Fried Fish', 'price' => 40000, 'image' => 'photo-1519708227418-c8fd9a32b7a2'],
    ];
    $cartCount = auth()->check() ? array_sum(session('cart', [])) : 0;
@endphp
<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="theme-color" content="#80B93F">
        <title>Ngefood — Makanan Sehat, Diantar Segar</title>
        <meta name="description" content="Discover fresh, healthy dishes at Ngefood. Order your favorite food for fast delivery.">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="overflow-x-hidden bg-white font-poppins text-[#1A1A1A] antialiased"
          x-data="{ toast: '', cartCount: {{ $cartCount }}, toastTimer: null,
            notify(message) {
                this.toast = message;
                clearTimeout(this.toastTimer);
                this.toastTimer = setTimeout(() => this.toast = '', 3200);
            },
            async addToCart(url) {
                try {
                    const response = await fetch(url, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                            'Accept': 'application/json'
                        }
                    });
                    const data = await response.json();
                    if (!response.ok) throw new Error(data.message || 'Menu gagal ditambahkan.');
                    this.cartCount = data.cart_count;
                    this.notify(data.message);
                } catch (error) {
                    this.notify(error.message || 'Tidak dapat menambahkan menu.');
                }
            }
          }">
        <svg class="pointer-events-none fixed -left-5 top-[34%] z-0 hidden h-36 w-28 text-[#80B93F]/20 lg:block" viewBox="0 0 120 160" fill="none" aria-hidden="true">
            <path d="M12 146C19 83 48 32 107 12 104 70 76 121 12 146Z" fill="currentColor"/>
            <path d="M14 145 88 39" stroke="white" stroke-opacity=".65" stroke-width="2"/>
            <path d="M8 84C26 49 54 28 91 19 75 54 48 77 8 84Z" fill="currentColor"/>
        </svg>
        <svg class="pointer-events-none fixed -right-5 top-[66%] z-0 hidden h-40 w-28 rotate-12 text-[#80B93F]/20 lg:block" viewBox="0 0 120 160" fill="none" aria-hidden="true">
            <path d="M108 146C101 83 72 32 13 12 16 70 44 121 108 146Z" fill="currentColor"/>
            <path d="m106 145-74-106" stroke="white" stroke-opacity=".65" stroke-width="2"/>
            <path d="M112 84C94 49 66 28 29 19c16 35 43 58 83 65Z" fill="currentColor"/>
        </svg>

        <header class="relative z-20">
            <nav class="mx-auto flex h-[82px] max-w-7xl items-center justify-between px-5 sm:px-8">
                <a href="/" class="flex items-center gap-2.5" aria-label="Ngefood home">
                    <span class="grid h-10 w-10 place-items-center rounded-xl bg-[#1A1A1A] text-white">
                        <svg viewBox="0 0 24 24" class="h-6 w-6" fill="none" aria-hidden="true">
                            <path d="M4 13h16c0 4.4-3.6 8-8 8s-8-3.6-8-8Z" fill="currentColor"/>
                            <path d="M8 10c-1-1.6 1-2.4 0-4m4 4c-1-1.6 1-2.4 0-4m4 4c-1-1.6 1-2.4 0-4" stroke="#80B93F" stroke-width="1.7" stroke-linecap="round"/>
                        </svg>
                    </span>
                    <span class="text-xl font-extrabold tracking-tight">NGEFOOD</span>
                </a>
                <div class="hidden items-center gap-8 text-sm font-medium text-[#555] md:flex">
                    <a href="/" class="transition hover:text-[#6FA332]">Beranda</a>
                    <a href="#featured-menu" class="transition hover:text-[#6FA332]">Menu</a>
                    <a href="#promo" class="transition hover:text-[#6FA332]">Promo Voucher</a>
                    @auth
                        <a href="{{ route('orders.index') }}" class="transition hover:text-[#6FA332]">Pesanan Saya</a>
                    @else
                        <a href="{{ route('login') }}" class="transition hover:text-[#6FA332]">Pesanan Saya</a>
                    @endauth
                </div>
                <div class="flex items-center gap-2">
                    @auth
                        <a href="{{ route('cart.index') }}"
                           class="relative grid h-11 w-11 place-items-center rounded-full border border-gray-200 text-[#1A1A1A] transition hover:border-[#80B93F] hover:text-[#6FA332]"
                           aria-label="Buka keranjang belanja">
                            <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l2.2 11.2a2 2 0 0 0 2 1.6h8.6a2 2 0 0 0 2-1.6L21 8H6"/>
                                <circle cx="10" cy="20" r="1"/>
                                <circle cx="18" cy="20" r="1"/>
                            </svg>
                            <span x-show="cartCount > 0" x-text="cartCount" x-cloak class="absolute -right-1 -top-1 grid h-5 min-w-5 place-items-center rounded-full bg-[#80B93F] px-1 text-[10px] font-bold text-white"></span>
                        </a>
                        <a href="{{ Auth::user()->role === 'admin' ? route('admin.dashboard') : route('dashboard') }}" class="rounded-full bg-[#80B93F] px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#6FA332]">Akun Saya</a>
                    @else
                        <a href="{{ route('login') }}" class="hidden px-3 py-2 text-sm font-semibold text-[#333] transition hover:text-[#6FA332] sm:inline-flex">Log In</a>
                        <a href="{{ route('register') }}" class="rounded-full bg-[#80B93F] px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#6FA332]">Join Us</a>
                    @endauth
                </div>
            </nav>
        </header>

        <main class="relative">
            <section class="relative isolate overflow-hidden">
                <div class="pointer-events-none absolute -right-[17rem] -top-[31rem] -z-10 hidden h-[760px] w-[1000px] rotate-[-13deg] rounded-[48%] bg-[#80B93F] lg:block"></div>
                <div class="mx-auto grid min-h-[510px] max-w-7xl items-center gap-4 px-5 pb-10 pt-8 sm:px-8 md:grid-cols-[1fr_.95fr] lg:min-h-[590px] lg:pb-20 lg:pt-12">
                    <div class="relative z-10 py-8 md:py-0">
                        <span class="mb-4 inline-block rounded-full border border-gray-800 px-4 py-1 text-xs font-medium text-[#1A1A1A]">Hungry? Lapar?</span>
                        <h1 class="max-w-[650px] text-4xl font-extrabold uppercase leading-tight tracking-tight text-[#1A1A1A] sm:text-5xl lg:text-6xl">
                            Just come to Ngefood &amp; order
                        </h1>
                        <p class="mt-4 mb-8 max-w-md text-sm leading-6 text-[#777777] sm:text-base">
                            Temukan hidangan sehat, lezat, dan berkualitas terbaik. Pesan sekarang untuk memuaskan seleramu.
                            <span class="mt-2 block text-xs">Here You Will Find All The Best Quality And Pure Food. Order Now To Satisfy Your Hunger Pangs.</span>
                        </p>
                        <div class="flex flex-wrap items-center gap-3">
                            @auth
                                <a href="#featured-menu" class="inline-flex items-center gap-2 rounded-full bg-[#80B93F] px-7 py-3 text-sm font-semibold text-white shadow-md transition hover:bg-[#6FA332]">
                                    <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l2.2 11.2a2 2 0 0 0 2 1.6h8.6a2 2 0 0 0 2-1.6L21 8H6"/>
                                        <circle cx="10" cy="20" r="1"/>
                                        <circle cx="18" cy="20" r="1"/>
                                    </svg>
                                    Pesan Sekarang
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="rounded-full bg-[#80B93F] px-7 py-3 text-sm font-semibold text-white shadow-md transition hover:bg-[#6FA332]">Pesan Sekarang</a>
                            @endauth
                            <a href="{{ route('menus.index') }}" class="rounded-full border border-gray-400 px-7 py-3 text-sm font-semibold text-[#1A1A1A] transition hover:border-[#1A1A1A]">Jelajahi Menu <span aria-hidden="true">→</span></a>
                        </div>
                        <div class="mt-8 flex items-center gap-3 text-xs font-medium text-[#777]">
                            <span class="flex -space-x-2">
                                @foreach (['photo-1546069901-ba9599a7e63c', 'photo-1565299624946-b28f40a0ae38', 'photo-1551024506-0bccd828d307'] as $avatar)
                                    <img src="https://images.unsplash.com/{{ $avatar }}?auto=format&amp;fit=crop&amp;w=64&amp;h=64&amp;q=80" alt="" class="h-8 w-8 rounded-full border-2 border-white object-cover" loading="lazy">
                                @endforeach
                            </span>
                            <span><strong class="text-[#1A1A1A]">Pilihan segar</strong> untuk setiap selera</span>
                        </div>
                    </div>

                    <div class="relative mx-auto flex h-[350px] w-full max-w-[500px] items-center justify-center sm:h-[420px] lg:h-[500px]">
                        <div class="relative z-10 h-64 w-64 rounded-full border-[6px] border-[#80B93F] shadow-xl sm:h-80 sm:w-80">
                            <img src="https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&amp;fit=crop&amp;w=900&amp;h=900&amp;q=90" alt="Healthy salad bowl with fresh greens and grilled protein" class="h-full w-full rounded-full object-cover" fetchpriority="high">
                        </div>
                        @foreach ([
                            ['image' => 'photo-1568901346375-23c9450c58cd', 'pos' => 'left-[5%] top-[13%]'],
                            ['image' => 'photo-1565299624946-b28f40a0ae38', 'pos' => 'right-[4%] top-[16%]'],
                            ['image' => 'photo-1512058564366-18510be2db19', 'pos' => 'left-[0%] bottom-[17%]'],
                            ['image' => 'photo-1488477181946-6428a0291777', 'pos' => 'right-[1%] bottom-[15%]'],
                            ['image' => 'photo-1519708227418-c8fd9a32b7a2', 'pos' => 'left-[34%] bottom-[0%]'],
                        ] as $thumb)
                            <img src="https://images.unsplash.com/{{ $thumb['image'] }}?auto=format&amp;fit=crop&amp;w=160&amp;h=160&amp;q=80" alt="" class="absolute {{ $thumb['pos'] }} z-20 h-12 w-12 rounded-full border-2 border-white object-cover shadow-md sm:h-14 sm:w-14" loading="lazy">
                        @endforeach
                        <svg class="absolute right-[17%] top-[3%] z-20 h-10 w-10 text-[#5c9228]" viewBox="0 0 48 48" fill="none" aria-hidden="true">
                            <path d="M5 38C7 17 20 7 42 5 39 27 26 39 5 38Z" fill="currentColor"/>
                            <path d="M7 39 35 12" stroke="white" stroke-width="1.5"/>
                        </svg>
                        <span class="absolute left-[17%] top-[8%] z-20 text-xl text-red-500" aria-hidden="true">✦</span>
                    </div>
                </div>
            </section>

            <section id="featured-menu" class="relative z-10 mx-auto max-w-7xl px-5 pb-24 pt-8 sm:px-8 lg:pt-12">
                <div class="mx-auto mb-2 max-w-xl text-center">
                    <p class="text-xs font-semibold uppercase tracking-[.2em] text-[#80B93F]">Pilihan dari dapur kami</p>
                    <h2 class="mt-2 text-2xl font-extrabold uppercase text-[#1A1A1A] sm:text-3xl">Menu Unggulan</h2>
                </div>
                <div class="mt-24 grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-4">
                    @forelse ($featuredCards as $food)
                        <article class="group rounded-2xl bg-white px-5 pb-5 pt-0 text-center shadow-[0_10px_30px_rgba(0,0,0,0.06)] transition duration-300 hover:-translate-y-1 hover:shadow-[0_16px_38px_rgba(0,0,0,0.10)]">
                            <img src="{{ $food->gambar ? asset('storage/' . $food->gambar) : 'https://images.unsplash.com/' . $featuredPhotoIds[$loop->index % count($featuredPhotoIds)] . '?auto=format&fit=crop&w=480&h=480&q=85' }}" alt="{{ $food->nama }}" class="-mt-16 mx-auto h-32 w-32 rounded-full border-4 border-[#80B93F] object-cover shadow-md transition duration-300 group-hover:scale-105" loading="lazy">
                            <h3 class="mt-4 text-base font-bold text-[#1A1A1A]">{{ $food->nama }}</h3>
                            <p class="mx-auto mt-2 min-h-10 max-w-[220px] text-xs leading-5 text-[#777777]">{{ $food->deskripsi ?: 'Hidangan sehat segar yang disiapkan dengan bahan pilihan.' }}</p>
                            <div class="mt-4 flex items-center justify-between gap-2">
                                <span class="rounded-full border border-gray-300 px-4 py-1 text-xs font-bold text-[#1A1A1A]">Rp {{ number_format($food->harga, 0, ',', '.') }}</span>
                                @auth
                                    <button type="button" @click="addToCart('{{ route('cart.add', $food) }}')" class="rounded-full bg-[#80B93F] px-4 py-1.5 text-xs font-semibold text-white transition hover:bg-[#6FA332]">Beli Sekarang</button>
                                @else
                                    <a href="{{ route('login') }}" class="rounded-full bg-[#80B93F] px-4 py-1.5 text-xs font-semibold text-white transition hover:bg-[#6FA332]">Beli Sekarang</a>
                                @endauth
                            </div>
                        </article>
                    @empty
                        <div class="col-span-full rounded-2xl bg-white px-6 py-10 text-center shadow-[0_10px_30px_rgba(0,0,0,0.06)]">
                            <p class="font-semibold text-[#1A1A1A]">Menu unggulan sedang disiapkan.</p>
                            <p class="mt-1 text-sm text-[#777777]">Jelajahi katalog untuk melihat hidangan yang tersedia.</p>
                            <a href="{{ route('menus.index') }}" class="mt-4 inline-flex rounded-full bg-[#80B93F] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#6FA332]">
                                Jelajahi Menu
                            </a>
                        </div>
                    @endforelse
                </div>
            </section>

            <section id="why-choose-us" class="relative z-10 bg-[#fbfbfb] py-20">
                <div class="mx-auto max-w-7xl px-5 sm:px-8">
                    <div class="mx-auto max-w-xl text-center">
                        <h2 class="text-3xl font-extrabold uppercase text-[#1A1A1A] sm:text-4xl">Why Choose Us?</h2>
                        <p class="mx-auto mt-3 max-w-lg text-sm leading-6 text-[#777777]">
                            Kenapa memilih kami? Karena kami menyajikan makanan sehat terbaik dengan pengiriman cepat.
                        </p>
                    </div>
                    <div class="mt-12 grid grid-cols-1 gap-8 md:grid-cols-3">
                        <article class="rounded-xl bg-white p-8 text-center shadow-[0_10px_30px_rgba(0,0,0,0.05)] transition hover:-translate-y-1">
                            <svg viewBox="0 0 48 48" class="mx-auto mb-4 h-12 w-12 text-[#80B93F]" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 26h34c0 9-7.6 15-17 15S7 35 7 26Z"/>
                                <path stroke-linecap="round" d="M13 21c-2-2 2-4 0-6m11 6c-2-2 2-4 0-6m11 6c-2-2 2-4 0-6"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 11c2-3 5-4 8-4"/>
                            </svg>
                            <h3 class="text-lg font-bold">Serve Healthy Food</h3>
                            <p class="mt-2 text-sm leading-6 text-[#777777]">Sajian makanan sehat, segar, dan bergizi setiap hari.</p>
                        </article>
                        <article class="rounded-xl bg-white p-8 text-center shadow-[0_10px_30px_rgba(0,0,0,0.05)] transition hover:-translate-y-1">
                            <svg viewBox="0 0 48 48" class="mx-auto mb-4 h-12 w-12 text-[#80B93F]" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 8h21l9 9v22H9V8Z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="m24 15 2.4 4.9 5.4.8-3.9 3.8.9 5.4-4.8-2.5-4.8 2.5.9-5.4-3.9-3.8 5.4-.8L24 15Z"/>
                            </svg>
                            <h3 class="text-lg font-bold">Best Quality</h3>
                            <p class="mt-2 text-sm leading-6 text-[#777777]">Bahan berkualitas premium yang diproses higienis.</p>
                        </article>
                        <article class="rounded-xl bg-white p-8 text-center shadow-[0_10px_30px_rgba(0,0,0,0.05)] transition hover:-translate-y-1">
                            <svg viewBox="0 0 48 48" class="mx-auto mb-4 h-12 w-12 text-[#80B93F]" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 14h25v21H4V14Zm25 8h8l7 8v5H29V22Z"/>
                                <circle cx="13" cy="37" r="4"/>
                                <circle cx="36" cy="37" r="4"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 8h16M6 4h13"/>
                            </svg>
                            <h3 class="text-lg font-bold">Fast Delivery</h3>
                            <p class="mt-2 text-sm leading-6 text-[#777777]">Pengantaran cepat langsung ke depan pintu rumahmu.</p>
                        </article>
                    </div>
                </div>
            </section>

            <section id="promo" class="relative z-10 mx-auto max-w-7xl px-5 py-14 sm:px-8">
                    <div class="flex flex-col gap-6 rounded-3xl bg-[#80B93F] px-6 py-8 text-white sm:flex-row sm:items-center sm:justify-between sm:px-10">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-[.2em] text-white/80">Promo Ngefood</p>
                            <h2 class="mt-1 text-2xl font-extrabold uppercase">Makan Enak, Lebih Hemat</h2>
                            <p class="mt-2 text-sm text-white/90">
                                {{ $activeVouchers->isNotEmpty() ? 'Salin kode promo dan gunakan di keranjang.' : 'Saat ini belum ada voucher aktif. Kunjungi kami lagi untuk promo terbaru.' }}
                            </p>
                        </div>
                        <div class="flex flex-wrap gap-3">
                            @foreach ($activeVouchers as $voucher)
                                <div x-data="{ copied: false }" class="rounded-xl border border-white/30 bg-white/10 px-4 py-3">
                                    <p class="text-xs font-medium text-white/80">{{ $voucher->nama }}</p>
                                    <button type="button"
                                            @click="navigator.clipboard?.writeText('{{ $voucher->code }}'); copied = true; notify('Kode voucher {{ $voucher->code }} disalin')"
                                            class="mt-1 font-mono text-sm font-bold"
                                            x-text="copied ? 'Tersalin!' : '{{ $voucher->code }}'">{{ $voucher->code }}</button>
                                </div>
                            @endforeach
                        </div>
                    </div>
            </section>

            <section id="special-menu" class="relative z-10 mx-auto max-w-7xl px-5 py-20 sm:px-8">
                <div class="mx-auto max-w-xl text-center">
                    <h2 class="text-3xl font-extrabold uppercase text-[#1A1A1A] sm:text-4xl">Menu Spesial</h2>
                    <p class="mt-3 text-sm leading-6 text-[#777777]">
                        Menu spesial pilihan pelanggan yang paling populer.
                    </p>
                </div>
                <div class="mt-24 grid grid-cols-1 gap-8 md:grid-cols-3">
                    @foreach ($specialMenus as $food)
                        @php $matchingMenu = $quickBuyMenus->firstWhere('nama', $food['name']); @endphp
                        <article class="group rounded-2xl bg-white p-6 pt-20 shadow-[0_10px_30px_rgba(0,0,0,0.06)] transition duration-300 hover:-translate-y-1 hover:shadow-[0_16px_38px_rgba(0,0,0,0.10)]">
                            <img src="https://images.unsplash.com/{{ $food['image'] }}?auto=format&amp;fit=crop&amp;w=520&amp;h=520&amp;q=85" alt="{{ $food['name'] }}" class="-mt-40 mx-auto mb-5 h-36 w-36 rounded-full border-4 border-[#80B93F] object-cover shadow-md transition duration-300 group-hover:scale-105" loading="lazy">
                            <h3 class="text-lg font-bold text-[#1A1A1A]">{{ $food['name'] }}</h3>
                            <div class="mt-2 flex items-center gap-1" aria-label="Rated 5 out of 5">
                                @for ($star = 0; $star < 5; $star++)
                                    <svg viewBox="0 0 20 20" class="h-4 w-4 text-[#F59E0B]" fill="currentColor" aria-hidden="true">
                                        <path d="m10 1.7 2.55 5.17 5.7.83-4.12 4.02.97 5.68L10 14.72l-5.1 2.68.97-5.68L1.75 7.7l5.7-.83L10 1.7Z"/>
                                    </svg>
                                @endfor
                                <span class="ml-1 text-xs text-[#777777]">(60 ulasan)</span>
                            </div>
                            <div class="mt-5 flex items-center justify-between">
                                <span class="text-xl font-bold text-[#80B93F]">Rp {{ number_format($matchingMenu?->harga ?? $food['price'], 0, ',', '.') }}</span>
                                @auth
                                    @if ($matchingMenu)
                                        <button type="button" @click="addToCart('{{ route('cart.add', $matchingMenu) }}')" aria-label="Tambah {{ $food['name'] }} ke keranjang" class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#80B93F] text-white transition hover:bg-[#6FA332]">
                                            <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 8h14l1 13H4L5 8Z"/>
                                                <path stroke-linecap="round" d="M9 9V6a3 3 0 0 1 6 0v3"/>
                                            </svg>
                                        </button>
                                    @else
                                        <a href="{{ route('menus.index', ['q' => $food['name']]) }}" aria-label="Cari menu {{ $food['name'] }}" class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#80B93F] text-white transition hover:bg-[#6FA332]">
                                            <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 8h14l1 13H4L5 8Z"/>
                                                <path stroke-linecap="round" d="M9 9V6a3 3 0 0 1 6 0v3"/>
                                            </svg>
                                        </a>
                                    @endif
                                @else
                                    <a href="{{ route('login') }}" aria-label="Masuk untuk memesan {{ $food['name'] }}" class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#80B93F] text-white transition hover:bg-[#6FA332]">
                                        <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 8h14l1 13H4L5 8Z"/>
                                            <path stroke-linecap="round" d="M9 9V6a3 3 0 0 1 6 0v3"/>
                                        </svg>
                                    </a>
                                @endauth
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        </main>

        <footer class="relative z-10 border-t border-gray-100 bg-white">
            <div class="mx-auto flex max-w-7xl flex-col gap-3 px-5 py-8 text-sm text-[#777777] sm:flex-row sm:items-center sm:justify-between sm:px-8">
                <a href="/" class="font-extrabold tracking-tight text-[#1A1A1A]">NGEFOOD</a>
                <p>Makanan segar untuk menemani harimu.</p>
                <p>&copy; {{ date('Y') }} Ngefood</p>
            </div>
        </footer>

        <div x-cloak x-show="toast" x-transition.opacity role="status" aria-live="polite"
             class="fixed bottom-6 left-1/2 z-[100] -translate-x-1/2 rounded-full bg-[#1A1A1A] px-5 py-3 text-sm font-medium text-white shadow-xl">
            <span x-text="toast"></span>
        </div>
    </body>
</html>
