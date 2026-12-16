<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\User;
use App\Models\Voucher;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPendapatan = (float) Order::where('status', '!=', 'dibatalkan')
            ->where(function ($q) {
                $q->where('status_pembayaran', 'lunas')
                    ->orWhere(function ($cod) {
                        $cod->where('metode_pembayaran', 'cod')
                            ->where('status', 'selesai');
                    });
            })
            ->sum('total_harga');

        $pendapatanHariIni = (float) Order::whereDate('created_at', Carbon::today())
            ->where('status', '!=', 'dibatalkan')
            ->where(function ($q) {
                $q->where('status_pembayaran', 'lunas')
                    ->orWhere(function ($cod) {
                        $cod->where('metode_pembayaran', 'cod')
                            ->where('status', 'selesai');
                    });
            })
            ->sum('total_harga');

        $pesananHariIni = Order::whereDate('created_at', Carbon::today())->count();
        $totalPesanan = Order::count();
        $pesananPerluProses = Order::whereIn('status', ['pending', 'menunggu', 'diproses'])->count();
        $pembayaranMenunggu = Order::where('status_pembayaran', 'menunggu_verifikasi')->count();

        $menuAktif = Menu::where('tersedia', true)->count();
        $totalMenu = Menu::count();
        $voucherAktif = Voucher::where('is_active', true)->count();
        $totalPelanggan = User::where('role', '!=', 'admin')->count();

        $chartDays = collect();
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $dayOrders = Order::whereDate('created_at', $date)
                ->where('status', '!=', 'dibatalkan');

            $chartDays->push([
                'label' => $date->translatedFormat('D'),
                'date' => $date->format('d M'),
                'orders_count' => (clone $dayOrders)->count(),
                'revenue' => (float) (clone $dayOrders)
                    ->where(function ($q) {
                        $q->where('status_pembayaran', 'lunas')
                            ->orWhere(function ($cod) {
                                $cod->where('metode_pembayaran', 'cod')
                                    ->where('status', 'selesai');
                            });
                    })
                    ->sum('total_harga'),
            ]);
        }

        $maxRevenue = max(1, (float) $chartDays->max('revenue'));

        $topMenus = OrderDetail::select('menu_id', DB::raw('SUM(jumlah) as total_terjual'), DB::raw('SUM(subtotal) as total_omzet'))
            ->with('menu')
            ->whereHas('order', fn ($q) => $q->where('status', '!=', 'dibatalkan'))
            ->groupBy('menu_id')
            ->orderByDesc('total_terjual')
            ->take(5)
            ->get();

        $pendingOrders = Order::with('user')
            ->where(function ($q) {
                $q->whereIn('status', ['pending', 'menunggu', 'diproses'])
                    ->orWhere('status_pembayaran', 'menunggu_verifikasi');
            })
            ->latest()
            ->take(6)
            ->get();

        return view('admin.dashboard', compact(
            'totalPendapatan',
            'pendapatanHariIni',
            'pesananHariIni',
            'totalPesanan',
            'pesananPerluProses',
            'pembayaranMenunggu',
            'menuAktif',
            'totalMenu',
            'voucherAktif',
            'totalPelanggan',
            'chartDays',
            'maxRevenue',
            'topMenus',
            'pendingOrders'
        ));
    }
}
