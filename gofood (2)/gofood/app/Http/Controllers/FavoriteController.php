<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Models\Menu;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function toggle(Request $request, Menu $menu)
    {
        $userId = auth()->id();
        $existing = Favorite::where('user_id', $userId)->where('menu_id', $menu->id)->first();

        if ($existing) {
            $existing->delete();
            $favorited = false;
            $message = $menu->nama . ' dihapus dari favorit.';
        } else {
            Favorite::firstOrCreate([
                'user_id' => $userId,
                'menu_id' => $menu->id,
            ]);
            $favorited = true;
            $message = $menu->nama . ' disimpan ke favorit.';
        }

        if ($request->expectsJson()) {
            return response()->json([
                'favorited' => $favorited,
                'message' => $message,
                'count' => auth()->user()->favorites()->count(),
            ]);
        }

        return back()->with('success', $message);
    }
}
