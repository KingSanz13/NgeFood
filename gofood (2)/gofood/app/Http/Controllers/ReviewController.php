<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, Order $order, Menu $menu)
    {
        abort_unless($order->user_id === auth()->id(), 403);

        if ($order->status !== 'selesai') {
            return back()->with('error', 'Ulasan hanya bisa diberikan setelah pesanan selesai.');
        }

        $inOrder = $order->details()->where('menu_id', $menu->id)->exists();
        if (! $inOrder) {
            abort(404);
        }

        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'komentar' => 'nullable|string|max:500',
        ]);

        Review::updateOrCreate(
            [
                'user_id' => auth()->id(),
                'menu_id' => $menu->id,
                'order_id' => $order->id,
            ],
            [
                'rating' => $validated['rating'],
                'komentar' => $validated['komentar'] ?? null,
            ]
        );

        return back()->with('success', 'Terima kasih! Ulasan untuk ' . $menu->nama . ' tersimpan.');
    }
}
