<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="font-extrabold text-xl text-denim-900 leading-tight">Keranjang & Checkout</h2>
                <p class="text-xs text-slate-500 mt-0.5">Periksa pesanan, gunakan promo, dan pilih metode pembayaran</p>
            </div>
            <a href="{{ route('menus.index') }}" class="text-xs font-bold text-denim-700 hover:underline">
                + Tambah menu lain
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            @if ($items->isEmpty())
                <div class="rounded-3xl border border-denim-100 bg-white p-12 text-center shadow-soft">
                    <div class="mx-auto mb-4 flex h-20 w-20 items-center justify-center rounded-3xl bg-denim-50 text-4xl">🛒</div>
                    <h3 class="text-lg font-extrabold text-denim-900">Keranjang masih kosong.</h3>
                    <p class="mt-1 text-sm text-slate-500">Yuk jelajahi menu lezat dan tambahkan hidangan favoritmu!</p>
                    <a href="{{ route('menus.index') }}"
                       class="mt-6 inline-flex items-center gap-2 rounded-full bg-denim-700 px-6 py-3 text-sm font-bold text-white shadow-sm hover:bg-denim-800 transition">
                        Lihat menu sekarang &rarr;
                    </a>
                </div>
            @else
                @if ($adaTidakTersedia)
                    <div class="mb-6 flex items-center gap-3 rounded-2xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900 shadow-soft">
                        <span class="text-xl">⚠️</span>
                        <p class="font-medium">Ada menu yang tidak tersedia lagi. Hapus dulu dari keranjang sebelum checkout.</p>
                    </div>
                @endif

                <div class="grid gap-8 lg:grid-cols-12 items-start">
                    {{-- Left Column: Cart Items + Promo Voucher --}}
                    <div class="lg:col-span-7 space-y-6">
                        <div class="rounded-3xl border border-denim-100 bg-white p-6 shadow-soft">
                            <div class="flex items-center justify-between border-b border-denim-50 pb-4 mb-2">
                                <h3 class="text-base font-extrabold text-denim-900">Item Pesanan ({{ $items->sum('jumlah') }})</h3>
                                <a href="{{ route('menus.index') }}" class="text-xs font-bold text-denim-600 hover:underline">Tambah menu lain</a>
                            </div>

                            <ul class="divide-y divide-denim-100/80">
                                @foreach ($items as $item)
                                    <li class="flex flex-col gap-4 py-5 sm:flex-row sm:items-center sm:justify-between">
                                        <div class="flex items-center gap-4 min-w-0">
                                            @if ($item->menu->gambar)
                                                <img src="{{ asset('storage/' . $item->menu->gambar) }}" alt="{{ $item->menu->nama }}"
                                                     class="h-16 w-16 rounded-full object-cover shrink-0 border-[3px] border-[#80B93F] shadow-sm">
                                            @else
                                                <x-menu-artwork :kategori="$item->menu->kategori" :nama="$item->menu->nama"
                                                                class="h-16 w-16 rounded-full shrink-0 border-[3px] border-[#80B93F] [&_.text-4xl]:text-2xl [&_.h-16]:h-10 [&_.h-16]:w-10 [&_.uppercase]:hidden" />
                                            @endif

                                            <div class="min-w-0">
                                                <p class="font-bold text-denim-900 truncate">
                                                    {{ $item->menu->nama }}
                                                </p>
                                                @unless ($item->tersedia)
                                                    <span class="mt-0.5 inline-block rounded-full bg-rose-50 px-2 py-0.5 text-[11px] font-semibold text-rose-600">
                                                        (menu ini tidak tersedia lagi)
                                                    </span>
                                                @endunless
                                                <p class="text-xs text-slate-500 mt-0.5">
                                                    Rp {{ number_format($item->menu->harga, 0, ',', '.') }} per porsi
                                                </p>
                                            </div>
                                        </div>

                                        <div class="flex items-center justify-between gap-4 sm:justify-end">
                                            <form action="{{ route('cart.update', $item->menu) }}" method="POST"
                                                  class="flex items-center gap-1.5"
                                                  x-data="{ qty: {{ $item->jumlah }} }">
                                                @csrf
                                                @method('PATCH')
                                                <div class="flex items-center rounded-xl border border-denim-200 bg-slate-50">
                                                    <button type="button"
                                                            @click="if(qty > 1) { qty--; $nextTick(() => $el.closest('form').submit()) }"
                                                            class="px-2.5 py-1.5 text-sm font-bold text-denim-700 hover:bg-denim-100 rounded-l-xl">-</button>
                                                    <input type="number" name="jumlah" x-model="qty" value="{{ $item->jumlah }}"
                                                           min="1" max="99" aria-label="Jumlah"
                                                           class="w-12 border-0 bg-transparent py-1 text-center text-sm font-bold text-denim-900 focus:ring-0"
                                                           onchange="this.form.submit()">
                                                    <button type="button"
                                                            @click="if(qty < 99) { qty++; $nextTick(() => $el.closest('form').submit()) }"
                                                            class="px-2.5 py-1.5 text-sm font-bold text-denim-700 hover:bg-denim-100 rounded-r-xl">+</button>
                                                </div>
                                                <button type="submit" class="text-xs font-semibold text-denim-600 hover:underline px-1">Ubah</button>
                                            </form>

                                            <p class="w-24 text-right font-extrabold text-denim-900">
                                                Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                            </p>

                                            <form action="{{ route('cart.remove', $item->menu) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="rounded-lg p-1.5 text-xs font-semibold text-rose-600 hover:bg-rose-50 transition">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        {{-- Promo Voucher Card --}}
                        <div class="rounded-3xl border border-denim-100 bg-white p-6 shadow-soft">
                            <div class="flex items-center gap-2 mb-3">
                                <span class="text-lg">🎟️</span>
                                <h3 class="text-base font-extrabold text-denim-900">Kode Promo / Voucher</h3>
                            </div>

                            @if ($appliedVoucher)
                                <div class="flex items-center justify-between gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 p-4">
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <span class="font-mono text-sm font-extrabold text-emerald-800">{{ $appliedVoucher->code }}</span>
                                            <span class="rounded-full bg-emerald-200/70 px-2 py-0.5 text-[11px] font-bold text-emerald-900">Aktif</span>
                                        </div>
                                        <p class="text-xs text-emerald-700 mt-0.5">
                                            {{ $appliedVoucher->nama }} — Hemat Rp {{ number_format($diskon, 0, ',', '.') }}
                                        </p>
                                    </div>
                                    <form action="{{ route('cart.voucher.remove') }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-xl bg-white px-3 py-1.5 text-xs font-bold text-rose-600 border border-rose-200 hover:bg-rose-50 transition">
                                            Lepas
                                        </button>
                                    </form>
                                </div>
                            @else
                                <form action="{{ route('cart.voucher.apply') }}" method="POST" class="flex gap-2">
                                    @csrf
                                    <input type="text" name="code" placeholder="Masukkan kode promo (mis. HEMAT15)"
                                           class="w-full rounded-xl border-denim-200 bg-slate-50/70 px-4 py-2.5 text-sm uppercase font-mono focus:bg-white focus:border-denim-500 focus:ring-denim-500">
                                    <button type="submit"
                                            class="shrink-0 rounded-xl bg-denim-700 px-5 py-2.5 text-sm font-bold text-white hover:bg-denim-800 transition">
                                        Pakai
                                    </button>
                                </form>

                                @if ($availableVouchers->isNotEmpty())
                                    <div class="mt-4 flex flex-wrap gap-2">
                                        @foreach ($availableVouchers as $v)
                                            <form action="{{ route('cart.voucher.apply') }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="code" value="{{ $v->code }}">
                                                <button type="submit"
                                                        class="inline-flex items-center gap-2 rounded-xl border border-dashed border-amber-300 bg-amber-50/80 px-3 py-1.5 text-xs hover:bg-amber-100 transition">
                                                    <span class="font-mono font-extrabold text-denim-900">{{ $v->code }}</span>
                                                    <span class="text-slate-600">({{ $v->discount_summary }})</span>
                                                </button>
                                            </form>
                                        @endforeach
                                    </div>
                                @endif
                            @endif
                        </div>
                    </div>

                    {{-- Right Column: Delivery & Payment Checkout Form --}}
                    <div class="lg:col-span-5">
                        <div class="rounded-3xl border border-denim-100 bg-white p-6 shadow-card lg:sticky lg:top-24"
                             x-data="{
                                alamat: @js(old('alamat', $addresses->firstWhere('is_default', true)?->alamat ?? $addresses->first()?->alamat ?? '')),
                                catatan: @js(old('catatan', $addresses->firstWhere('is_default', true)?->catatan ?? '')),
                                metode: @js(old('metode_pembayaran', 'cod')),
                                simpanAlamat: false,
                                pilihAlamat(al, cat) {
                                    this.alamat = al;
                                    if (cat) this.catatan = cat;
                                }
                             }">

                            <h3 class="text-lg font-extrabold text-denim-900 mb-4">Data Pengiriman & Pembayaran</h3>

                            @if ($errors->any())
                                <div class="mb-4 rounded-2xl border border-rose-200 bg-rose-50 p-3.5 text-xs text-rose-800">
                                    <ul class="list-disc ml-4 space-y-1">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            {{-- Saved Addresses Quick Picker --}}
                            @if ($addresses->isNotEmpty())
                                <div class="mb-4">
                                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Alamat Tersimpan</p>
                                    <div class="flex flex-wrap gap-2">
                                        @foreach ($addresses as $addr)
                                            <button type="button"
                                                    @click="pilihAlamat(@js($addr->alamat), @js($addr->catatan ?? ''))"
                                                    class="inline-flex items-center gap-1.5 rounded-xl border border-denim-200 bg-denim-50/70 px-3 py-1.5 text-xs font-semibold text-denim-800 hover:bg-denim-100 transition">
                                                <span>📍</span>
                                                <span>{{ $addr->label }}</span>
                                            </button>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            <form action="{{ route('orders.store') }}" method="POST" class="space-y-4">
                                @csrf

                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Alamat Lengkap</label>
                                    <textarea name="alamat" rows="3" x-model="alamat" placeholder="Masukkan alamat lengkap pengiriman..."
                                              class="w-full rounded-xl border-denim-200 bg-slate-50/60 text-sm focus:bg-white focus:border-denim-500 focus:ring-denim-500">{{ old('alamat') }}</textarea>
                                </div>

                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Catatan (opsional)</label>
                                    <input type="text" name="catatan" x-model="catatan" value="{{ old('catatan') }}"
                                           placeholder="Contoh: Rumah pagar hitam, jangan terlalu pedas"
                                           class="w-full rounded-xl border-denim-200 bg-slate-50/60 text-sm focus:bg-white focus:border-denim-500 focus:ring-denim-500">
                                </div>

                                <div class="rounded-xl bg-denim-50/60 p-3">
                                    <label class="inline-flex items-center gap-2 cursor-pointer text-xs font-medium text-denim-800">
                                        <input type="checkbox" name="simpan_alamat" value="1" x-model="simpanAlamat"
                                               class="rounded border-denim-300 text-denim-700 focus:ring-denim-500">
                                        <span>Simpan alamat ini untuk checkout berikutnya</span>
                                    </label>
                                    <div x-show="simpanAlamat" x-cloak class="mt-2">
                                        <input type="text" name="label_alamat" placeholder="Label alamat (mis. Rumah, Kantor)"
                                               class="w-full rounded-lg border-denim-200 bg-white px-3 py-1.5 text-xs">
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">Metode Pembayaran</label>
                                    <div class="grid gap-2.5 text-sm">
                                        <label class="flex items-start gap-3 rounded-2xl border p-3.5 cursor-pointer transition"
                                               :class="metode === 'cod' ? 'border-denim-600 bg-denim-50/70 ring-1 ring-denim-600' : 'border-denim-100 hover:border-denim-300'">
                                            <input type="radio" name="metode_pembayaran" x-model="metode"
                                                   class="mt-0.5 border-denim-300 text-denim-700 focus:ring-denim-500" value="cod"
                                                   {{ old('metode_pembayaran', 'cod') === 'cod' ? 'checked' : '' }}>
                                            <div>
                                                <p class="font-bold text-denim-900">Bayar di Tempat (COD)</p>
                                                <p class="text-xs text-slate-500">Bayar tunai langsung saat pesanan tiba.</p>
                                            </div>
                                        </label>

                                        <label class="flex items-start gap-3 rounded-2xl border p-3.5 cursor-pointer transition"
                                               :class="metode === 'transfer' ? 'border-denim-600 bg-denim-50/70 ring-1 ring-denim-600' : 'border-denim-100 hover:border-denim-300'">
                                            <input type="radio" name="metode_pembayaran" x-model="metode"
                                                   class="mt-0.5 border-denim-300 text-denim-700 focus:ring-denim-500" value="transfer"
                                                   {{ old('metode_pembayaran') === 'transfer' ? 'checked' : '' }}>
                                            <div>
                                                <p class="font-bold text-denim-900">Transfer Bank (unggah bukti setelah checkout)</p>
                                                <p class="text-xs text-slate-500">
                                                    Transfer ke {{ config('gofood.bank.nama') }} {{ config('gofood.bank.nomor') }}.
                                                </p>
                                            </div>
                                        </label>
                                    </div>
                                </div>

                                {{-- Order Summary --}}
                                <div class="rounded-2xl bg-slate-50 p-4 space-y-2 text-sm border border-denim-100">
                                    <div class="flex justify-between text-slate-600">
                                        <span>Subtotal</span>
                                        <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                                    </div>
                                    @if ($diskon > 0)
                                        <div class="flex justify-between text-emerald-700 font-semibold">
                                            <span>Diskon ({{ $appliedVoucher?->code }})</span>
                                            <span>- Rp {{ number_format($diskon, 0, ',', '.') }}</span>
                                        </div>
                                    @endif
                                    <div class="flex justify-between text-slate-600">
                                        <span>Ongkos Kirim</span>
                                        <span class="font-semibold text-emerald-600">Gratis</span>
                                    </div>
                                    <div class="flex justify-between border-t border-denim-200 pt-2.5 text-base font-extrabold text-denim-900">
                                        <span>Total</span>
                                        <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                                    </div>
                                </div>

                                <button type="submit" @disabled($adaTidakTersedia)
                                        class="w-full rounded-xl bg-denim-700 px-5 py-3.5 text-sm font-extrabold text-white shadow-md hover:bg-denim-800 transition {{ $adaTidakTersedia ? 'opacity-50 cursor-not-allowed' : '' }}">
                                    Checkout Sekarang
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
