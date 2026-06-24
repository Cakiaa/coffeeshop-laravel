<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $paidCount = Order::where('payment_status', 'paid')->count();

        // --- Kartu statistik ---
        $omzetTotal = (float) Order::where('payment_status', 'paid')->sum('total_amount');
        $omzetBulan = (float) Order::where('payment_status', 'paid')
            ->whereMonth('paid_at', now()->month)->whereYear('paid_at', now()->year)->sum('total_amount');
        $omzetBulanLalu = (float) Order::where('payment_status', 'paid')
            ->whereMonth('paid_at', now()->subMonth()->month)->whereYear('paid_at', now()->subMonth()->year)->sum('total_amount');
        $growth = $omzetBulanLalu > 0 ? round((($omzetBulan - $omzetBulanLalu) / $omzetBulanLalu) * 100, 1) : null;

        $stats = [
            'omzet_total' => $omzetTotal,
            'omzet_bulan' => $omzetBulan,
            'growth' => $growth,
            'pesanan' => Order::count(),
            'pesanan_baru' => Order::where('order_status', 'pending')->count(),
            'lunas' => $paidCount,
            'pelanggan' => User::where('role', 'customer')->count(),
            'produk' => Product::count(),
            'aov' => $paidCount ? round($omzetTotal / $paidCount) : 0, // rata-rata nilai order
        ];

        // --- Tren penjualan 14 hari ---
        $days = collect();
        for ($i = 13; $i >= 0; $i--) {
            $d = now()->subDays($i)->toDateString();
            $days->put($d, ['label' => Carbon::parse($d)->format('d/m'), 'omzet' => 0, 'orders' => 0]);
        }
        $rows = Order::where('payment_status', 'paid')
            ->where('paid_at', '>=', now()->subDays(13)->startOfDay())
            ->selectRaw('DATE(paid_at) as d, SUM(total_amount) as omzet, COUNT(*) as c')
            ->groupBy('d')->get();
        foreach ($rows as $r) {
            if ($days->has($r->d)) {
                $days->put($r->d, ['label' => Carbon::parse($r->d)->format('d/m'), 'omzet' => (float) $r->omzet, 'orders' => (int) $r->c]);
            }
        }
        $chart = [
            'labels' => $days->pluck('label')->values(),
            'omzet' => $days->pluck('omzet')->values(),
            'orders' => $days->pluck('orders')->values(),
        ];

        // --- Komposisi status pesanan ---
        $statusCounts = Order::selectRaw('order_status, COUNT(*) as c')->groupBy('order_status')->pluck('c', 'order_status');
        $statusOrder = ['pending', 'processing', 'shipped', 'completed', 'cancelled'];
        $statusData = collect($statusOrder)->map(fn ($s) => (int) ($statusCounts[$s] ?? 0));

        // --- Metode pembayaran ---
        $methodCounts = Order::where('payment_status', 'paid')
            ->selectRaw('payment_method, COUNT(*) as c')->groupBy('payment_method')->pluck('c', 'payment_method');

        // --- Top produk terlaris ---
        $topProducts = OrderItem::select('product_name', DB::raw('SUM(quantity) as qty'), DB::raw('SUM(subtotal) as revenue'))
            ->whereIn('order_id', Order::where('payment_status', 'paid')->pluck('id'))
            ->groupBy('product_name')->orderByDesc('qty')->limit(5)->get();

        // --- Stok menipis ---
        $lowStock = Product::where('is_active', true)->where('stock', '<=', 15)->orderBy('stock')->limit(6)->get();

        // --- Pesanan terbaru ---
        $recent = Order::orderByDesc('id')->limit(6)->get();

        return view('admin.dashboard', compact(
            'stats', 'chart', 'statusData', 'statusOrder', 'methodCounts', 'topProducts', 'lowStock', 'recent'
        ));
    }
}
