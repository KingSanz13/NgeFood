<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3">
            <h2 class="font-extrabold text-xl text-denim-900 leading-tight">Struk Pesanan #{{ $order->id }}</h2>
            <div class="flex items-center gap-2">
                <a href="{{ auth()->user()->role === 'admin' ? route('admin.orders.show', $order) : route('orders.index') }}"
                   class="rounded-xl border border-denim-200 bg-white px-4 py-2 text-xs font-bold text-denim-700 hover:bg-denim-50 transition">
                    &larr; Kembali
                </a>
                <button type="button" onclick="window.print()"
                        class="rounded-xl bg-denim-700 px-4 py-2 text-xs font-bold text-white hover:bg-denim-800 transition">
                    🖨️ Cetak Struk
                </button>
            </div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-lg mx-auto px-4">
            <div class="rounded-3xl border border-denim-100 bg-white p-8 shadow-card">
                <div class="text-center border-b border-dashed border-denim-200 pb-6">
                    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-denim-800 text-white mb-2">
                        <x-application-logo class="h-10 w-10 text-denim-800" />
                    </div>
                    <h3 class="text-xl font-extrabold text-denim-900">GoFood</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Struk Resmi Pemesanan Kuliner</p>
                    <p class="mt-2 font-mono text-xs font-bold text-denim-700">INV-{{ str_pad((string) $order->id, 5, '0', STR_PAD_LEFT) }}</p>
                </div>

                <div class="py-5 border-b border-dashed border-denim-200 space-y-2 text-xs">
                    <div class="flex justify-between">
                        <span class="text-slate-500">Tanggal</span>
                        <span class="font-semibold text-denim-900">{{ $order->created_at->format('d M Y, H:i') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Pelanggan</span>
                        <span class="font-semibold text-denim-900">{{ $order->user?->name ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Metode Bayar</span>
                        <span class="font-semibold text-denim-900">{{ $order->metode_label }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Status Pembayaran</span>
                        <span class="font-semibold text-denim-900">{{ $order->payment_label }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Status Pesanan</span>
                        <span class="font-semibold text-denim-900">{{ $order->status_label }}</span>
                    </div>
                </div>

                <div class="py-5 border-b border-dashed border-denim-200 space-y-3 text-sm">
                    @foreach ($order->details as $detail)
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <p class="font-semibold text-denim-900">{{ $detail->menu?->nama ?? 'Menu sudah dihapus' }}</p>
                                <p class="text-xs text-slate-500">{{ $detail->jumlah }} x Rp {{ number_format($detail->harga, 0, ',', '.') }}</p>
                            </div>
                            <span class="font-bold text-denim-900 whitespace-nowrap">
                                Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                            </span>
                        </div>
                    @endforeach
                </div>

                <div class="py-5 space-y-2 text-sm">
                    @if ($order->subtotal > 0)
                        <div class="flex justify-between text-slate-600">
                            <span>Subtotal</span>
                            <span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                        </div>
                    @endif
                    @if ($order->diskon > 0)
                        <div class="flex justify-between text-emerald-700 font-semibold">
                            <span>Diskon ({{ $order->voucher_code }})</span>
                            <span>- Rp {{ number_format($order->diskon, 0, ',', '.') }}</span>
                        </div>
                    @endif
                    <div class="flex justify-between border-t border-denim-100 pt-3 text-base font-extrabold text-denim-900">
                        <span>Total Bayar</span>
                        <span>Rp {{ number_format($order->total_harga, 0, ',', '.') }}</span>
                    </div>
                </div>

                <div class="rounded-2xl bg-denim-50/70 p-4 text-xs text-slate-600 space-y-1">
                    <p><span class="font-bold text-denim-900">Alamat Kirim:</span> {{ $order->alamat }}</p>
                    <p><span class="font-bold text-denim-900">Catatan:</span> {{ $order->catatan }}</p>
                </div>

                <p class="mt-6 text-center text-xs text-slate-400">
                    Terima kasih telah memesan di GoFood!
                </p>
            </div>
        </div>
    </div>
</x-app-layout>
