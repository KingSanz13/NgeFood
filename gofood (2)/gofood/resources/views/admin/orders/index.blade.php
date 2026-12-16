<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="font-extrabold text-xl text-denim-900 leading-tight">Pesanan Masuk</h2>
                <p class="text-xs text-slate-500 mt-0.5">Filter, verifikasi pembayaran, dan perbarui status pesanan pelanggan</p>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="text-xs font-bold text-denim-600 hover:underline">&larr; Kembali ke Dashboard</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- Filter Bar --}}
            <form action="{{ route('admin.orders.index') }}" method="GET"
                  class="rounded-2xl border border-denim-100 bg-white p-4 shadow-soft flex flex-col sm:flex-row gap-3">
                <input type="text" name="q" value="{{ $cari }}" placeholder="Cari #ID atau nama pelanggan..."
                       class="flex-1 rounded-xl border-denim-200 bg-slate-50/70 text-sm focus:bg-white focus:border-denim-500 focus:ring-denim-500">

                <select name="status" class="rounded-xl border-denim-200 bg-slate-50/70 text-sm">
                    <option value="">Semua Status Pesanan</option>
                    <option value="pending" @selected($status === 'pending')>Menunggu</option>
                    <option value="diproses" @selected($status === 'diproses')>Diproses</option>
                    <option value="dikirim" @selected($status === 'dikirim')>Dikirim</option>
                    <option value="selesai" @selected($status === 'selesai')>Selesai</option>
                    <option value="dibatalkan" @selected($status === 'dibatalkan')>Dibatalkan</option>
                </select>

                <select name="pembayaran" class="rounded-xl border-denim-200 bg-slate-50/70 text-sm">
                    <option value="">Semua Status Bayar</option>
                    @foreach (\App\Models\Order::STATUS_PEMBAYARAN as $val => $label)
                        <option value="{{ $val }}" @selected($pembayaran === $val)>{{ $label }}</option>
                    @endforeach
                </select>

                <div class="flex gap-2">
                    <button type="submit" class="rounded-xl bg-denim-700 px-5 py-2 text-xs font-bold text-white hover:bg-denim-800 transition">
                        Filter
                    </button>
                    @if ($cari !== '' || $status || $pembayaran)
                        <a href="{{ route('admin.orders.index') }}" class="rounded-xl border border-denim-200 px-4 py-2 text-xs font-bold text-denim-700 hover:bg-denim-50">
                            Reset
                        </a>
                    @endif
                </div>
            </form>

            <div class="bg-white shadow-soft rounded-3xl border border-denim-100 p-6">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-denim-50/80 text-xs font-bold uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="p-3.5 rounded-l-xl">No. Pesanan</th>
                                <th class="p-3.5">Pelanggan</th>
                                <th class="p-3.5">Tanggal</th>
                                <th class="p-3.5">Total</th>
                                <th class="p-3.5">Pembayaran</th>
                                <th class="p-3.5">Status</th>
                                <th class="p-3.5 rounded-r-xl text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-denim-50">
                            @forelse ($orders as $order)
                                <tr class="hover:bg-slate-50/60 transition">
                                    <td class="p-3.5 font-extrabold text-denim-900">#{{ $order->id }}</td>
                                    <td class="p-3.5">
                                        <div class="font-bold text-denim-900">{{ $order->user?->name ?? 'Pelanggan dihapus' }}</div>
                                        <div class="text-xs text-slate-500">{{ $order->user?->email ?? '-' }}</div>
                                    </td>
                                    <td class="p-3.5 text-xs text-slate-600">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                                    <td class="p-3.5 whitespace-nowrap font-bold text-denim-900">
                                        Rp {{ number_format($order->total_harga, 0, ',', '.') }}
                                        @if ($order->voucher_code)
                                            <span class="block text-[10px] font-semibold text-emerald-600">{{ $order->voucher_code }}</span>
                                        @endif
                                    </td>
                                    <td class="p-3.5">
                                        <div class="text-[11px] text-slate-500 mb-1">{{ $order->metode_label }}</div>
                                        <span class="rounded-full px-2.5 py-0.5 text-xs font-bold {{ $order->payment_class }}">{{ $order->payment_label }}</span>
                                    </td>
                                    <td class="p-3.5">
                                        <span class="rounded-full px-2.5 py-0.5 text-xs font-bold {{ $order->status_class }}">{{ $order->status_label }}</span>
                                    </td>
                                    <td class="p-3.5 text-right">
                                        <a href="{{ route('admin.orders.show', $order) }}"
                                           class="inline-flex items-center rounded-xl bg-denim-700 px-3.5 py-1.5 text-xs font-bold text-white hover:bg-denim-800 transition">
                                            Detail / Proses
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="p-8 text-center text-slate-500">Belum ada pesanan yang masuk.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-5">{{ $orders->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
