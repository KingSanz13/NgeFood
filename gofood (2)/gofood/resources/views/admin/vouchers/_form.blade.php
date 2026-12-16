@if ($errors->any())
    <div class="mb-5 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-xs text-rose-800">
        <ul class="list-disc ml-4 space-y-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="grid gap-5 sm:grid-cols-2">
    <div>
        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Kode Voucher</label>
        <input type="text" name="code" value="{{ old('code', $voucher->code ?? '') }}" required
               placeholder="Contoh: HEMAT20"
               class="w-full rounded-xl border-denim-200 bg-slate-50/70 font-mono uppercase text-sm focus:bg-white focus:border-denim-500 focus:ring-denim-500">
    </div>

    <div>
        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Nama Promo</label>
        <input type="text" name="nama" value="{{ old('nama', $voucher->nama ?? '') }}" required
               placeholder="Contoh: Diskon Akhir Pekan"
               class="w-full rounded-xl border-denim-200 bg-slate-50/70 text-sm focus:bg-white focus:border-denim-500 focus:ring-denim-500">
    </div>

    <div class="sm:col-span-2">
        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Deskripsi Singkat</label>
        <input type="text" name="deskripsi" value="{{ old('deskripsi', $voucher->deskripsi ?? '') }}"
               placeholder="Keterangan syarat & ketentuan promo"
               class="w-full rounded-xl border-denim-200 bg-slate-50/70 text-sm focus:bg-white focus:border-denim-500 focus:ring-denim-500">
    </div>

    <div>
        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Tipe Potongan</label>
        <select name="type" class="w-full rounded-xl border-denim-200 bg-slate-50/70 text-sm">
            <option value="fixed" @selected(old('type', $voucher->type ?? 'fixed') === 'fixed')>Nominal (Rp)</option>
            <option value="percent" @selected(old('type', $voucher->type ?? 'fixed') === 'percent')>Persentase (%)</option>
        </select>
    </div>

    <div>
        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Nilai Potongan</label>
        <input type="number" name="value" value="{{ old('value', $voucher->value ?? '') }}" required min="1"
               placeholder="Mis. 10000 atau 15"
               class="w-full rounded-xl border-denim-200 bg-slate-50/70 text-sm">
    </div>

    <div>
        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Minimal Belanja (Rp)</label>
        <input type="number" name="min_order" value="{{ old('min_order', $voucher->min_order ?? 0) }}" min="0"
               class="w-full rounded-xl border-denim-200 bg-slate-50/70 text-sm">
    </div>

    <div>
        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Maks. Diskon (opsional)</label>
        <input type="number" name="max_discount" value="{{ old('max_discount', $voucher->max_discount ?? '') }}" min="0"
               placeholder="Khusus tipe persentase"
               class="w-full rounded-xl border-denim-200 bg-slate-50/70 text-sm">
    </div>

    <div>
        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Kuota Pemakaian (opsional)</label>
        <input type="number" name="quota" value="{{ old('quota', $voucher->quota ?? '') }}" min="1"
               placeholder="Kosongkan jika tanpa batas"
               class="w-full rounded-xl border-denim-200 bg-slate-50/70 text-sm">
    </div>

    <div>
        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Berlaku Hingga (opsional)</label>
        <input type="datetime-local" name="expires_at"
               value="{{ old('expires_at', isset($voucher) && $voucher->expires_at ? $voucher->expires_at->format('Y-m-d\TH:i') : '') }}"
               class="w-full rounded-xl border-denim-200 bg-slate-50/70 text-sm">
    </div>

    <div class="sm:col-span-2 rounded-2xl bg-denim-50/60 p-4">
        <label class="inline-flex items-center gap-2 cursor-pointer">
            <input type="checkbox" name="is_active" value="1"
                   class="rounded border-denim-300 text-denim-700"
                   {{ old('is_active', $voucher->is_active ?? true) ? 'checked' : '' }}>
            <span class="text-sm font-semibold text-denim-900">Voucher aktif dan dapat digunakan pembeli</span>
        </label>
    </div>
</div>

<div class="mt-6 flex items-center gap-3">
    <button type="submit" class="rounded-xl bg-denim-700 px-6 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-denim-800 transition">
        Simpan Voucher
    </button>
    <a href="{{ route('admin.vouchers.index') }}" class="rounded-xl border border-denim-200 px-5 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50 transition">
        Batal
    </a>
</div>
