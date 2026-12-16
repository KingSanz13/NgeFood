<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $cari = trim((string) $request->query('q'));
        $kategori = $request->query('kategori');
        $status = $request->query('tersedia');

        $daftarKategori = Menu::whereNotNull('kategori')
            ->where('kategori', '!=', '')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');

        $menus = Menu::withCount('reviews')
            ->withSum('orderDetails', 'jumlah')
            ->when($cari !== '', fn ($q) => $q->where('nama', 'like', '%' . $cari . '%'))
            ->when($kategori, fn ($q) => $q->where('kategori', $kategori))
            ->when($status === '1', fn ($q) => $q->where('tersedia', true))
            ->when($status === '0', fn ($q) => $q->where('tersedia', false))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.menus.index', compact('menus', 'daftarKategori', 'cari', 'kategori', 'status'));
    }

    public function create()
    {
        return view('admin.menus.create');
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('menus', 'public');
        }
        $data['tersedia'] = $request->boolean('tersedia');
        $data['is_featured'] = $request->boolean('is_featured');
        $data['prep_time'] = (int) ($data['prep_time'] ?? 15);

        Menu::create($data);

        return redirect()->route('admin.menus.index')->with('success', 'Menu berhasil ditambahkan.');
    }

    public function edit(Menu $menu)
    {
        return view('admin.menus.edit', compact('menu'));
    }

    public function update(Request $request, Menu $menu)
    {
        $data = $this->validated($request);

        if ($request->hasFile('gambar')) {
            if ($menu->gambar) {
                Storage::disk('public')->delete($menu->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('menus', 'public');
        }
        $data['tersedia'] = $request->boolean('tersedia');
        $data['is_featured'] = $request->boolean('is_featured');
        $data['prep_time'] = (int) ($data['prep_time'] ?? $menu->prep_time ?? 15);

        $menu->update($data);

        return redirect()->route('admin.menus.index')->with('success', 'Menu berhasil diubah.');
    }

    public function toggle(Menu $menu)
    {
        $menu->update(['tersedia' => ! $menu->tersedia]);

        $label = $menu->tersedia ? 'tersedia' : 'habis';
        return back()->with('success', 'Status "' . $menu->nama . '" diubah menjadi ' . $label . '.');
    }

    public function destroy(Menu $menu)
    {
        // Menu yang sudah pernah dipesan tidak boleh dihapus (riwayat pesanan harus utuh)
        if ($menu->orderDetails()->exists()) {
            return redirect()->route('admin.menus.index')->with(
                'error',
                'Menu "' . $menu->nama . '" sudah pernah dipesan sehingga tidak bisa dihapus. '
                . 'Edit menu ini lalu hilangkan centang "Menu tersedia" agar tidak tampil ke pembeli.'
            );
        }

        if ($menu->gambar) {
            Storage::disk('public')->delete($menu->gambar);
        }
        $menu->delete();

        return redirect()->route('admin.menus.index')->with('success', 'Menu berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|numeric|min:0',
            'kategori' => 'required|string|max:255',
            'gambar' => 'nullable|image|max:2048',
            'prep_time' => 'nullable|integer|min:1|max:180',
            'badge' => 'nullable|string|max:40',
        ]);
    }
}
