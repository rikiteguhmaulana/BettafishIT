<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\Expense;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalOrders = Order::count();
        $totalRevenue = Order::where('payment_status', 'paid')->sum('total_price');
        $totalProducts = Product::count();
        $totalCustomers = User::where('role', 'user')->count();
        $totalExpenses = Expense::sum('amount');
        $netRevenue = $totalRevenue - $totalExpenses;
        
        $recentOrders = Order::with('user')->latest()->take(5)->get();
        $pendingOrders = Order::where('status', 'pending')->count();

        // Produk Terlaris
        $topProducts = Product::withSum(['orderItems as sold_count' => function($query) {
                $query->whereHas('order', function($q) {
                    $q->whereIn('status', ['processing', 'shipped', 'completed']);
                });
            }], 'qty')
            ->orderByDesc('sold_count')
            ->take(5)
            ->get();

        // Data Grafik Penjualan (30 Hari Terakhir)
        $salesData = Order::where('payment_status', 'paid')
            ->where('created_at', '>=', now()->subDays(30))
            ->selectRaw('DATE(created_at) as date, SUM(total_price) as total')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $chartLabels = $salesData->pluck('date')->map(fn($date) => date('d M', strtotime($date)))->toArray();
        $chartValues = $salesData->pluck('total')->toArray();

        return view('admin.dashboard', compact(
            'totalOrders', 'totalRevenue', 'totalProducts',
            'totalCustomers', 'recentOrders', 'pendingOrders',
            'totalExpenses', 'netRevenue', 'topProducts',
            'chartLabels', 'chartValues'
        ));
    }
}
