<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-extrabold text-xl text-denim-900 leading-tight">
                Akun & Alamat
            </h2>
            <p class="text-xs text-slate-500 mt-0.5">Kelola profil, alamat pengiriman tersimpan, dan keamanan akun</p>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            {{-- Kartu ringkas + tombol Keluar (khusus HP, karena menu pojok kanan atas sudah tidak ada) --}}
            <div class="rounded-3xl border border-denim-100 bg-white p-5 shadow-soft sm:hidden">
                <div class="flex items-center gap-3">
                    <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-denim-600 to-denim-800 text-base font-extrabold text-white">
                        {{ strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}
                    </span>
                    <div>
                        <p class="font-bold text-denim-900">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-slate-500">{{ Auth::user()->email }}</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}" class="mt-4">
                    @csrf
                    <button type="submit"
                            class="w-full rounded-xl border border-rose-200 bg-rose-50 px-4 py-2.5 text-sm font-bold text-rose-600 hover:bg-rose-100 transition">
                        Keluar
                    </button>
                </form>
            </div>

            {{-- Saved Addresses Section (for regular users) --}}
            @if (Auth::user()->role !== 'admin')
                <div class="p-6 sm:p-8 bg-white shadow-soft rounded-3xl border border-denim-100">
                    <div class="max-w-3xl">
                        <h3 class="text-lg font-extrabold text-denim-900">Alamat Pengiriman Tersimpan</h3>
                        <p class="mt-1 text-sm text-slate-500">Simpan alamat rumah atau kantor agar checkout jauh lebih cepat.</p>

                        @if (isset($addresses) && $addresses->isNotEmpty())
                            <div class="mt-5 grid gap-3 sm:grid-cols-2">
                                @foreach ($addresses as $address)
                                    <div class="flex flex-col justify-between rounded-2xl border p-4 {{ $address->is_default ? 'border-denim-600 bg-denim-50/50' : 'border-denim-100 bg-slate-50/40' }}">
                                        <div>
                                            <div class="flex items-center justify-between gap-2">
                                                <span class="text-sm font-bold text-denim-900">📍 {{ $address->label }}</span>
                                                @if ($address->is_default)
                                                    <span class="rounded-full bg-denim-700 px-2.5 py-0.5 text-[10px] font-bold text-white">Utama</span>
                                                @endif
                                            </div>
                                            <p class="mt-2 text-xs text-slate-600 leading-relaxed">{{ $address->alamat }}</p>
                                            @if ($address->catatan)
                                                <p class="mt-1 text-[11px] text-slate-400">Catatan: {{ $address->catatan }}</p>
                                            @endif
                                        </div>

                                        <div class="mt-4 flex items-center gap-3 border-t border-denim-100 pt-3 text-xs">
                                            @unless ($address->is_default)
                                                <form action="{{ route('addresses.default', $address) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="font-bold text-denim-700 hover:underline">Jadikan Utama</button>
                                                </form>
                                            @endunless
                                            <form action="{{ route('addresses.destroy', $address) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="font-semibold text-rose-600 hover:underline">Hapus</button>
                                            </form>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        <form action="{{ route('addresses.store') }}" method="POST" class="mt-6 grid gap-3 sm:grid-cols-2 rounded-2xl border border-denim-100 bg-slate-50/60 p-4">
                            @csrf
                            <div>
                                <label class="block text-xs font-bold text-slate-600 mb-1">Label Alamat</label>
                                <input type="text" name="label" required placeholder="Contoh: Rumah / Kantor"
                                       class="w-full rounded-xl border-denim-200 bg-white text-sm focus:border-denim-500 focus:ring-denim-500">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-600 mb-1">Catatan Patokan (opsional)</label>
                                <input type="text" name="catatan" placeholder="Pagar hijau / sebelah minimarket"
                                       class="w-full rounded-xl border-denim-200 bg-white text-sm focus:border-denim-500 focus:ring-denim-500">
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block text-xs font-bold text-slate-600 mb-1">Alamat Lengkap</label>
                                <textarea name="alamat" rows="2" required placeholder="Jalan, nomor rumah, kecamatan, kota..."
                                          class="w-full rounded-xl border-denim-200 bg-white text-sm focus:border-denim-500 focus:ring-denim-500"></textarea>
                            </div>
                            <div class="sm:col-span-2 flex flex-wrap items-center justify-between gap-3">
                                <label class="inline-flex items-center gap-2 text-xs font-medium text-slate-600 cursor-pointer">
                                    <input type="checkbox" name="is_default" value="1" class="rounded border-denim-300 text-denim-700">
                                    Jadikan alamat utama
                                </label>
                                <button type="submit" class="rounded-xl bg-denim-700 px-4 py-2 text-xs font-bold text-white hover:bg-denim-800 transition">
                                    + Simpan Alamat
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            @endif

            <div class="p-6 sm:p-8 bg-white shadow-soft rounded-3xl border border-denim-100">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="p-6 sm:p-8 bg-white shadow-soft rounded-3xl border border-denim-100">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="p-6 sm:p-8 bg-white shadow-soft rounded-3xl border border-denim-100">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
