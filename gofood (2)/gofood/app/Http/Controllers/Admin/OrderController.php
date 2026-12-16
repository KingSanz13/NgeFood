<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Voucher;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $cari = trim((string) $request->query('q'));
        $status = $request->query('status');
        $pembayaran = $request->query('pembayaran');

        $orders = Order::with('user', 'details.menu')
            ->when($cari !== '', function ($q) use ($cari) {
                $idClean = ltrim($cari, '#');
                $q->where(function ($sub) use ($cari, $idClean) {
                    if (is_numeric($idClean)) {
                        $sub->where('id', (int) $idClean);
                    }
                    $sub->orWhereHas('user', function ($uq) use ($cari) {
                        $uq->where('name', 'like', '%' . $cari . '%')
                            ->orWhere('email', 'like', '%' . $cari . '%');
                    });
                });
            })
            ->when($status, function ($q) use ($status) {
                if ($status === 'pending') {
                    $q->whereIn('status', ['pending', 'menunggu']);
                } else {
                    $q->where('status', $status);
                }
            })
            ->when($pembayaran, fn ($q) => $q->where('status_pembayaran', $pembayaran))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.orders.index', compact('orders', 'cari', 'status', 'pembayaran'));
    }

    public function show(Order $order)
    {
        $order->load('user', 'details.menu');

        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['pending', 'diproses', 'dikirim', 'selesai', 'dibatalkan'])],
        ]);

        $sequence = ['pending' => 1, 'diproses' => 2, 'dikirim' => 3, 'selesai' => 4];
        $current = $sequence[$order->status] ?? 0;
        $next = $sequence[$validated['status']] ?? 0;

        if ($order->status === 'dibatalkan') {
            return back()->with('error', 'Pesanan yang sudah dibatalkan tidak dapat diproses kembali.');
        }

        if ($validated['status'] === 'dibatalkan' && $order->status === 'selesai') {
            return back()->with('error', 'Pesanan yang sudah selesai tidak dapat dibatalkan.');
        }

        if ($next > 0 && $current > 0 && $next < $current) {
            return back()->with('error', 'Status pesanan tidak boleh mundur.');
        }

        DB::transaction(function () use ($order, $validated) {
            $locked = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();
            $locked->update(['status' => $validated['status']]);

            if ($validated['status'] === 'dibatalkan' && $locked->voucher_code) {
                $voucher = Voucher::where('code', $locked->voucher_code)->lockForUpdate()->first();
                if ($voucher && $voucher->used_count > 0) {
                    $voucher->decrement('used_count');
                }
            }
        });

        return redirect()
            ->route('admin.orders.show', $order)
            ->with('success', 'Status pesanan berhasil diperbarui.');
    }

    public function updatePayment(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status_pembayaran' => ['required', Rule::in(array_keys(Order::STATUS_PEMBAYARAN))],
        ]);

        $order->update([
            'status_pembayaran' => $validated['status_pembayaran'],
            'dibayar_at' => $validated['status_pembayaran'] === 'lunas' ? now() : null,
        ]);

        return redirect()
            ->route('admin.orders.show', $order)
            ->with('success', 'Status pembayaran berhasil diperbarui.');
    }
}
