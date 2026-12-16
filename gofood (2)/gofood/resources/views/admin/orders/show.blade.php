@php
    $steps = [1 => 'Menunggu', 2 => 'Diproses', 3 => 'Dikirim', 4 => 'Selesai'];
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <h2 class="font-extrabold text-xl text-denim-900 leading-tight">Detail Pesanan #{{ $order->id }}</h2>
                <span class="rounded-full px-3 py-1 text-xs font-bold {{ $order->status_class }}">{{ $order->status_label }}</span>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('orders.receipt', $order) }}"
                   class="rounded-xl border border-denim-200 bg-white px-3.5 py-1.5 text-xs font-bold text-denim-700 hover:bg-denim-50 transition">
                    🧾 Lihat Struk
                </a>
                <a href="{{ route('admin.orders.index') }}" class="text-xs font-bold text-denim-600 hover:underline">&larr; Kembali ke Pesanan</a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- Progress Stepper --}}
            @if ($order->status !== 'dibatalkan')
                <div class="rounded-3xl border border-denim-100 bg-white p-6 shadow-soft">
                    <div class="grid grid-cols-4 gap-3">
                        @foreach ($steps as $stepNum => $stepLabel)
                            @php $done = $order->progress_step >= $stepNum; @endphp
                            <div class="flex flex-col gap-1.5">
                                <div class="h-2 rounded-full {{ $done ? 'bg-denim-700' : 'bg-denim-100' }}"></div>
                                <span class="text-xs font-bold {{ $done ? 'text-denim-800' : 'text-slate-400' }}">{{ $stepLabel }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="bg-white p-6 shadow-soft rounded-3xl border border-denim-100">
                <h3 class="mb-4 text-base font-extrabold text-denim-900">Informasi Pelanggan</h3>
                <div class="grid grid-cols-1 gap-3 text-sm sm:grid-cols-2">
                    <p><span class="text-slate-500">Nama:</span> <span class="font-semibold text-denim-900">{{ $order->user?->name ?? 'Pelanggan dihapus' }}</span></p>
                    <p><span class="text-slate-500">Email:</span> <span class="font-semibold text-denim-900">{{ $order->user?->email ?? '-' }}</span></p>
                    <p><span class="text-slate-500">Tanggal:</span> <span class="font-semibold text-denim-900">{{ $order->created_at->format('d M Y, H:i') }}</span></p>
                    <p><span class="text-slate-500">Alamat:</span> <span class="font-semibold text-denim-900">{{ $order->alamat }}</span></p>
                    <p class="sm:col-span-2"><span class="text-slate-500">Catatan:</span> <span class="font-semibold text-denim-900">{{ $order->catatan ?: '-' }}</span></p>
                </div>
            </div>

            <div class="bg-white p-6 shadow-soft rounded-3xl border border-denim-100">
                <h3 class="mb-4 text-base font-extrabold text-denim-900">Rincian Pesanan</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b border-denim-100 bg-denim-50/70 text-xs font-bold uppercase tracking-wider text-slate-500">
                            <tr><th class="p-3">Menu</th><th class="p-3">Harga</th><th class="p-3">Jumlah</th><th class="p-3 text-right">Subtotal</th></tr>
                        </thead>
                        <tbody class="divide-y divide-denim-50">
                            @foreach ($order->details as $detail)
                                <tr>
                                    <td class="p-3 font-semibold text-denim-900">{{ $detail->menu?->nama ?? 'Menu sudah dihapus' }}</td>
                                    <td class="p-3 whitespace-nowrap">Rp {{ number_format($detail->harga, 0, ',', '.') }}</td>
                                    <td class="p-3">{{ $detail->jumlah }}x</td>
                                    <td class="p-3 text-right font-bold whitespace-nowrap">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="border-t border-denim-100">
                            @if ($order->diskon > 0)
                                <tr>
                                    <td colspan="3" class="p-3 text-right text-emerald-700 font-semibold">Diskon ({{ $order->voucher_code }})</td>
                                    <td class="p-3 text-right text-emerald-700 font-bold whitespace-nowrap">- Rp {{ number_format($order->diskon, 0, ',', '.') }}</td>
                                </tr>
                            @endif
                            <tr>
                                <td colspan="3" class="p-3 text-right font-bold">Total</td>
                                <td class="p-3 text-right text-base font-extrabold text-denim-900 whitespace-nowrap">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <div class="grid gap-6 md:grid-cols-2">
                <div class="bg-white p-6 shadow-soft rounded-3xl border border-denim-100">
                    <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
                        <h3 class="text-base font-extrabold text-denim-900">Pembayaran</h3>
                        <span class="rounded-full px-3 py-1 text-xs font-bold {{ $order->payment_class }}">{{ $order->payment_label }}</span>
                    </div>

                    <p class="text-sm"><span class="text-slate-500">Metode:</span> <span class="font-semibold">{{ $order->metode_label }}</span></p>
                    <p class="mt-1 text-sm"><span class="text-slate-500">Jumlah tagihan:</span> <span class="font-bold">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</span></p>
                    @if ($order->dibayar_at)
                        <p class="mt-1 text-sm"><span class="text-slate-500">Lunas pada:</span> {{ $order->dibayar_at->format('d M Y H:i') }}</p>
                    @endif

                    @if ($order->bukti_pembayaran)
                        <div class="mt-4">
                            <p class="mb-2 text-xs font-semibold text-slate-500">Bukti pembayaran dari pelanggan:</p>
                            <a href="{{ asset('storage/' . $order->bukti_pembayaran) }}" target="_blank">
                                <img src="{{ asset('storage/' . $order->bukti_pembayaran) }}" alt="Bukti pembayaran"
                                     class="max-h-60 rounded-2xl border border-denim-100 shadow-sm">
                            </a>
                        </div>
                    @elseif ($order->metode_pembayaran === 'transfer')
                        <p class="mt-4 text-xs text-slate-500">Pelanggan belum mengunggah bukti transfer.</p>
                    @endif

                    <form method="POST" action="{{ route('admin.orders.updatePayment', $order) }}"
                          class="mt-5 flex flex-col gap-3">
                        @csrf
                        @method('PATCH')
                        <div>
                            <label for="status_pembayaran" class="mb-1 block text-xs font-bold uppercase tracking-wider text-slate-500">Status pembayaran</label>
                            <select id="status_pembayaran" name="status_pembayaran"
                                    class="w-full rounded-xl border-denim-200 bg-slate-50/70 text-sm focus:border-denim-500 focus:ring-denim-500">
                                @foreach (\App\Models\Order::STATUS_PEMBAYARAN as $nilai => $label)
                                    <option value="{{ $nilai }}" @selected($order->status_pembayaran === $nilai)>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('status_pembayaran') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>
                        <button type="submit" class="rounded-xl bg-denim-700 px-5 py-2.5 text-sm font-bold text-white hover:bg-denim-800 transition">Simpan Pembayaran</button>
                    </form>
                </div>

                <div class="bg-white p-6 shadow-soft rounded-3xl border border-denim-100 flex flex-col justify-between">
                    <div>
                        <h3 class="mb-2 text-base font-extrabold text-denim-900">Proses Pesanan</h3>
                        <p class="mb-4 text-xs text-slate-500">Ubah status pesanan sesuai proses yang sedang berlangsung di dapur maupun pengiriman.</p>
                    </div>
                    <form method="POST" action="{{ route('admin.orders.updateStatus', $order) }}" class="flex flex-col gap-3">
                        @csrf
                        @method('PATCH')
                        <div>
                            <label for="status" class="mb-1 block text-xs font-bold uppercase tracking-wider text-slate-500">Status pesanan</label>
                            <select id="status" name="status" class="w-full rounded-xl border-denim-200 bg-slate-50/70 text-sm focus:border-denim-500 focus:ring-denim-500">
                                <option value="pending" @selected($order->status === 'pending' || $order->status === 'menunggu')>Menunggu</option>
                                <option value="diproses" @selected($order->status === 'diproses')>Diproses</option>
                                <option value="dikirim" @selected($order->status === 'dikirim')>Dikirim</option>
                                <option value="selesai" @selected($order->status === 'selesai')>Selesai</option>
                                <option value="dibatalkan" @selected($order->status === 'dibatalkan')>Dibatalkan</option>
                            </select>
                            @error('status') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>
                        <button type="submit" class="rounded-xl bg-denim-700 px-5 py-2.5 text-sm font-bold text-white hover:bg-denim-800 transition">Simpan Status</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
