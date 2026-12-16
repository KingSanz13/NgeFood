<?php

use App\Http\Controllers\AddressController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\MenuController as AdminMenuController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\VoucherController as AdminVoucherController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;
use App\Models\Menu;
use App\Models\Voucher;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

Route::get('/', function () {
    $quickBuyMenus = Schema::hasTable('menus')
        ? Menu::where('tersedia', true)
            ->whereIn('nama', ['Chicken Burger', 'Chicken Pizza', 'Chicken Rice', 'Special Dessert', 'Salads', 'Egg Masala', 'Fried Fish'])
            ->get(['id', 'nama'])
        : collect();

    $featuredMenus = Schema::hasTable('menus')
        ? Menu::where('tersedia', true)
            ->when(Schema::hasTable('reviews'), fn ($q) => $q->withAvg('reviews', 'rating')->withCount('reviews'))
            ->orderByDesc('is_featured')
            ->latest()
            ->take(6)
            ->get()
        : collect();

    $activeVouchers = Schema::hasTable('vouchers')
        ? Voucher::where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
            })
            ->take(3)
            ->get()
        : collect();

    $totalAvailableMenus = Schema::hasTable('menus')
        ? Menu::where('tersedia', true)->count()
        : 0;

    return view('welcome', compact('featuredMenus', 'activeVouchers', 'totalAvailableMenus', 'quickBuyMenus'));
});

Route::get('/dashboard', function () {
    $user = auth()->user();

    // Admin punya dashboard sendiri
    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    $recentOrders = $user->orders()->with('details.menu')->latest()->take(4)->get();
    $activeOrder = $user->orders()
        ->with('details.menu')
        ->whereIn('status', ['pending', 'menunggu', 'diproses', 'dikirim'])
        ->latest()
        ->first();

    $stats = [
        'total_orders' => $user->orders()->count(),
        'active_orders' => $user->orders()->whereIn('status', ['pending', 'menunggu', 'diproses', 'dikirim'])->count(),
        'favorites_count' => $user->favorites()->count(),
        'total_spent' => (float) $user->orders()->where('status', '!=', 'dibatalkan')->sum('total_harga'),
    ];

    $favoriteMenus = $user->favoriteMenus()
        ->where('tersedia', true)
        ->withAvg('reviews', 'rating')
        ->take(4)
        ->get();

    $recommendedMenus = Menu::where('tersedia', true)
        ->withAvg('reviews', 'rating')
        ->withSum('orderDetails', 'jumlah')
        ->orderByDesc('is_featured')
        ->orderByDesc('order_details_sum_jumlah')
        ->take(4)
        ->get();

    $activeVouchers = Voucher::where('is_active', true)
        ->where(function ($q) {
            $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
        })
        ->take(2)
        ->get();

    return view('dashboard', compact(
        'recentOrders',
        'activeOrder',
        'stats',
        'favoriteMenus',
        'recommendedMenus',
        'activeVouchers'
    ));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::post('/addresses', [AddressController::class, 'store'])->name('addresses.store');
    Route::patch('/addresses/{address}/default', [AddressController::class, 'setDefault'])->name('addresses.default');
    Route::delete('/addresses/{address}', [AddressController::class, 'destroy'])->name('addresses.destroy');

    Route::get('/menus', [MenuController::class, 'index'])->name('menus.index');
    Route::post('/favorites/{menu}/toggle', [FavoriteController::class, 'toggle'])->name('favorites.toggle');

    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::get('/cart/summary', [CartController::class, 'summary'])->name('cart.summary');
    Route::post('/cart/voucher', [CartController::class, 'applyVoucher'])->name('cart.voucher.apply');
    Route::delete('/cart/voucher', [CartController::class, 'removeVoucher'])->name('cart.voucher.remove');
    Route::post('/cart/{menu}', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/cart/{menu}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{menu}', [CartController::class, 'remove'])->name('cart.remove');

    // Riwayat pesanan khusus user yang sedang login
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
    Route::post('/orders/{order}/bukti', [OrderController::class, 'uploadBukti'])->name('orders.bukti');
    Route::post('/orders/{order}/reorder', [OrderController::class, 'reorder'])->name('orders.reorder');
    Route::patch('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
    Route::get('/orders/{order}/receipt', [OrderController::class, 'receipt'])->name('orders.receipt');
    Route::post('/orders/{order}/reviews/{menu}', [ReviewController::class, 'store'])->name('orders.reviews.store');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::resource('menus', AdminMenuController::class)->except('show');
    Route::patch('/menus/{menu}/toggle', [AdminMenuController::class, 'toggle'])->name('menus.toggle');

    Route::resource('vouchers', AdminVoucherController::class)->except('show');
    Route::patch('/vouchers/{voucher}/toggle', [AdminVoucherController::class, 'toggle'])->name('vouchers.toggle');

    // Pengelolaan pesanan khusus admin
    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.updateStatus');
    Route::patch('/orders/{order}/payment', [AdminOrderController::class, 'updatePayment'])->name('orders.updatePayment');
});

require __DIR__.'/auth.php';
