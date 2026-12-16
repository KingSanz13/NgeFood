<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap justify-between items-center gap-3">
            <div>
                <h2 class="font-extrabold text-xl text-denim-900 leading-tight">Kelola Promo Voucher</h2>
                <p class="text-xs text-slate-500 mt-0.5">Buat dan atur kode diskon pelanggan</p>
            </div>
            <a href="{{ route('admin.vouchers.create') }}"
               class="rounded-full bg-denim-700 px-5 py-2.5 text-xs font-bold text-white shadow-sm hover:bg-denim-800 transition">
                + Buat Voucher
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white shadow-soft rounded-3xl border border-denim-100 p-6 overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-denim-100 text-xs font-bold uppercase tracking-wider text-slate-400">
                            <th class="py-3 pr-4">Kode</th>
                            <th class="py-3 px-3">Nama Promo</th>
                            <th class="py-3 px-3">Potongan</th>
                            <th class="py-3 px-3">Min. Belanja</th>
                            <th class="py-3 px-3">Terpakai</th>
                            <th class="py-3 px-3">Status</th>
                            <th class="py-3 pl-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-denim-50">
                        @forelse ($vouchers as $voucher)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-3.5 pr-4">
                                    <span class="rounded-lg bg-amber-50 border border-amber-200 px-2.5 py-1 font-mono text-xs font-extrabold text-denim-900">
                                        {{ $voucher->code }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-3">
                                    <p class="font-bold text-denim-900">{{ $voucher->nama }}</p>
                                    @if ($voucher->deskripsi)
                                        <p class="text-xs text-slate-400">{{ $voucher->deskripsi }}</p>
                                    @endif
                                </td>
                                <td class="py-3.5 px-3 font-semibold text-emerald-700">
                                    {{ $voucher->discount_summary }}
                                </td>
                                <td class="py-3.5 px-3 text-slate-600 whitespace-nowrap">
                                    Rp {{ number_format($voucher->min_order, 0, ',', '.') }}
                                </td>
                                <td class="py-3.5 px-3 text-xs text-slate-600">
                                    {{ $voucher->used_count }}{{ $voucher->quota ? ' / ' . $voucher->quota : '' }}
                                </td>
                                <td class="py-3.5 px-3">
                                    <form action="{{ route('admin.vouchers.toggle', $voucher) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                class="rounded-full px-3 py-1 text-xs font-bold {{ $voucher->is_active ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-100 text-slate-600 border border-slate-200' }}">
                                            {{ $voucher->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </button>
                                    </form>
                                </td>
                                <td class="py-3.5 pl-3 text-right space-x-2 whitespace-nowrap">
                                    <a href="{{ route('admin.vouchers.edit', $voucher) }}"
                                       class="inline-flex items-center rounded-xl border border-denim-200 bg-white px-3 py-1.5 text-xs font-bold text-denim-700 hover:bg-denim-50">
                                        Edit
                                    </a>
                                    <form action="{{ route('admin.vouchers.destroy', $voucher) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Hapus voucher ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="inline-flex items-center rounded-xl border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-bold text-rose-600 hover:bg-rose-100">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="py-8 text-center text-slate-500">Belum ada voucher promo.</td></tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="mt-5">{{ $vouchers->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
