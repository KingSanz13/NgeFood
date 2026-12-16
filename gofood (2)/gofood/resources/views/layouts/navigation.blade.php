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

<nav class="sticky top-0 z-40 border-b border-denim-100/90 bg-white/90 backdrop-blur-md no-print">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <!-- Logo -->
                <div class="shrink-0 flex items-center gap-2.5">
                    <a href="{{ $isAdmin ? route('admin.dashboard') : route('dashboard') }}" class="flex items-center gap-2.5 group">
                        <x-application-logo class="block h-9 w-9 fill-current text-denim-800 transition-transform duration-200 group-hover:scale-105" />
                        <span class="text-lg font-extrabold tracking-tight text-denim-900">GoFood</span>
                    </a>
                    @if ($isAdmin)
                        <span class="hidden sm:inline-flex items-center rounded-full bg-amber-100 px-2.5 py-0.5 text-[11px] font-bold uppercase tracking-wide text-amber-800">
                            Admin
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

                        <x-nav-link :href="route('cart.index')" :active="request()->routeIs('cart.index')">
                            <span class="inline-flex items-center gap-1.5">
                                {{ __('Keranjang') }}
                                @if ($jumlahKeranjang > 0)
                                    <span class="inline-flex h-5 min-w-[1.25rem] items-center justify-center rounded-full bg-rose-500 px-1.5 text-[11px] font-bold text-white">
                                        {{ $jumlahKeranjang > 99 ? '99+' : $jumlahKeranjang }}
                                    </span>
                                @endif
                            </span>
                        </x-nav-link>

                        <x-nav-link :href="route('orders.index')" :active="request()->routeIs('orders.*')">
                            {{ __('Pesanan') }}
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <!-- Mobile quick cart / action pill -->
            <div class="flex items-center gap-2 sm:hidden">
                @unless ($isAdmin)
                    <a href="{{ route('cart.index') }}"
                       class="relative inline-flex items-center gap-1.5 rounded-full bg-denim-50 px-3 py-1.5 text-xs font-semibold text-denim-800 border border-denim-200">
                        <svg class="h-4 w-4 text-denim-700" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $ikon['keranjang'] }}" />
                        </svg>
                        <span>{{ $jumlahKeranjang }}</span>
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
                            {{ __('Profile') }}
                        </x-dropdown-link>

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
</nav>
