<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Voucher;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function summary()
    {
        $cart = session('cart', []);
        $menus = Menu::whereIn('id', array_keys($cart))->get();
        $cart = array_intersect_key($cart, $menus->pluck('id')->flip()->all());
        session(['cart' => $cart]);

        $items = $menus->map(function ($menu) use ($cart) {
            $quantity = (int) $cart[$menu->id];

            return [
                'id' => $menu->id,
                'name' => $menu->nama,
                'image' => $menu->gambar ? asset('storage/' . $menu->gambar) : null,
                'price' => (float) $menu->harga,
                'quantity' => $quantity,
                'subtotal' => (float) $menu->harga * $quantity,
                'available' => (bool) $menu->tersedia,
                'update_url' => route('cart.update', $menu),
                'remove_url' => route('cart.remove', $menu),
            ];
        })->values();

        $subtotal = (float) $items->where('available', true)->sum('subtotal');
        $voucher = null;
        $discount = 0.0;
        $voucherCode = session('cart_voucher');

        if ($voucherCode && $subtotal > 0) {
            $candidate = Voucher::where('code', $voucherCode)->first();
            if ($candidate) {
                [$valid] = $candidate->isValidFor($subtotal);
                if ($valid) {
                    $voucher = [
                        'code' => $candidate->code,
                        'name' => $candidate->nama,
                    ];
                    $discount = $candidate->calculateDiscount($subtotal);
                } else {
                    session()->forget('cart_voucher');
                }
            } else {
                session()->forget('cart_voucher');
            }
        } elseif ($subtotal <= 0) {
            session()->forget('cart_voucher');
        }

        $availableVouchers = Voucher::where('is_active', true)
            ->where(function ($query) {
                $query->whereNull('expires_at')->orWhere('expires_at', '>', now());
            })
            ->where(function ($query) {
                $query->whereNull('quota')->orWhereColumn('used_count', '<', 'quota');
            })
            ->latest()
            ->get()
            ->map(fn (Voucher $item) => [
                'code' => $item->code,
                'summary' => $item->discount_summary,
            ])
            ->values();

        return response()->json([
            'items' => $items,
            'count' => array_sum($cart),
            'subtotal' => $subtotal,
            'discount' => $discount,
            'total' => max(0, $subtotal - $discount),
            'voucher' => $voucher,
            'available_vouchers' => $availableVouchers,
            'has_unavailable' => $items->contains(fn (array $item) => ! $item['available']),
            'checkout_url' => route('cart.index'),
        ]);
    }

    public function index()
    {
        $cart = session('cart', []);

        $menus = Menu::whereIn('id', array_keys($cart))->get();

        // Buang item yang menunya sudah dihapus dari database
        $cart = array_intersect_key($cart, $menus->pluck('id')->flip()->all());
        session(['cart' => $cart]);

        $items = $menus->map(function ($menu) use ($cart) {
            $jumlah = $cart[$menu->id];

            return (object) [
                'menu' => $menu,
                'jumlah' => $jumlah,
                'subtotal' => $menu->harga * $jumlah,
                'tersedia' => $menu->tersedia,
            ];
        });

        // Total hanya menghitung menu yang masih tersedia
        $subtotal = $items->where('tersedia', true)->sum('subtotal');
        $adaTidakTersedia = $items->where('tersedia', false)->isNotEmpty();

        $appliedVoucher = null;
        $diskon = 0;
        $voucherCode = session('cart_voucher');

        if ($voucherCode && $subtotal > 0) {
            $voucher = Voucher::where('code', $voucherCode)->first();
            if ($voucher) {
                [$valid] = $voucher->isValidFor((float) $subtotal);
                if ($valid) {
                    $appliedVoucher = $voucher;
                    $diskon = $voucher->calculateDiscount((float) $subtotal);
                } else {
                    session()->forget('cart_voucher');
                }
            } else {
                session()->forget('cart_voucher');
            }
        } elseif ($subtotal <= 0) {
            session()->forget('cart_voucher');
        }

        $total = max(0, $subtotal - $diskon);

        $addresses = auth()->user()
            ->addresses()
            ->orderByDesc('is_default')
            ->latest()
            ->get();

        $availableVouchers = Voucher::where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
            })
            ->where(function ($q) {
                $q->whereNull('quota')->orWhereColumn('used_count', '<', 'quota');
            })
            ->latest()
            ->get();

        return view('cart.index', compact(
            'items',
            'subtotal',
            'diskon',
            'total',
            'adaTidakTersedia',
            'appliedVoucher',
            'addresses',
            'availableVouchers'
        ));
    }

    public function add(Request $request, Menu $menu)
    {
        if (! $menu->tersedia) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Menu ini sedang habis.'], 422);
            }
            return back()->with('error', 'Menu ini sedang habis.');
        }

        $qty = max(1, min(99, (int) $request->input('jumlah', 1)));

        $cart = session('cart', []);
        $cart[$menu->id] = min(99, ($cart[$menu->id] ?? 0) + $qty);
        session(['cart' => $cart]);

        $message = $menu->nama . ' ditambahkan ke keranjang.';

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $message,
                'cart_count' => array_sum($cart),
                'item_qty' => $cart[$menu->id],
            ]);
        }

        return back()->with('success', $message);
    }

    public function update(Request $request, Menu $menu)
    {
        $request->validate([
            'jumlah' => 'required|integer|min:1|max:99',
        ]);

        $cart = session('cart', []);

        if (isset($cart[$menu->id])) {
            $cart[$menu->id] = (int) $request->jumlah;
            session(['cart' => $cart]);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'cart_count' => array_sum($cart),
                'item_qty' => $cart[$menu->id] ?? 0,
            ]);
        }

        return back();
    }

    public function remove(Request $request, Menu $menu)
    {
        $cart = session('cart', []);
        unset($cart[$menu->id]);
        session(['cart' => $cart]);

        if (empty($cart)) {
            session()->forget('cart_voucher');
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Item dihapus dari keranjang.',
                'cart_count' => array_sum($cart),
            ]);
        }

        return back()->with('success', 'Item dihapus dari keranjang.');
    }

    public function applyVoucher(Request $request)
    {
        $request->validate([
            'code' => 'required|string|max:40',
        ]);

        $code = strtoupper(trim((string) $request->code));
        $voucher = Voucher::where('code', $code)->first();

        if (! $voucher) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Kode voucher "' . $code . '" tidak ditemukan.'], 422);
            }
            return back()->with('error', 'Kode voucher "' . $code . '" tidak ditemukan.');
        }

        $cart = session('cart', []);
        $menus = Menu::whereIn('id', array_keys($cart))->where('tersedia', true)->get();
        $subtotal = 0;
        foreach ($menus as $menu) {
            $subtotal += $menu->harga * ($cart[$menu->id] ?? 0);
        }

        [$valid, $reason] = $voucher->isValidFor((float) $subtotal);
        if (! $valid) {
            if ($request->expectsJson()) {
                return response()->json(['message' => $reason], 422);
            }
            return back()->with('error', $reason);
        }

        session(['cart_voucher' => $voucher->code]);

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Voucher ' . $voucher->code . ' berhasil diterapkan!']);
        }

        return back()->with('success', 'Voucher ' . $voucher->code . ' berhasil diterapkan!');
    }

    public function removeVoucher(Request $request)
    {
        session()->forget('cart_voucher');

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Voucher dilepas dari keranjang.']);
        }

        return back()->with('success', 'Voucher dilepas dari keranjang.');
    }
}
