<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $kategori = $request->query('kategori');
        $cari = trim((string) $request->query('q'));
        $sort = $request->query('sort', 'terbaru');
        $hanyaFavorit = $request->boolean('favorit');

        $favoriteIds = auth()->user()
            ->favorites()
            ->pluck('menu_id')
            ->all();

        // Hanya menu yang tersedia yang tampil ke pembeli
        $dasar = Menu::where('tersedia', true);

        // Daftar kategori untuk deretan tombol (diambil dari data menu yang ada)
        $daftarKategori = (clone $dasar)
            ->whereNotNull('kategori')
            ->where('kategori', '!=', '')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');

        // Daftar menu setelah disaring kategori, pencarian nama, dan favorit
        $query = (clone $dasar)
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->withSum('orderDetails', 'jumlah')
            ->with(['reviews' => fn ($q) => $q->with('user:id,name')->latest()->take(5)])
            ->when($kategori, fn ($q) => $q->where('kategori', $kategori))
            ->when($cari !== '', fn ($q) => $q->where(function ($sub) use ($cari) {
                $sub->where('nama', 'like', '%' . $cari . '%')
                    ->orWhere('deskripsi', 'like', '%' . $cari . '%');
            }))
            ->when($hanyaFavorit, fn ($q) => $q->whereIn('id', $favoriteIds ?: [0]));

        match ($sort) {
            'termurah' => $query->orderBy('harga', 'asc'),
            'termahal' => $query->orderBy('harga', 'desc'),
            'terlaris' => $query->orderByDesc('order_details_sum_jumlah')->latest(),
            'rating' => $query->orderByDesc('reviews_avg_rating')->latest(),
            default => $query->latest(),
        };

        $menus = $query->get();

        // Banner geser otomatis: 5 menu terbaru yang punya gambar
        $banners = (clone $dasar)
            ->whereNotNull('gambar')
            ->latest()
            ->take(5)
            ->get();

        $cart = session('cart', []);
        $cartCount = array_sum($cart);
        $cartSubtotal = 0;
        if (! empty($cart)) {
            $cartMenus = Menu::whereIn('id', array_keys($cart))->where('tersedia', true)->get();
            foreach ($cartMenus as $cm) {
                $cartSubtotal += $cm->harga * ($cart[$cm->id] ?? 0);
            }
        }

        return view('menus.index', compact(
            'menus',
            'daftarKategori',
            'banners',
            'kategori',
            'cari',
            'sort',
            'hanyaFavorit',
            'favoriteIds',
            'cartCount',
            'cartSubtotal'
        ));
    }
}
