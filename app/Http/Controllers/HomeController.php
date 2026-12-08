<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // 1. Ambil produk yang ditandai 'Featured' dan masih ada stok
        $featuredCount = 8;
        $featuredProducts = Product::where('is_featured', true)
            ->where('is_archived', false)
            ->where('stock', '>', 0)
            ->withSum(['orderItems as sold_count' => function($query) {
                $query->whereHas('order', function($q) {
                    $q->whereIn('status', ['processing', 'shipped', 'completed']);
                });
            }], 'qty')
            ->latest()
            ->take($featuredCount)
            ->get();

        // 2. Jika produk featured yang ada stok kurang dari target, ambil dari produk lain yang terlaris
        if ($featuredProducts->count() < $featuredCount) {
            $remaining = $featuredCount - $featuredProducts->count();
            $excludeIds = $featuredProducts->pluck('id')->toArray();

            $backfillProducts = Product::whereNotIn('id', $excludeIds)
                ->where('is_archived', false)
                ->where('stock', '>', 0)
                ->withSum(['orderItems as sold_count' => function($query) {
                    $query->whereHas('order', function($q) {
                        $q->whereIn('status', ['processing', 'shipped', 'completed']);
                    });
                }], 'qty')
                ->orderByDesc('sold_count')
                ->latest()
                ->take($remaining)
                ->get();

            $featuredProducts = $featuredProducts->concat($backfillProducts);
        }
        $categories = Category::withCount('products')->get();
        $vouchers = \App\Models\Voucher::where('is_active', true)->get();
        return view('home', compact('featuredProducts', 'categories', 'vouchers'));
    }
}
