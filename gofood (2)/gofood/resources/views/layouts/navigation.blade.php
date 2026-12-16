@php
    // Jumlah total item di keranjang (untuk angka kecil di ikon Keranjang)
    $jumlahKeranjang = array_sum(session('cart', []));
    $user = Auth::user();
    $isAdmin = $user->role === 'admin';

    $inisial = collect(explode(' ', trim($user->name)))
        ->filter()
        ->take(2)
        ->map(fn ($part) => strtoupper(mb_substr($part, 0, 1)))
        ->implode('') ?: 'U';

    $ikon = [
        'beranda' => 'M2.25 12l8.954-8.955a1.126 1.126 0 011.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25',
        'menu' => 'M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z',
        'keranjang' => 'M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z',
        'pesanan' => 'M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25zM6.75 12h.008v.008H6.75V12zm0 3h.008v.008H6.75V15zm0 3h.008v.008H6.75V18z',
        'akun' => 'M17.982 18.725A7.488 7.488 0 0012 15.75a7.488 7.488 0 00-5.982 2.975m11.963 0a9 9 0 10-11.963 0m11.963 0A8.966 8.966 0 0112 21a8.966 8.966 0 01-5.982-2.275M15 9.75a3 3 0 11-6 0 3 3 0 016 0z',
    ];
@endphp

