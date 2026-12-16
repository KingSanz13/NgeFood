@php
    $menuPayloads = $menus->mapWithKeys(function ($menu) {
        return [
            $menu->id => [
                'id' => $menu->id,
                'nama' => $menu->nama,
                'kategori' => $menu->kategori,
                'deskripsi' => $menu->deskripsi ?: 'Hidangan istimewa yang disiapkan segar setiap pesanan.',
                'harga' => (int) $menu->harga,
                'harga_fmt' => number_format($menu->harga, 0, ',', '.'),
                'gambar' => $menu->gambar ? asset('storage/' . $menu->gambar) : null,
                'prep_time' => $menu->prep_time ?? 15,
                'badge' => $menu->badge,
                'rating' => $menu->average_rating,
                'reviews_count' => $menu->reviews_total,
                'sold' => $menu->sold_total,
                'cart_url' => route('cart.add', $menu),
                'reviews' => $menu->reviews->map(fn ($r) => [
                    'user' => $r->user?->name ?? 'Pelanggan',
                    'rating' => $r->rating,
                    'komentar' => $r->komentar,
                    'date' => $r->created_at->format('d M Y'),
                ])->values(),
            ],
        ];
    });
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="font-extrabold text-xl text-denim-900 leading-tight">Daftar Menu</h2>
                <p class="text-xs text-slate-500 mt-0.5">Pilih hidangan segar favoritmu dan pesan dalam hitungan detik</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('menus.index', array_filter(['kategori' => $kategori, 'q' => $cari, 'sort' => $sort !== 'terbaru' ? $sort : null, 'favorit' => $hanyaFavorit ? null : 1])) }}"
                   class="inline-flex items-center gap-1.5 rounded-full border px-3.5 py-1.5 text-xs font-bold transition {{ $hanyaFavorit ? 'border-rose-300 bg-rose-50 text-rose-700' : 'border-denim-200 bg-white text-denim-700 hover:bg-denim-50' }}">
                    <span>{{ $hanyaFavorit ? '❤️' : '🤍' }}</span>
                    <span>Favorit Saya</span>
                </a>
                <a href="{{ route('cart.index') }}"
                   class="hidden sm:inline-flex items-center gap-1.5 rounded-full bg-denim-700 px-4 py-1.5 text-xs font-bold text-white hover:bg-denim-800 transition">
                    <span>🛒</span>
                    <span>Keranjang ({{ $cartCount }})</span>
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8"
         x-data="{
            menus: @js($menuPayloads),
            selected: null,
            modalQty: 1,
            cartMessage: '',
            async addMenuToCart(url, quantity = 1) {
                this.cartMessage = '';
                try {
                    const response = await fetch(url, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                            'Accept': 'application/json',
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({ jumlah: quantity })
                    });
                    const data = await response.json();
                    if (!response.ok) throw new Error(data.message || 'Menu gagal ditambahkan ke keranjang.');
                    this.cartMessage = data.message;
                    window.dispatchEvent(new CustomEvent('ngefood-cart-updated'));
                    window.dispatchEvent(new CustomEvent('ngefood-open-cart'));
                    setTimeout(() => this.cartMessage = '', 3000);
                } catch (error) {
                    this.cartMessage = error.message || 'Menu gagal ditambahkan ke keranjang.';
                }
            },
            favorites: @js($favoriteIds),
            openDetail(id) {
                this.selected = this.menus[id] ?? null;
                this.modalQty = 1;
            },
            closeDetail() {
                this.selected = null;
            },
            isFav(id) {
                return this.favorites.includes(id);
            },
            async toggleFav(id, url) {
                try {
                    const res = await fetch(url, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                            'Accept': 'application/json'
                        }
                    });
                    if (!res.ok) return;
                    const data = await res.json();
                    if (data.favorited) {
                        if (!this.favorites.includes(id)) this.favorites.push(id);
                    } else {
                        this.favorites = this.favorites.filter(item => item !== id);
                    }
                } catch (e) {}
            }
         }"
         @keydown.escape.window="closeDetail()">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- ===== Banner geser otomatis (hanya tampil saat tidak sedang menyaring) ===== --}}
            @if ($banners->isNotEmpty() && !$kategori && $cari === '')
                <div x-data="{
                        aktif: 0,
                        total: {{ $banners->count() }},
                        timer: null,
                        mulai() { if (this.total > 1) this.timer = setInterval(() => { this.aktif = (this.aktif + 1) % this.total }, 4500) },
                        henti() { clearInterval(this.timer) },
                        prev() { this.aktif = (this.aktif - 1 + this.total) % this.total },
                        next() { this.aktif = (this.aktif + 1) % this.total }
                     }"
                     x-init="mulai()" @mouseenter="henti()" @mouseleave="mulai()"
                     class="relative mb-8 overflow-hidden rounded-3xl shadow-card">

                    <div class="flex transition-transform duration-500 ease-out"
                         :style="'transform: translateX(-' + (aktif * 100) + '%)'">
                        @foreach ($banners as $banner)
                            <div class="relative h-56 w-full shrink-0 sm:h-72">
                                <img src="{{ asset('storage/' . $banner->gambar) }}" alt="{{ $banner->nama }}"
                                     class="h-full w-full object-cover">
                                <div class="absolute inset-0 bg-gradient-to-r from-denim-950/90 via-denim-900/60 to-transparent"></div>
                                <div class="absolute inset-y-0 left-0 flex max-w-[78%] sm:max-w-[60%] flex-col justify-center gap-1.5 p-6 sm:p-10 text-white">
                                    <span class="inline-flex w-fit items-center rounded-full bg-amber-400/20 px-3 py-0.5 text-xs font-bold text-amber-300 border border-amber-300/30">
                                        Menu Spesial
                                    </span>
                                    <h3 class="text-2xl font-extrabold sm:text-4xl tracking-tight">{{ $banner->nama }}</h3>
                                    <p class="text-base sm:text-xl font-bold text-amber-300">Rp {{ number_format($banner->harga, 0, ',', '.') }}</p>
                                    <form action="{{ route('cart.add', $banner) }}" method="POST" class="mt-2">
                                        @csrf
                                        <button type="submit"
                                                class="inline-flex items-center gap-2 rounded-full bg-white px-5 py-2.5 text-sm font-bold text-denim-900 shadow-md hover:bg-amber-300 transition">
                                            Pesan Sekarang &rarr;
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    @if ($banners->count() > 1)
                        <button type="button" @click="prev()" aria-label="Banner sebelumnya"
                                class="hidden sm:flex absolute left-3 top-1/2 -translate-y-1/2 h-9 w-9 items-center justify-center rounded-full bg-black/30 text-white backdrop-blur-sm hover:bg-black/50 transition">
                            &lsaquo;
                        </button>
                        <button type="button" @click="next()" aria-label="Banner berikutnya"
                                class="hidden sm:flex absolute right-3 top-1/2 -translate-y-1/2 h-9 w-9 items-center justify-center rounded-full bg-black/30 text-white backdrop-blur-sm hover:bg-black/50 transition">
                            &rsaquo;
                        </button>
                    @endif

                    <div class="absolute bottom-3.5 left-0 right-0 flex justify-center gap-2">
                        @foreach ($banners as $i => $banner)
                            <button type="button" @click="aktif = {{ $i }}" aria-label="Banner {{ $i + 1 }}"
                                    :class="aktif === {{ $i }} ? 'w-6 bg-white' : 'w-2 bg-white/45'"
                                    class="h-2 rounded-full transition-all duration-300"></button>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- ===== Pencarian & Sorting ===== --}}
            <div class="mb-6 rounded-2xl border border-denim-100 bg-white p-4 shadow-soft">
                <form action="{{ route('menus.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
                    @if ($kategori)
                        <input type="hidden" name="kategori" value="{{ $kategori }}">
                    @endif
                    @if ($hanyaFavorit)
                        <input type="hidden" name="favorit" value="1">
                    @endif

                    <div class="relative flex-1">
                        <svg class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                        </svg>
                        <input type="text" name="q" value="{{ $cari }}" placeholder="Cari nama menu atau deskripsi..."
                               class="w-full rounded-xl border-denim-200 bg-slate-50/70 pl-10 pr-4 py-2.5 text-sm focus:bg-white focus:border-denim-500 focus:ring-denim-500">
                    </div>

                    <div class="flex gap-2">
                        <select name="sort" onchange="this.form.submit()" aria-label="Urutkan menu"
                                class="rounded-xl border-denim-200 bg-slate-50/70 py-2.5 pl-3.5 pr-8 text-sm font-medium text-denim-800 focus:border-denim-500 focus:ring-denim-500">
                            <option value="terbaru" @selected($sort === 'terbaru')>Terbaru</option>
                            <option value="terlaris" @selected($sort === 'terlaris')>Paling Laris</option>
                            <option value="rating" @selected($sort === 'rating')>Rating Tertinggi</option>
                            <option value="termurah" @selected($sort === 'termurah')>Harga Termurah</option>
                            <option value="termahal" @selected($sort === 'termahal')>Harga Termahal</option>
                        </select>

                        <button type="submit"
                                class="rounded-xl bg-denim-700 px-5 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-denim-800 transition">
                            Cari
                        </button>
                    </div>
                </form>
            </div>

            {{-- ===== Kategori ===== --}}
            <div class="mb-3 flex items-center justify-between">
                <h3 class="text-lg font-extrabold text-denim-900">Kategori Pilihan</h3>
                @if ($kategori || $cari !== '' || $hanyaFavorit)
                    <a href="{{ route('menus.index') }}" class="text-xs font-bold text-denim-700 hover:underline">Hapus filter</a>
                @endif
            </div>

            <div class="no-scrollbar mb-8 flex gap-2 overflow-x-auto pb-2">
                <a href="{{ route('menus.index', array_filter(['q' => $cari, 'sort' => $sort !== 'terbaru' ? $sort : null, 'favorit' => $hanyaFavorit ? 1 : null])) }}"
                   @class([
                       'shrink-0 rounded-full px-5 py-2.5 text-xs font-semibold transition',
                       'bg-[#80B93F] text-white shadow-sm' => !$kategori,
                       'border border-[#80B93F]/20 bg-white text-[#777777] hover:border-[#80B93F] hover:text-[#1A1A1A]' => $kategori,
                   ])>
                    Semua
                </a>

                @foreach ($daftarKategori as $nama)
                    <a href="{{ route('menus.index', array_filter(['kategori' => $nama, 'q' => $cari, 'sort' => $sort !== 'terbaru' ? $sort : null, 'favorit' => $hanyaFavorit ? 1 : null])) }}"
                       @class([
                           'shrink-0 rounded-full px-5 py-2.5 text-xs font-semibold transition',
                           'bg-[#80B93F] text-white shadow-sm' => $kategori === $nama,
                           'border border-[#80B93F]/20 bg-white text-[#777777] hover:border-[#80B93F] hover:text-[#1A1A1A]' => $kategori !== $nama,
                       ])>
                        {{ $nama }}
                    </a>
                @endforeach
            </div>

            {{-- ===== Daftar menu ===== --}}
            <div x-show="cartMessage" x-cloak x-text="cartMessage" role="status" aria-live="polite"
                 class="mb-5 rounded-2xl border border-[#80B93F]/20 bg-white px-4 py-3 text-sm font-semibold text-[#527C28] shadow-soft"></div>
            <div class="mt-24 grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($menus as $menu)
                    <article class="group flex flex-col overflow-visible rounded-2xl bg-white px-6 pb-6 pt-0 shadow-[0_10px_30px_rgba(0,0,0,0.06)] transition duration-300 hover:-translate-y-1 hover:shadow-card">
                        <div class="relative mx-auto -mt-16 h-32 w-32 cursor-pointer overflow-hidden rounded-full border-4 border-[#80B93F] bg-[#F8FAF5] shadow-md" @click="openDetail({{ $menu->id }})">
                            @if ($menu->gambar)
                                <img src="{{ asset('storage/' . $menu->gambar) }}" alt="{{ $menu->nama }}"
                                     class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                            @else
                                <x-menu-artwork :kategori="$menu->kategori" :nama="$menu->nama"
                                                class="h-full w-full transition duration-500 group-hover:scale-105" />
                            @endif

                            <button type="button"
                                    @click.stop="toggleFav({{ $menu->id }}, '{{ route('favorites.toggle', $menu) }}')"
                                    aria-label="Simpan favorit"
                                    class="absolute right-1 top-1 flex h-8 w-8 items-center justify-center rounded-full bg-white/95 shadow-sm hover:scale-110 transition">
                                <span x-text="isFav({{ $menu->id }}) ? '❤️' : '🤍'" class="text-base leading-none">
                                    {{ in_array($menu->id, $favoriteIds, true) ? '❤️' : '🤍' }}
                                </span>
                            </button>
                        </div>

                        <div class="flex flex-1 flex-col pt-4 text-center">
                            <div class="mb-2 flex flex-wrap justify-center gap-1.5">
                                <span class="rounded-full bg-[#F8FAF5] px-2.5 py-1 text-[10px] font-semibold text-[#527C28]">{{ $menu->kategori }}</span>
                                @if ($menu->badge)
                                    <span class="rounded-full bg-amber-100 px-2.5 py-1 text-[10px] font-bold text-amber-800">{{ $menu->badge }}</span>
                                @endif
                                <span class="rounded-full bg-[#F8FAF5] px-2.5 py-1 text-[10px] font-medium text-[#777777]">⏱ {{ $menu->prep_time ?? 15 }} mnt</span>
                            </div>
                            <div class="flex items-start justify-between gap-2">
                                <h3 class="w-full cursor-pointer text-base font-semibold leading-snug text-[#1A1A1A] hover:text-[#6FA332]"
                                    @click="openDetail({{ $menu->id }})">
                                    {{ $menu->nama }}
                                </h3>
                                @if ($menu->average_rating)
                                    <span class="inline-flex shrink-0 items-center gap-1 rounded-full bg-amber-50 px-2 py-0.5 text-xs font-bold text-amber-700 border border-amber-200">
                                        ★ {{ number_format($menu->average_rating, 1) }}
                                    </span>
                                @endif
                            </div>

                            <p class="mt-2 line-clamp-2 min-h-10 flex-1 text-xs leading-5 text-[#777777]">
                                {{ $menu->deskripsi ?: 'Disiapkan segar dengan bahan pilihan berkualitas.' }}
                            </p>

                            <div class="mt-3 flex items-center justify-center gap-3 text-xs text-[#777777]">
                                @if ($menu->sold_total > 0)
                                    <span>🔥 Terjual {{ $menu->sold_total }}</span>
                                @endif
                                @if ($menu->reviews_total > 0)
                                    <span>💬 {{ $menu->reviews_total }} ulasan</span>
                                @endif
                            </div>

                            <div class="mt-4 flex items-center justify-between gap-3 border-t border-[#80B93F]/10 pt-4">
                                <div class="text-left">
                                    <p class="text-[11px] text-[#777777]">Harga</p>
                                    <p class="text-base font-bold text-[#80B93F]">Rp {{ number_format($menu->harga, 0, ',', '.') }}</p>
                                </div>

                                <div class="flex items-center gap-2">
                                    <button type="button" @click="openDetail({{ $menu->id }})"
                                            class="rounded-xl border border-denim-200 bg-denim-50 px-3 py-2 text-xs font-bold text-denim-700 hover:bg-denim-100 transition">
                                        Detail
                                    </button>
                                    <button type="button" @click="addMenuToCart('{{ route('cart.add', $menu) }}')"
                                                class="rounded-full bg-[#80B93F] px-4 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-[#6FA332]">
                                            + Tambah ke Keranjang
                                    </button>
                                </div>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full rounded-3xl border border-denim-100 bg-white p-12 text-center shadow-soft">
                        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-denim-50 text-3xl mb-4">🍽️</div>
                        <p class="text-base font-bold text-denim-900">
                            @if ($kategori || $cari !== '' || $hanyaFavorit)
                                Menu tidak ditemukan.
                            @else
                                Belum ada menu yang tersedia.
                            @endif
                        </p>
                        @if ($kategori || $cari !== '' || $hanyaFavorit)
                            <p class="mt-1 text-sm text-slate-500">Coba kata kunci lain atau hapus filter yang aktif.</p>
                            <a href="{{ route('menus.index') }}"
                               class="mt-4 inline-flex items-center rounded-full bg-denim-700 px-5 py-2 text-xs font-bold text-white hover:bg-denim-800 transition">
                                Tampilkan semua menu
                            </a>
                        @endif
                    </div>
                @endforelse
            </div>
        </div>

        {{-- ===== Quick View Modal ===== --}}
        <div x-show="selected !== null" x-cloak
             class="fixed inset-0 z-50 flex items-end sm:items-center justify-center bg-denim-950/60 p-0 sm:p-4 backdrop-blur-sm"
             @click.self="closeDetail()">
            <div x-show="selected !== null"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 translate-y-6 sm:scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 class="w-full max-w-xl overflow-hidden rounded-t-3xl sm:rounded-3xl bg-white shadow-2xl max-h-[90vh] flex flex-col">

                <template x-if="selected">
                    <div class="flex flex-col overflow-y-auto">
                        <div class="relative h-56 sm:h-64 bg-denim-800 shrink-0">
                            <template x-if="selected.gambar">
                                <img :src="selected.gambar" :alt="selected.nama" class="h-full w-full object-cover">
                            </template>
                            <template x-if="!selected.gambar">
                                <div class="flex h-full w-full flex-col items-center justify-center bg-gradient-to-br from-denim-700 to-slate-900 text-white">
                                    <span class="text-5xl mb-2">🍽️</span>
                                    <span class="text-xs font-semibold uppercase tracking-widest text-denim-200" x-text="selected.kategori"></span>
                                </div>
                            </template>

                            <button type="button" @click="closeDetail()"
                                    class="absolute right-4 top-4 flex h-9 w-9 items-center justify-center rounded-full bg-white/90 text-denim-900 shadow hover:bg-white">
                                ✕
                            </button>
                        </div>

                        <div class="p-6 space-y-5">
                            <div>
                                <div class="flex flex-wrap items-center gap-2 mb-2">
                                    <span class="rounded-full bg-denim-50 px-3 py-0.5 text-xs font-bold text-denim-700" x-text="selected.kategori"></span>
                                    <span class="rounded-full bg-slate-100 px-3 py-0.5 text-xs font-semibold text-slate-600">
                                        ⏱ <span x-text="selected.prep_time"></span> menit
                                    </span>
                                    <template x-if="selected.rating">
                                        <span class="rounded-full bg-amber-50 px-3 py-0.5 text-xs font-bold text-amber-700">
                                            ★ <span x-text="selected.rating"></span> (<span x-text="selected.reviews_count"></span>)
                                        </span>
                                    </template>
                                </div>

                                <h3 class="text-2xl font-extrabold text-denim-900" x-text="selected.nama"></h3>
                                <p class="mt-2 text-sm leading-relaxed text-slate-600" x-text="selected.deskripsi"></p>
                            </div>

                            {{-- Reviews --}}
                            <template x-if="selected.reviews && selected.reviews.length > 0">
                                <div class="rounded-2xl border border-denim-100 bg-denim-50/50 p-4 space-y-3">
                                    <h4 class="text-xs font-bold uppercase tracking-wider text-denim-700">Ulasan Pembeli</h4>
                                    <template x-for="(rev, idx) in selected.reviews" :key="idx">
                                        <div class="border-b border-denim-100 pb-2.5 last:border-b-0 last:pb-0 text-xs">
                                            <div class="flex items-center justify-between">
                                                <span class="font-bold text-denim-900" x-text="rev.user"></span>
                                                <span class="font-bold text-amber-600">★ <span x-text="rev.rating"></span>/5</span>
                                            </div>
                                            <p class="mt-1 text-slate-600" x-text="rev.komentar || 'Sangat enak!'"></p>
                                        </div>
                                    </template>
                                </div>
                            </template>

                            {{-- Add with qty --}}
                            <form :action="selected.cart_url" method="POST" @submit.prevent="addMenuToCart(selected.cart_url, modalQty)" class="flex flex-wrap items-center justify-between gap-4 border-t border-denim-100 pt-4">
                                <div>
                                    <p class="text-xs text-slate-400">Harga satuan</p>
                                    <p class="text-xl font-extrabold text-denim-900">Rp <span x-text="selected.harga_fmt"></span></p>
                                </div>

                                <div class="flex items-center gap-3">
                                    <div class="flex items-center rounded-xl border border-denim-200 bg-slate-50">
                                        <button type="button" @click="if (modalQty > 1) modalQty--" class="px-3 py-2 text-sm font-bold text-denim-700 hover:bg-denim-100 rounded-l-xl">-</button>
                                        <input type="number" name="jumlah" x-model="modalQty" min="1" max="99" class="w-12 border-0 bg-transparent text-center text-sm font-bold focus:ring-0">
                                        <button type="button" @click="if (modalQty < 99) modalQty++" class="px-3 py-2 text-sm font-bold text-denim-700 hover:bg-denim-100 rounded-r-xl">+</button>
                                    </div>
                                    <button type="submit" class="rounded-xl bg-denim-700 px-5 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-denim-800 transition">
                                        Tambah ke Keranjang
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        {{-- ===== Floating Sticky Cart Summary Bar ===== --}}
        @if ($cartCount > 0)
            <div class="fixed inset-x-4 bottom-20 sm:bottom-6 z-30 mx-auto max-w-xl">
                <a href="{{ route('cart.index') }}"
                   @click.prevent="window.dispatchEvent(new CustomEvent('ngefood-open-cart'))"
                   class="flex items-center justify-between gap-4 rounded-2xl bg-denim-900 px-5 py-3.5 text-white shadow-2xl ring-1 ring-white/15 hover:bg-denim-800 transition">
                    <div class="flex items-center gap-3">
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-amber-400 text-sm font-extrabold text-denim-950">
                            {{ $cartCount }}
                        </span>
                        <div>
                            <p class="text-xs text-denim-200">Total di keranjang</p>
                            <p class="text-sm font-extrabold">Rp {{ number_format($cartSubtotal, 0, ',', '.') }}</p>
                        </div>
                    </div>
                    <span class="inline-flex items-center gap-1.5 rounded-xl bg-white/15 px-4 py-2 text-xs font-bold">
                        Lihat Keranjang &rarr;
                    </span>
                </a>
            </div>
        @endif
    </div>
</x-app-layout>
