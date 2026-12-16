<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use App\Models\Voucher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $statusFilter = $request->query('status', 'semua');

        $base = auth()->user()->orders();

        $counts = [
            'semua' => (clone $base)->count(),
            'aktif' => (clone $base)->whereIn('status', ['pending', 'menunggu', 'diproses', 'dikirim'])->count(),
            'selesai' => (clone $base)->where('status', 'selesai')->count(),
            'dibatalkan' => (clone $base)->where('status', 'dibatalkan')->count(),
        ];

        $orders = (clone $base)
            ->with(['details.menu', 'reviews'])
            ->when($statusFilter === 'aktif', fn ($q) => $q->whereIn('status', ['pending', 'menunggu', 'diproses', 'dikirim']))
            ->when($statusFilter === 'selesai', fn ($q) => $q->where('status', 'selesai'))
            ->when($statusFilter === 'dibatalkan', fn ($q) => $q->where('status', 'dibatalkan'))
            ->latest()
            ->get();

        return view('orders.index', compact('orders', 'statusFilter', 'counts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'alamat' => 'required|string|max:500',
            'catatan' => 'nullable|string|max:500',
            'metode_pembayaran' => ['required', Rule::in(array_keys(Order::METODE_PEMBAYARAN))],
            'simpan_alamat' => 'nullable|boolean',
            'label_alamat' => 'nullable|string|max:50',
        ]);

        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang masih kosong.');
        }

        $menus = Menu::whereIn('id', array_keys($cart))->get();

        // Jangan diam-diam membuang item: kalau ada menu yang habis/dihapus, minta user memeriksa keranjang
        $habis = $menus->where('tersedia', false)->pluck('nama');

        if ($habis->isNotEmpty() || $menus->count() !== count($cart)) {
            $pesan = 'Ada menu di keranjang yang sudah tidak tersedia';
            if ($habis->isNotEmpty()) {
                $pesan .= ': ' . $habis->join(', ');
            }

            return redirect()->route('cart.index')
                ->with('error', $pesan . '. Hapus dari keranjang lalu checkout lagi.');
        }

        $voucherCode = session('cart_voucher');

        DB::transaction(function () use ($request, $cart, $menus, $voucherCode) {
            $subtotalOrder = 0;
            $rows = [];

            foreach ($menus as $menu) {
                $jumlah = $cart[$menu->id];
                $subtotal = $menu->harga * $jumlah;
                $subtotalOrder += $subtotal;

                $rows[] = [
                    'menu_id' => $menu->id,
                    'jumlah' => $jumlah,
                    'harga' => $menu->harga,
                    'subtotal' => $subtotal,
                ];
            }

            $diskon = 0;
            $appliedCode = null;

            if ($voucherCode) {
                $voucher = Voucher::where('code', $voucherCode)->lockForUpdate()->first();
                if ($voucher) {
                    [$valid] = $voucher->isValidFor((float) $subtotalOrder);
                    if ($valid) {
                        $diskon = $voucher->calculateDiscount((float) $subtotalOrder);
                        $appliedCode = $voucher->code;
                        $voucher->increment('used_count');
                    }
                }
            }

            $total = max(0, $subtotalOrder - $diskon);
            $estimasi = max(15, (int) ($menus->max('prep_time') ?? 15) + 10);

            $order = auth()->user()->orders()->create([
                'subtotal' => $subtotalOrder,
                'voucher_code' => $appliedCode,
                'diskon' => $diskon,
                'total_harga' => $total,
                'status' => 'pending',
                'alamat' => $request->alamat,
                'catatan' => $request->catatan ?: '-',
                'metode_pembayaran' => $request->metode_pembayaran,
                'status_pembayaran' => 'belum_bayar',
                'estimasi_menit' => $estimasi,
            ]);

            $order->details()->createMany($rows);

            if ($request->boolean('simpan_alamat')) {
                $user = auth()->user();
                $isFirst = $user->addresses()->count() === 0;
                $user->addresses()->create([
                    'label' => trim((string) $request->input('label_alamat')) ?: 'Alamat Tersimpan',
                    'penerima' => $user->name,
                    'alamat' => $request->alamat,
                    'catatan' => $request->catatan,
                    'is_default' => $isFirst,
                ]);
            }
        });

        session()->forget(['cart', 'cart_voucher']);

        $pesan = $request->metode_pembayaran === 'transfer'
            ? 'Pesanan berhasil dibuat. Silakan transfer lalu unggah bukti pembayaran di bawah.'
            : 'Pesanan berhasil dibuat. Bayar di tempat saat pesanan diterima.';

        return redirect()->route('orders.index')->with('success', $pesan);
    }

    public function uploadBukti(Request $request, Order $order)
    {
        // Hanya pemilik pesanan yang boleh mengunggah
        abort_unless($order->user_id === auth()->id(), 403);

        if (! $order->bisaUploadBukti()) {
            return back()->with('error', 'Bukti pembayaran tidak bisa diunggah untuk pesanan ini.');
        }

        $request->validateWithBag("bukti_{$order->id}", [
            'bukti' => 'required|image|max:2048',
        ]);

        // Ganti bukti lama kalau unggah ulang
        if ($order->bukti_pembayaran) {
            Storage::disk('public')->delete($order->bukti_pembayaran);
        }

        $order->update([
            'bukti_pembayaran' => $request->file('bukti')->store('bukti-pembayaran', 'public'),
            'status_pembayaran' => 'menunggu_verifikasi',
        ]);

        return back()->with('success', 'Bukti pembayaran terkirim. Menunggu verifikasi admin.');
    }

    public function reorder(Order $order)
    {
        abort_unless($order->user_id === auth()->id(), 403);

        $order->load('details.menu');
        $cart = session('cart', []);
        $added = 0;
        $skipped = [];

        foreach ($order->details as $detail) {
            if ($detail->menu && $detail->menu->tersedia) {
                $cart[$detail->menu_id] = min(99, ($cart[$detail->menu_id] ?? 0) + $detail->jumlah);
                $added++;
            } else {
                $skipped[] = $detail->menu?->nama ?? 'Menu tidak tersedia';
            }
        }

        session(['cart' => $cart]);

        if ($added === 0) {
            return redirect()->route('menus.index')
                ->with('error', 'Semua menu dari pesanan ini sudah tidak tersedia.');
        }

        $message = 'Menu dari Pesanan #' . $order->id . ' ditambahkan ke keranjang.';
        if (! empty($skipped)) {
            $message .= ' (Dilewati karena habis: ' . implode(', ', $skipped) . ')';
        }

        return redirect()->route('cart.index')->with('success', $message);
    }

    public function cancel(Order $order)
    {
        abort_unless($order->user_id === auth()->id(), 403);

        if (! $order->bisaDibatalkan()) {
            return back()->with('error', 'Pesanan ini tidak dapat dibatalkan lagi.');
        }

        DB::transaction(function () use ($order) {
            $order = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();
            $order->update(['status' => 'dibatalkan']);

            if ($order->voucher_code) {
                $voucher = Voucher::where('code', $order->voucher_code)->lockForUpdate()->first();
                if ($voucher && $voucher->used_count > 0) {
                    $voucher->decrement('used_count');
                }
            }
        });

        return back()->with('success', 'Pesanan #' . $order->id . ' berhasil dibatalkan.');
    }

    public function receipt(Order $order)
    {
        abort_unless($order->user_id === auth()->id() || auth()->user()->role === 'admin', 403);

        $order->load('user', 'details.menu');

        return view('orders.receipt', compact('order'));
    }
}
