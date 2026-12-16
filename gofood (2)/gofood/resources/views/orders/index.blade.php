@php
    $steps = [1 => 'Menunggu', 2 => 'Diproses', 3 => 'Dikirim', 4 => 'Selesai'];
    $tabs = [
        'semua' => 'Semua',
        'aktif' => 'Aktif',
        'selesai' => 'Selesai',
        'dibatalkan' => 'Dibatalkan',
    ];
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="font-extrabold text-xl text-denim-900 leading-tight">Pesanan Saya</h2>
                <p class="text-xs text-slate-500 mt-0.5">Pantau status masakan, pembayaran, ulasan, dan struk pesanan</p>
            </div>
            <a href="{{ route('menus.index') }}"
               class="inline-flex items-center gap-1.5 rounded-full bg-denim-700 px-4 py-2 text-xs font-bold text-white hover:bg-denim-800 transition">
                + Pesan Lagi
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- Status Filter Tabs --}}
            <div class="no-scrollbar flex gap-2 overflow-x-auto pb-1">
                @foreach ($tabs as $key => $label)
                    <a href="{{ route('orders.index', $key === 'semua' ? [] : ['status' => $key]) }}"
                       class="inline-flex shrink-0 items-center gap-2 rounded-full px-4 py-2 text-xs font-bold transition {{ $statusFilter === $key ? 'bg-denim-700 text-white shadow-sm' : 'bg-white text-slate-600 border border-denim-100 hover:bg-denim-50' }}">
                        <span>{{ $label }}</span>
                        <span class="rounded-full px-2 py-0.5 text-[11px] {{ $statusFilter === $key ? 'bg-white/20 text-white' : 'bg-denim-50 text-denim-700' }}">
                            {{ $counts[$key] ?? 0 }}
                        </span>
                    </a>
                @endforeach
            </div>

            @forelse ($orders as $order)
                @php
                    $reviewsByMenu = $order->reviews->keyBy('menu_id');
                @endphp
                <div class="overflow-hidden rounded-3xl border border-denim-100 bg-white shadow-soft">
                    {{-- Header --}}
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-denim-50 bg-slate-50/60 px-6 py-4">
                        <div class="flex items-center gap-3">
                            <span class="flex h-10 w-10 items-center justify-center rounded-2xl bg-denim-100 text-sm font-extrabold text-denim-800">
                                #{{ $order->id }}
                            </span>
                            <div>
                                <p class="font-extrabold text-denim-900">Pesanan #{{ $order->id }}</p>
                                <p class="text-xs text-slate-500">
                                    {{ $order->created_at->format('d M Y H:i') }}
                                    @if ($order->estimasi_menit && $order->status !== 'selesai' && $order->status !== 'dibatalkan')
                                        • Estimasi ~{{ $order->estimasi_menit }} mnt
                                    @endif
                                </p>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center gap-2">
                            <span class="px-3 py-1 text-xs font-bold rounded-full {{ $order->status_class }}">
                                {{ $order->status_label }}
                            </span>
                            <a href="{{ route('orders.receipt', $order) }}"
                               class="rounded-full border border-denim-200 bg-white px-3 py-1 text-xs font-bold text-denim-700 hover:bg-denim-50 transition">
                                🧾 Struk
                            </a>
                        </div>
                    </div>

                    <div class="p-6 space-y-5">
                        {{-- 4-Step Progress Tracker --}}
                        @if ($order->status !== 'dibatalkan')
                            <div class="grid grid-cols-4 gap-2">
                                @foreach ($steps as $stepNum => $stepLabel)
                                    @php $done = $order->progress_step >= $stepNum; @endphp
                                    <div class="flex flex-col gap-1.5">
                                        <div class="h-2 rounded-full transition-all {{ $done ? 'bg-denim-700' : 'bg-denim-100' }}"></div>
                                        <span class="text-[11px] font-bold {{ $done ? 'text-denim-800' : 'text-slate-400' }}">
                                            {{ $stepLabel }}
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-semibold text-rose-700">
                                Pesanan ini telah dibatalkan.
                            </div>
                        @endif

                        {{-- Order Items Table --}}
                        <div class="overflow-x-auto rounded-2xl border border-denim-100">
                            <table class="w-full text-left text-sm">
                                <thead class="bg-denim-50/70 text-xs font-bold uppercase tracking-wider text-slate-500">
                                    <tr>
                                        <th class="px-4 py-2.5">Menu</th>
                                        <th class="px-4 py-2.5">Harga</th>
                                        <th class="px-4 py-2.5">Jumlah</th>
                                        <th class="px-4 py-2.5 text-right">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-denim-50">
                                    @foreach ($order->details as $detail)
                                        <tr>
                                            <td class="px-4 py-3 font-semibold text-denim-900">
                                                <div class="flex items-center gap-3">
                                                    @if ($detail->menu?->gambar)
                                                        <img src="{{ asset('storage/' . $detail->menu->gambar) }}" alt="" class="h-10 w-10 shrink-0 rounded-full border-2 border-[#80B93F] object-cover">
                                                    @else
                                                        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full border-2 border-[#80B93F] bg-[#F8FAF5]" aria-hidden="true">🍽️</span>
                                                    @endif
                                                    <span>{{ $detail->menu?->nama ?? 'Menu sudah dihapus' }}</span>
                                                </div>
                                            </td>
                                            <td class="px-4 py-3 text-slate-600 whitespace-nowrap">
                                                Rp {{ number_format($detail->harga, 0, ',', '.') }}
                                            </td>
                                            <td class="px-4 py-3 text-slate-600">{{ $detail->jumlah }}x</td>
                                            <td class="px-4 py-3 text-right font-bold text-denim-900 whitespace-nowrap">
                                                Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        {{-- Payment Box --}}
                        <div class="rounded-2xl border border-denim-100 bg-slate-50/50 p-4 text-sm">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <p>
                                    <span class="text-slate-500">Pembayaran:</span>
                                    <span class="font-bold text-denim-900">{{ $order->metode_label }}</span>
                                </p>
                                <span class="px-3 py-1 text-xs font-bold rounded-full {{ $order->payment_class }}">
                                    {{ $order->payment_label }}
                                </span>
                            </div>

                            @if ($order->metode_pembayaran === 'transfer' && $order->status_pembayaran !== 'lunas')
                                <div x-data="{ copied: false }" class="mt-3 flex flex-wrap items-center justify-between gap-3 rounded-xl border border-denim-100 bg-white p-3.5 text-slate-700">
                                    <div>
                                        <p class="text-xs text-slate-500">
                                            Transfer sejumlah <span class="font-bold text-denim-900">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</span> ke:
                                        </p>
                                        <p class="mt-1 font-bold text-denim-900">
                                            {{ config('gofood.bank.nama') }} {{ config('gofood.bank.nomor') }}
                                            a.n. {{ config('gofood.bank.atas_nama') }}
                                        </p>
                                    </div>
                                    <button type="button"
                                            @click="navigator.clipboard?.writeText('{{ config('gofood.bank.nomor') }}'); copied = true; setTimeout(() => copied = false, 1800)"
                                            class="rounded-xl border border-denim-200 bg-denim-50 px-3 py-1.5 text-xs font-bold text-denim-700 hover:bg-denim-100 transition">
                                        <span x-text="copied ? 'Nomor Tersalin!' : 'Salin No. Rek'">Salin No. Rek</span>
                                    </button>
                                </div>
                            @endif

                            @if ($order->status_pembayaran === 'ditolak')
                                <p class="mt-3 text-xs font-semibold text-rose-600">
                                    Bukti pembayaran ditolak admin. Silakan unggah ulang bukti yang benar.
                                </p>
                            @endif

                            @if ($order->metode_pembayaran === 'cod' && $order->status_pembayaran !== 'lunas')
                                <p class="mt-3 text-xs text-slate-600">Siapkan uang tunai saat pesanan diterima.</p>
                            @endif

                            @if ($order->bukti_pembayaran)
                                <p class="mt-3 text-xs">
                                    <a href="{{ asset('storage/' . $order->bukti_pembayaran) }}" target="_blank"
                                       class="font-bold text-denim-700 underline hover:text-denim-900">
                                        Lihat bukti pembayaran &rarr;
                                    </a>
                                </p>
                            @endif

                            @if ($order->dibayar_at)
                                <p class="mt-3 text-xs font-semibold text-emerald-700">
                                    Lunas pada {{ $order->dibayar_at->format('d M Y H:i') }}
                                </p>
                            @endif

                            @if ($order->bisaUploadBukti())
                                <form action="{{ route('orders.bukti', $order) }}" method="POST" enctype="multipart/form-data"
                                      class="mt-4 border-t border-denim-100 pt-4"
                                      x-data="{ preview: null }">
                                    @csrf
                                    @php $buktiError = $errors->getBag("bukti_{$order->id}")->first('bukti'); @endphp
                                    @if ($buktiError)
                                        <p class="mb-2 text-xs font-semibold text-rose-600">{{ $buktiError }}</p>
                                    @endif
                                    <label class="mb-2 block text-xs font-bold uppercase tracking-wider text-slate-500">
                                        Unggah bukti transfer (gambar, maks 2 MB)
                                    </label>
                                    <div class="flex flex-wrap items-center gap-3">
                                        <input type="file" name="bukti" accept="image/*"
                                               @change="const f = $event.target.files[0]; if(f) { const r = new FileReader(); r.onload = e => preview = e.target.result; r.readAsDataURL(f); }"
                                               class="text-xs text-slate-600 file:mr-3 file:rounded-xl file:border-0 file:bg-denim-100 file:px-3 file:py-2 file:text-xs file:font-bold file:text-denim-800 hover:file:bg-denim-200">
                                        <button type="submit"
                                                class="rounded-xl bg-denim-700 px-4 py-2 text-xs font-bold text-white hover:bg-denim-800 transition">
                                            Kirim Bukti
                                        </button>
                                    </div>
                                    <template x-if="preview">
                                        <img :src="preview" alt="Pratinjau bukti" class="mt-3 h-28 rounded-xl border border-denim-200 object-cover">
                                    </template>
                                </form>
                            @endif
                        </div>

                        {{-- Delivery Info + Totals + Actions --}}
                        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-t border-denim-100 pt-4">
                            <div class="space-y-1 text-xs text-slate-600">
                                <p><span class="font-bold text-denim-900">Alamat:</span> {{ $order->alamat }}</p>
                                <p><span class="font-bold text-denim-900">Catatan:</span> {{ $order->catatan }}</p>
                                @if ($order->diskon > 0)
                                    <p class="text-emerald-700 font-semibold">
                                        Promo {{ $order->voucher_code }}: - Rp {{ number_format($order->diskon, 0, ',', '.') }}
                                    </p>
                                @endif
                            </div>

                            <div class="flex flex-wrap items-center justify-between sm:justify-end gap-3">
                                <div class="text-left sm:text-right mr-2">
                                    <p class="text-[11px] text-slate-400">Total Pembayaran</p>
                                    <p class="text-lg font-extrabold text-denim-900">
                                        Total: Rp {{ number_format($order->total_harga, 0, ',', '.') }}
                                    </p>
                                </div>

                                @if ($order->bisaDibatalkan())
                                    <form action="{{ route('orders.cancel', $order) }}" method="POST"
                                          onsubmit="return confirm('Batalkan pesanan ini?')">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                class="rounded-xl border border-rose-200 bg-rose-50 px-3.5 py-2 text-xs font-bold text-rose-700 hover:bg-rose-100 transition">
                                            Batalkan
                                        </button>
                                    </form>
                                @endif

                                <form action="{{ route('orders.reorder', $order) }}" method="POST">
                                    @csrf
                                    <button type="submit"
                                            class="rounded-xl bg-denim-700 px-4 py-2 text-xs font-bold text-white hover:bg-denim-800 transition">
                                        Pesan Lagi
                                    </button>
                                </form>
                            </div>
                        </div>

                        {{-- Review Section when Completed --}}
                        @if ($order->status === 'selesai')
                            <div class="rounded-2xl border border-amber-200/80 bg-amber-50/40 p-4 space-y-3">
                                <p class="text-xs font-extrabold uppercase tracking-wider text-amber-800">
                                    ⭐ Beri Ulasan Menu
                                </p>
                                <div class="grid gap-3 sm:grid-cols-2">
                                    @foreach ($order->details as $detail)
                                        @if ($detail->menu)
                                            @php $existingReview = $reviewsByMenu->get($detail->menu_id); @endphp
                                            <form action="{{ route('orders.reviews.store', [$order, $detail->menu]) }}" method="POST"
                                                  class="rounded-xl border border-amber-100 bg-white p-3 space-y-2"
                                                  x-data="{ rating: {{ $existingReview?->rating ?? 5 }} }">
                                                @csrf
                                                <div class="flex items-center justify-between gap-2">
                                                    <span class="text-xs font-bold text-denim-900 truncate">{{ $detail->menu->nama }}</span>
                                                    <div class="flex items-center gap-0.5">
                                                        @for ($s = 1; $s <= 5; $s++)
                                                            <button type="button" @click="rating = {{ $s }}"
                                                                    class="text-base leading-none transition"
                                                                    :class="rating >= {{ $s }} ? 'text-amber-400' : 'text-slate-300'">★</button>
                                                        @endfor
                                                    </div>
                                                </div>
                                                <input type="hidden" name="rating" x-model="rating">
                                                <div class="flex gap-2">
                                                    <input type="text" name="komentar" value="{{ $existingReview?->komentar }}"
                                                           placeholder="Tulis ulasan singkat..."
                                                           class="w-full rounded-lg border-denim-200 px-2.5 py-1.5 text-xs focus:border-denim-500 focus:ring-denim-500">
                                                    <button type="submit"
                                                            class="shrink-0 rounded-lg bg-denim-700 px-3 py-1.5 text-xs font-bold text-white hover:bg-denim-800">
                                                        {{ $existingReview ? 'Update' : 'Kirim' }}
                                                    </button>
                                                </div>
                                            </form>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="rounded-3xl border border-denim-100 bg-white p-12 text-center shadow-soft">
                    <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-denim-50 text-3xl">📦</div>
                    <p class="font-bold text-denim-900">Belum ada pesanan.</p>
                    <p class="mt-1 text-sm text-slate-500">Pesanan yang kamu buat akan muncul lengkap di sini.</p>
                    <a href="{{ route('menus.index') }}"
                       class="mt-5 inline-flex items-center rounded-full bg-denim-700 px-6 py-2.5 text-xs font-bold text-white hover:bg-denim-800 transition">
                        Lihat menu
                    </a>
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>