<nav x-data="{
        cartOpen: false,
        cartLoading: false,
        cartError: '',
        cartToast: '',
        voucherCode: '',
        cart: { items: [], count: {{ $jumlahKeranjang }}, subtotal: 0, discount: 0, total: 0, voucher: null, available_vouchers: [], has_unavailable: false, checkout_url: '{{ route('cart.index') }}' },
        money(value) { return new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 }).format(value || 0); },
        async refreshCart() {
            this.cartLoading = true;
            this.cartError = '';
            try {
                const response = await fetch('{{ route('cart.summary') }}', { headers: { Accept: 'application/json' } });
                const data = await response.json();
                if (!response.ok) throw new Error(data.message || 'Gagal memuat data.');
                this.cart = data;
            } catch (error) {
                this.cartError = error.message || 'Gagal memuat data.';
            } finally {
                this.cartLoading = false;
            }
        },
        async openCart() {
            this.cartOpen = true;
            await this.refreshCart();
        },
        async updateItem(item, quantity) {
            if (quantity < 1) return this.removeItem(item);
            await this.cartRequest(item.update_url, 'PATCH', { jumlah: quantity });
        },
        async removeItem(item) {
            await this.cartRequest(item.remove_url, 'DELETE');
        },
        async cartRequest(url, method, body = null) {
            this.cartError = '';
            try {
                const response = await fetch(url, {
                    method,
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                        'Accept': 'application/json',
                        ...(body ? { 'Content-Type': 'application/json' } : {})
                    },
                    ...(body ? { body: JSON.stringify(body) } : {})
                });
                const data = await response.json();
                if (!response.ok) throw new Error(data.message || 'Perubahan keranjang gagal.');
                this.cartToast = data.message || 'Data diperbarui.';
                await this.refreshCart();
                setTimeout(() => this.cartToast = '', 2400);
            } catch (error) {
                this.cartError = error.message || 'Perubahan keranjang gagal.';
            }
        },
        async applyVoucher() {
            this.cartError = '';
            try {
                const response = await fetch('{{ route('cart.voucher.apply') }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ code: this.voucherCode })
                });
                const data = await response.json();
                if (!response.ok) throw new Error(data.message || 'Voucher tidak dapat digunakan.');
                this.cartToast = data.message;
                await this.refreshCart();
            } catch (error) {
                this.cartError = error.message || 'Voucher tidak dapat digunakan.';
            }
        },
        async removeVoucher() {
            await this.cartRequest('{{ route('cart.voucher.remove') }}', 'DELETE');
        }
    }"
    x-init="@unless ($isAdmin) refreshCart() @endunless"
    @keydown.escape.window="cartOpen = false"
    @ngefood-cart-updated.window="refreshCart()"
    @ngefood-open-cart.window="openCart()"
    class="sticky top-0 z-40 border-b border-[#80B93F]/15 bg-white/95 backdrop-blur no-print">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <!-- Logo -->
                <div class="shrink-0 flex items-center gap-2.5">
                    <a href="{{ $isAdmin ? route('admin.dashboard') : route('dashboard') }}" class="flex items-center gap-2.5 group">
                        <x-application-logo class="block h-9 w-9 fill-current text-denim-800 transition-transform duration-200 group-hover:scale-105" />
                        <span class="text-lg font-extrabold tracking-tight text-[#1A1A1A]">Ngefood</span>
                    </a>
                    @if ($isAdmin)
                        <span class="hidden sm:inline-flex items-center rounded-full bg-amber-100 px-2.5 py-0.5 text-[11px] font-bold uppercase tracking-wide text-amber-800">
                            ADMIN
                        </span>
                    @endif
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex h-16">
                    @if ($isAdmin)
                        <x-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">
                            {{ __('Beranda') }}
                        </x-nav-link>

                        <x-nav-link :href="route('admin.menus.index')" :active="request()->routeIs('admin.menus.*')">
                            {{ __('Kelola Menu') }}
                        </x-nav-link>

                        <x-nav-link :href="route('admin.orders.index')" :active="request()->routeIs('admin.orders.*')">
                            {{ __('Pesanan Masuk') }}
                        </x-nav-link>

                        <x-nav-link :href="route('admin.vouchers.index')" :active="request()->routeIs('admin.vouchers.*')">
                            {{ __('Promo Voucher') }}
                        </x-nav-link>
                    @else
                        <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                            {{ __('Beranda') }}
                        </x-nav-link>

                        <x-nav-link :href="route('menus.index')" :active="request()->routeIs('menus.index')">
                            {{ __('Menu') }}
                        </x-nav-link>

                        <x-nav-link :href="url('/#promo')" :active="request()->routeIs('welcome')">
                            {{ __('Promo Voucher') }}
                        </x-nav-link>

                        <x-nav-link :href="route('orders.index')" :active="request()->routeIs('orders.*')">
                            {{ __('Pesanan Saya') }}
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <!-- Mobile quick cart / action pill -->
            <div class="flex items-center gap-2 sm:hidden">
                @unless ($isAdmin)
                    <a href="{{ route('cart.index') }}" @click.prevent="openCart()"
                       class="relative inline-flex items-center gap-1.5 rounded-full bg-denim-50 px-3 py-1.5 text-xs font-semibold text-denim-800 border border-denim-200">
                        <svg class="h-4 w-4 text-denim-700" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $ikon['keranjang'] }}" />
                        </svg>
                        <span x-text="cart.count">{{ $jumlahKeranjang }}</span>
                    </a>
                @endunless
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6 sm:gap-3">
                @unless ($isAdmin)
                    <a href="{{ route('menus.index') }}"
                       class="hidden md:inline-flex items-center gap-1.5 rounded-full bg-denim-700 px-4 py-2 text-xs font-semibold text-white shadow-sm hover:bg-denim-800 transition">
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                        </svg>
                        Pesan Sekarang
                    </a>
                    <a href="{{ route('cart.index') }}" @click.prevent="openCart()"
                       class="relative inline-flex h-10 w-10 items-center justify-center rounded-full border border-[#80B93F]/20 text-denim-700 transition hover:bg-leaf-50"
                       aria-label="Buka keranjang belanja">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 8h14l1 13H4L5 8Z"/>
                            <path stroke-linecap="round" d="M9 9V6a3 3 0 0 1 6 0v3"/>
                        </svg>
                        <span x-show="cart.count > 0" x-cloak x-text="cart.count > 99 ? '99+' : cart.count"
                              class="absolute -right-1 -top-1 inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-[#80B93F] px-1 text-[10px] font-bold text-white"></span>
                    </a>
                @endunless

                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center gap-2.5 rounded-full border border-denim-100 bg-white px-2.5 py-1.5 text-sm font-medium text-denim-800 shadow-sm hover:bg-denim-50 focus:outline-none transition duration-150">
                            <span class="flex h-7 w-7 items-center justify-center rounded-full bg-gradient-to-br from-denim-600 to-denim-800 text-xs font-bold text-white">
                                {{ $inisial }}
                            </span>
                            <span class="max-w-[120px] truncate font-semibold">{{ $user->name }}</span>

                            <svg class="fill-current h-4 w-4 text-denim-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="border-b border-denim-100 px-4 py-2.5">
                            <p class="text-xs font-semibold text-denim-900 truncate">{{ $user->name }}</p>
                            <p class="text-[11px] text-slate-500 truncate">{{ $user->email }}</p>
                        </div>

                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profil Akun') }}
                        </x-dropdown-link>

                        @if ($isAdmin)
                            <x-dropdown-link :href="url('/')">
                                Tampilan Pelanggan
                            </x-dropdown-link>
                            <x-dropdown-link :href="route('admin.dashboard')">
                                Dashboard Admin
                            </x-dropdown-link>
                            <x-dropdown-link :href="route('admin.menus.create')">
                                + Tambah Menu
                            </x-dropdown-link>
                        @else
                            <x-dropdown-link :href="url('/')">
                                Tampilan Pelanggan
                            </x-dropdown-link>
                        @endif

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>
        </div>
    </div>

    <!-- Bilah menu bawah (hanya tampil di HP) -->
    <div class="fixed inset-x-0 bottom-0 z-40 border-t border-denim-100 bg-white/95 backdrop-blur-md shadow-[0_-4px_20px_rgba(17,25,42,0.06)] sm:hidden"
         style="padding-bottom: env(safe-area-inset-bottom)">
        <div class="flex" role="navigation" aria-label="Menu utama">
            @if ($isAdmin)
                <x-bottom-nav-item :href="route('admin.dashboard')" label="Beranda" :icon="$ikon['beranda']"
                                   :active="request()->routeIs('admin.dashboard')" />
                <x-bottom-nav-item :href="route('admin.menus.index')" label="Menu" :icon="$ikon['menu']"
                                   :active="request()->routeIs('admin.menus.*')" />
                <x-bottom-nav-item :href="route('admin.orders.index')" label="Pesanan" :icon="$ikon['pesanan']"
                                   :active="request()->routeIs('admin.orders.*')" />
            @else
                <x-bottom-nav-item :href="route('dashboard')" label="Beranda" :icon="$ikon['beranda']"
                                   :active="request()->routeIs('dashboard')" />
                <x-bottom-nav-item :href="route('menus.index')" label="Menu" :icon="$ikon['menu']"
                                   :active="request()->routeIs('menus.index')" />
                <x-bottom-nav-item :href="route('cart.index')" label="Keranjang" :icon="$ikon['keranjang']"
                                   :active="request()->routeIs('cart.index')" :badge="$jumlahKeranjang" />
                <x-bottom-nav-item :href="route('orders.index')" label="Pesanan" :icon="$ikon['pesanan']"
                                   :active="request()->routeIs('orders.*')" />
            @endif

            <x-bottom-nav-item :href="route('profile.edit')" label="Akun" :icon="$ikon['akun']"
                               :active="request()->routeIs('profile.*')" />
        </div>
    </div>

    @unless ($isAdmin)
    <div x-cloak x-show="cartOpen" class="fixed inset-0 z-[80]" role="dialog" aria-modal="true" aria-labelledby="cart-drawer-title">
        <button type="button" class="absolute inset-0 h-full w-full bg-slate-950/40 backdrop-blur-[2px]" @click="cartOpen = false" aria-label="Tutup keranjang"></button>
        <aside x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
               x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full"
               class="absolute inset-y-0 right-0 flex w-full max-w-md flex-col bg-white shadow-2xl">
            <header class="flex items-center justify-between border-b border-[#80B93F]/15 px-5 py-5">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-[.18em] text-[#80B93F]">Ngefood</p>
                    <h2 id="cart-drawer-title" class="text-xl font-bold text-[#1A1A1A]">Keranjang Belanja</h2>
                </div>
                <button type="button" @click="cartOpen = false" class="grid h-10 w-10 place-items-center rounded-full bg-[#F8FAF5] text-slate-600 transition hover:text-[#1A1A1A]" aria-label="Tutup keranjang">
                    <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" d="m6 6 12 12M18 6 6 18"/></svg>
                </button>
            </header>

            <div class="flex-1 overflow-y-auto px-5 py-4">
                <div x-show="cartError" x-text="cartError" role="alert" class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700"></div>
                <div x-show="cartLoading && cart.items.length === 0" class="py-12 text-center text-sm text-[#777777]">Memuat keranjang...</div>
                <template x-if="!cartLoading && cart.items.length === 0">
                    <div class="py-14 text-center">
                        <div class="mx-auto grid h-16 w-16 place-items-center rounded-full bg-[#F8FAF5] text-[#80B93F]">
                            <svg viewBox="0 0 24 24" class="h-8 w-8" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 8h14l1 13H4L5 8Zm4 1V6a3 3 0 0 1 6 0v3"/></svg>
                        </div>
                        <p class="mt-4 font-semibold text-[#1A1A1A]">Keranjang masih kosong</p>
                        <p class="mt-1 text-sm text-[#777777]">Pilih menu sehat favoritmu.</p>
                        <a href="{{ route('menus.index') }}" class="mt-5 inline-flex rounded-full bg-[#80B93F] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#6FA332]">Jelajahi Menu</a>
                    </div>
                </template>
                <div class="space-y-4">
                    <template x-for="item in cart.items" :key="item.id">
                        <article class="flex gap-3 border-b border-slate-100 pb-4">
                            <img :src="item.image || 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=120&h=120&q=75'"
                                 :alt="item.name" class="h-20 w-20 shrink-0 rounded-full border-2 border-[#80B93F] object-cover">
                            <div class="min-w-0 flex-1">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="min-w-0">
                                        <h3 x-text="item.name" class="truncate text-sm font-semibold text-[#1A1A1A]"></h3>
                                        <p x-text="'Rp ' + money(item.price)" class="mt-1 text-xs text-[#777777]"></p>
                                    </div>
                                    <button type="button" @click="removeItem(item)" class="text-xs font-medium text-rose-600 hover:text-rose-700">Hapus</button>
                                </div>
                                <p x-show="!item.available" class="mt-1 text-xs font-medium text-amber-700">Menu sedang tidak tersedia</p>
                                <div class="mt-2 flex items-center justify-between">
                                    <div class="inline-flex items-center rounded-full border border-[#80B93F]/20 bg-[#F8FAF5]">
                                        <button type="button" @click="updateItem(item, item.quantity - 1)" class="grid h-8 w-8 place-items-center text-[#527C28]" aria-label="Kurangi jumlah">−</button>
                                        <span x-text="item.quantity" class="min-w-7 text-center text-xs font-semibold"></span>
                                        <button type="button" @click="updateItem(item, Math.min(99, item.quantity + 1))" class="grid h-8 w-8 place-items-center text-[#527C28]" aria-label="Tambah jumlah">+</button>
                                    </div>
                                    <span x-text="'Rp ' + money(item.subtotal)" class="text-sm font-bold text-[#1A1A1A]"></span>
                                </div>
                            </div>
                        </article>
                    </template>
                </div>

                <div x-show="cart.items.length > 0" class="mt-5 rounded-2xl bg-[#F8FAF5] p-4">
                    <template x-if="cart.voucher">
                        <div class="mb-3 flex items-center justify-between">
                            <div>
                                <p class="text-xs font-semibold text-[#1A1A1A]" x-text="'Voucher ' + cart.voucher.code"></p>
                                <p class="text-[11px] text-[#777777]" x-text="cart.voucher.name"></p>
                            </div>
                            <button type="button" @click="removeVoucher()" class="text-xs font-semibold text-rose-600">Lepas</button>
                        </div>
                    </template>
                    <form x-show="!cart.voucher" @submit.prevent="applyVoucher()" class="flex gap-2">
                        <input x-model="voucherCode" type="text" maxlength="40" placeholder="Kode voucher"
                               class="min-w-0 flex-1 rounded-xl border-[#D6E2CB] bg-white px-3 py-2 text-sm uppercase focus:border-[#80B93F] focus:ring-[#80B93F]">
                        <button type="submit" class="rounded-xl bg-[#1A1A1A] px-4 py-2 text-xs font-semibold text-white transition hover:bg-black">Pakai</button>
                    </form>
                    <div x-show="!cart.voucher && cart.available_vouchers.length" class="mt-3 flex flex-wrap gap-2">
                        <template x-for="voucher in cart.available_vouchers.slice(0, 3)" :key="voucher.code">
                            <button type="button" @click="voucherCode = voucher.code; applyVoucher()" class="rounded-full border border-[#80B93F]/30 bg-white px-3 py-1 text-[10px] font-semibold text-[#527C28]" x-text="voucher.code"></button>
                        </template>
                    </div>
                </div>
            </div>

            <footer x-show="cart.items.length > 0" class="border-t border-slate-100 bg-white px-5 pb-6 pt-4">
                <div x-show="cart.has_unavailable" class="mb-3 rounded-xl bg-amber-50 px-3 py-2 text-xs text-amber-800">Hapus menu yang tidak tersedia sebelum checkout.</div>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between text-[#777777]"><span>Subtotal</span><span x-text="'Rp ' + money(cart.subtotal)"></span></div>
                    <div class="flex justify-between text-[#777777]"><span>Ongkir</span><span class="font-medium text-[#80B93F]">Gratis</span></div>
                    <div x-show="cart.discount > 0" class="flex justify-between text-[#527C28]"><span>Diskon voucher</span><span x-text="'− Rp ' + money(cart.discount)"></span></div>
                    <div class="flex justify-between border-t border-slate-100 pt-3 text-base font-bold text-[#1A1A1A]"><span>Total Pembayaran</span><span x-text="'Rp ' + money(cart.total)"></span></div>
                </div>
                <a :href="cart.checkout_url" class="mt-4 flex w-full items-center justify-center rounded-full bg-[#80B93F] px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-[#6FA332]">
                    Checkout Sekarang
                </a>
                <p x-show="cartToast" x-text="cartToast" class="mt-2 text-center text-xs font-medium text-[#527C28]" role="status"></p>
            </footer>
        </aside>
    </div>
    @endunless
</nav>
