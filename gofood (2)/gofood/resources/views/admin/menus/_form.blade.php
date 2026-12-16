@if ($errors->any())
    <div class="mb-5 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-xs text-rose-800">
        <ul class="list-disc ml-4 space-y-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="grid gap-5 sm:grid-cols-2" x-data="{ preview: @js(!empty($menu->gambar) ? asset('storage/' . $menu->gambar) : null) }">
    <div class="sm:col-span-2">
        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Nama Menu</label>
        <input type="text" name="nama" value="{{ old('nama', $menu->nama ?? '') }}" required
               placeholder="Contoh: Nasi Goreng Spesial"
               class="w-full rounded-xl border-denim-200 bg-slate-50/70 text-sm focus:bg-white focus:border-denim-500 focus:ring-denim-500">
    </div>

    <div class="sm:col-span-2">
        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Deskripsi</label>
        <textarea name="deskripsi" rows="3" placeholder="Jelaskan cita rasa, bahan utama, atau porsi..."
                  class="w-full rounded-xl border-denim-200 bg-slate-50/70 text-sm focus:bg-white focus:border-denim-500 focus:ring-denim-500">{{ old('deskripsi', $menu->deskripsi ?? '') }}</textarea>
    </div>

    <div>
        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Harga (Rp)</label>
        <input type="number" name="harga" value="{{ old('harga', $menu->harga ?? '') }}" required min="0"
               class="w-full rounded-xl border-denim-200 bg-slate-50/70 text-sm focus:bg-white focus:border-denim-500 focus:ring-denim-500">
    </div>

    <div>
        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Kategori</label>
        <input type="text" name="kategori" value="{{ old('kategori', $menu->kategori ?? '') }}" required
               placeholder="Makanan / Minuman / Kopi / Snack"
               class="w-full rounded-xl border-denim-200 bg-slate-50/70 text-sm focus:bg-white focus:border-denim-500 focus:ring-denim-500">
    </div>

    <div>
        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Estimasi Masak (menit)</label>
        <input type="number" name="prep_time" value="{{ old('prep_time', $menu->prep_time ?? 15) }}" min="1" max="180"
               class="w-full rounded-xl border-denim-200 bg-slate-50/70 text-sm focus:bg-white focus:border-denim-500 focus:ring-denim-500">
    </div>

    <div>
        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Label Badge (opsional)</label>
        <input type="text" name="badge" value="{{ old('badge', $menu->badge ?? '') }}"
               placeholder="Best Seller / Baru / Pedas"
               class="w-full rounded-xl border-denim-200 bg-slate-50/70 text-sm focus:bg-white focus:border-denim-500 focus:ring-denim-500">
    </div>

    <div class="sm:col-span-2">
        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Foto Menu</label>
        <input type="file" name="gambar" accept="image/*"
               @change="const f = $event.target.files[0]; if(f) { const r = new FileReader(); r.onload = e => preview = e.target.result; r.readAsDataURL(f); }"
               class="text-xs text-slate-600 file:mr-3 file:rounded-xl file:border-0 file:bg-denim-100 file:px-4 file:py-2 file:text-xs file:font-bold file:text-denim-800 hover:file:bg-denim-200">
        <template x-if="preview">
            <img :src="preview" alt="Pratinjau foto" class="mt-3 h-28 w-28 rounded-2xl border border-denim-200 object-cover shadow-sm">
        </template>
    </div>

    <div class="sm:col-span-2 flex flex-wrap gap-6 rounded-2xl bg-denim-50/60 p-4">
        <label class="inline-flex items-center gap-2 cursor-pointer">
            <input type="checkbox" name="tersedia" value="1"
                   class="rounded border-denim-300 text-denim-700 focus:ring-denim-500"
                   {{ old('tersedia', $menu->tersedia ?? true) ? 'checked' : '' }}>
            <span class="text-sm font-semibold text-denim-900">Menu tersedia</span>
        </label>

        <label class="inline-flex items-center gap-2 cursor-pointer">
            <input type="checkbox" name="is_featured" value="1"
                   class="rounded border-denim-300 text-amber-500 focus:ring-amber-400"
                   {{ old('is_featured', $menu->is_featured ?? false) ? 'checked' : '' }}>
            <span class="text-sm font-semibold text-denim-900">Tampilkan sebagai Menu Unggulan</span>
        </label>
    </div>
</div>

<div class="mt-6 flex items-center gap-3">
    <button type="submit" class="rounded-xl bg-denim-700 px-6 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-denim-800 transition">
        Simpan
    </button>
    <a href="{{ route('admin.menus.index') }}" class="rounded-xl border border-denim-200 px-5 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50 transition">
        Batal
    </a>
</div>
