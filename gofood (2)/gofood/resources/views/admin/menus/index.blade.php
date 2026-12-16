<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap justify-between items-center gap-3">
            <div>
                <h2 class="font-extrabold text-xl text-denim-900 leading-tight">Kelola Menu</h2>
                <p class="text-xs text-slate-500 mt-0.5">Atur daftar hidangan, harga, foto, dan status ketersediaan</p>
            </div>
            <a href="{{ route('admin.menus.create') }}"
               class="rounded-full bg-denim-700 px-5 py-2.5 text-xs font-bold text-white shadow-sm hover:bg-denim-800 transition">
                + Tambah Menu
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- Filter Bar --}}
            <form action="{{ route('admin.menus.index') }}" method="GET"
                  class="rounded-2xl border border-denim-100 bg-white p-4 shadow-soft flex flex-col sm:flex-row gap-3">
                <input type="text" name="q" value="{{ $cari }}" placeholder="Cari nama menu..."
                       class="flex-1 rounded-xl border-denim-200 bg-slate-50/70 text-sm focus:bg-white focus:border-denim-500 focus:ring-denim-500">

                <select name="kategori" class="rounded-xl border-denim-200 bg-slate-50/70 text-sm">
                    <option value="">Semua Kategori</option>
                    @foreach ($daftarKategori as $kat)
                        <option value="{{ $kat }}" @selected($kategori === $kat)>{{ $kat }}</option>
                    @endforeach
                </select>

                <select name="tersedia" class="rounded-xl border-denim-200 bg-slate-50/70 text-sm">
                    <option value="">Semua Status</option>
                    <option value="1" @selected($status === '1')>Tersedia</option>
                    <option value="0" @selected($status === '0')>Habis</option>
                </select>

                <div class="flex gap-2">
                    <button type="submit" class="rounded-xl bg-denim-700 px-5 py-2 text-xs font-bold text-white hover:bg-denim-800 transition">
                        Filter
                    </button>
                    @if ($cari !== '' || $kategori || $status !== null && $status !== '')
                        <a href="{{ route('admin.menus.index') }}" class="rounded-xl border border-denim-200 px-4 py-2 text-xs font-bold text-denim-700 hover:bg-denim-50">
                            Reset
                        </a>
                    @endif
                </div>
            </form>

            <div class="bg-white shadow-soft rounded-3xl border border-denim-100 p-6 overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-denim-100 text-xs font-bold uppercase tracking-wider text-slate-400">
                            <th class="py-3 pr-4">Menu</th>
                            <th class="py-3 px-3">Kategori</th>
                            <th class="py-3 px-3">Harga</th>
                            <th class="py-3 px-3">Statistik</th>
                            <th class="py-3 px-3">Tersedia</th>
                            <th class="py-3 pl-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-denim-50">
                        @forelse ($menus as $menu)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-3.5 pr-4">
                                    <div class="flex items-center gap-3.5">
                                        @if ($menu->gambar)
                                            <img src="{{ asset('storage/' . $menu->gambar) }}" alt="{{ $menu->nama }}"
                                                 class="h-14 w-14 shrink-0 rounded-full border-2 border-[#80B93F] object-cover">
                                        @else
                                            <x-menu-artwork :kategori="$menu->kategori" :nama="$menu->nama"
                                                            class="h-14 w-14 shrink-0 rounded-full border-2 border-[#80B93F] [&_.text-4xl]:text-xl [&_.h-16]:h-9 [&_.h-16]:w-9 [&_.uppercase]:hidden" />
                                        @endif
                                        <div>
                                            <div class="flex items-center gap-2">
                                                <span class="font-bold text-denim-900">{{ $menu->nama }}</span>
                                                @if ($menu->is_featured)
                                                    <span class="rounded-full bg-amber-100 px-2 py-0.5 text-[10px] font-bold text-amber-800">Unggulan</span>
                                                @endif
                                                @if ($menu->badge)
                                                    <span class="rounded-full bg-denim-100 px-2 py-0.5 text-[10px] font-bold text-denim-800">{{ $menu->badge }}</span>
                                                @endif
                                            </div>
                                            <p class="text-xs text-slate-400 mt-0.5">⏱ {{ $menu->prep_time ?? 15 }} menit</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3.5 px-3">
                                    <span class="rounded-full bg-denim-50 px-3 py-1 text-xs font-semibold text-denim-700">{{ $menu->kategori }}</span>
                                </td>
                                <td class="py-3.5 px-3 font-bold text-denim-900 whitespace-nowrap">
                                    Rp {{ number_format($menu->harga, 0, ',', '.') }}
                                </td>
                                <td class="py-3.5 px-3 text-xs text-slate-500">
                                    <div>Terjual: <span class="font-bold text-denim-900">{{ $menu->sold_total }}</span></div>
                                    <div>Ulasan: <span class="font-bold text-denim-900">{{ $menu->reviews_count }}</span></div>
                                </td>
                                <td class="py-3.5 px-3">
                                    <form action="{{ route('admin.menus.toggle', $menu) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-bold transition {{ $menu->tersedia ? 'bg-emerald-50 text-emerald-700 border border-emerald-200 hover:bg-emerald-100' : 'bg-rose-50 text-rose-700 border border-rose-200 hover:bg-rose-100' }}">
                                            <span class="h-1.5 w-1.5 rounded-full {{ $menu->tersedia ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                                            {{ $menu->tersedia ? 'Ya' : 'Habis' }}
                                        </button>
                                    </form>
                                </td>
                                <td class="py-3.5 pl-3 text-right space-x-2 whitespace-nowrap">
                                    <a href="{{ route('admin.menus.edit', $menu) }}"
                                       class="inline-flex items-center rounded-xl border border-denim-200 bg-white px-3 py-1.5 text-xs font-bold text-denim-700 hover:bg-denim-50 transition">
                                        Edit
                                    </a>
                                    <form action="{{ route('admin.menus.destroy', $menu) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Hapus menu ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="inline-flex items-center rounded-xl border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-bold text-rose-600 hover:bg-rose-100 transition">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="py-8 text-center text-slate-500">Belum ada menu.</td></tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="mt-5">{{ $menus->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
