<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request, $categorySlug = null)
    {
        $query = Product::where('is_archived', false)
            ->with('category')
            ->withSum(['orderItems as sold_count' => function($query) {
                $query->whereHas('order', function($q) {
                    $q->whereIn('status', ['processing', 'shipped', 'completed']);
                });
            }], 'qty');

        // Search
        if ($request->search) {
            $searchTerm = strtolower($request->search);
            $query->whereRaw('LOWER(name) LIKE ?', ["%{$searchTerm}%"]);
        }

        // Category Filter
        if ($categorySlug) {
            $category = Category::where('slug', $categorySlug)->firstOrFail();
            $query->where('category_id', $category->id);
        }

        // Sorting
        switch ($request->sort) {
            case 'terlaris':
                $query->orderBy('sold_count', 'desc');
                break;
            case 'terbaru':
                $query->latest();
                break;
            case 'termurah':
                $query->orderBy('price', 'asc');
                break;
            case 'termahal':
                $query->orderBy('price', 'desc');
                break;
            default:
                $query->latest();
                break;
        }

        $products = $query->paginate(12)->withQueryString();
        $categories = Category::withCount(['products' => function($q) {
            $q->where('is_archived', false);
        }])->get();
        $currentCategory = $categorySlug ? ($category ?? null) : null;

        return view('products.index', compact('products', 'categories', 'currentCategory'));
    }

    public function show($slug)
    {
        $product = Product::where('slug', $slug)
            ->where('is_archived', false)
            ->with('category')
            ->withSum(['orderItems as sold_count' => function($query) {
                $query->whereHas('order', function($q) {
                    $q->whereIn('status', ['processing', 'shipped', 'completed']);
                });
            }], 'qty')
            ->firstOrFail();

        // Load variants if live product
        if ($product->is_live_product) {
            $product->load(['variants' => function($q) {
                $q->orderBy('slot_number');
            }]);
        }

        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('is_archived', false)
            ->withSum(['orderItems as sold_count' => function($query) {
                $query->whereHas('order', function($q) {
                    $q->whereIn('status', ['processing', 'shipped', 'completed']);
                });
            }], 'qty')
            ->take(4)
            ->get();

        if ($product->is_live_product) {
            $minPrice = $product->variants()->min('price') ?: $product->price;
            $maxPrice = $product->variants()->max('price') ?: $product->price;
            
            return view('products.show', compact('product', 'relatedProducts', 'minPrice', 'maxPrice'));
        }

        return view('products.show', compact('product', 'relatedProducts'));
    }

    public function getSlotStatus($slug)
    {
        \Log::info("Fetching slots for product: {$slug}");
        $product = Product::where('slug', $slug)->firstOrFail();
        
        if (!$product->is_live_product) {
             \Log::warning("Product {$slug} is not a live product");
             return response()->json([]);
        }

        $variants = $product->variants()
            ->select('slot_number', 'status', 'price')
            ->get();
        
        \Log::info("Found " . $variants->count() . " variants for product: {$slug}");

        $effectivePrice = $product->discount_price ?? $product->price;

        $data = $variants->map(function ($item) use ($effectivePrice) {
                return [
                    'slot_number' => (int)$item->slot_number,
                    'status' => $item->status,
                    'price' => (float)($item->price > 0 ? $item->price : $effectivePrice)
                ];
            });
 
        return response()->json($data);
    }

    public function checkVoucher(Request $request)
    {
        $request->validate([
            'voucher_code' => 'required|string',
            'product_id' => 'required|exists:products,id',
        ]);

        $voucher = \App\Models\Voucher::where('code', $request->voucher_code)
            ->where('is_active', true)
            ->first();

        if (!$voucher) {
            return response()->json(['valid' => false, 'message' => 'Voucher tidak ditemukan atau tidak aktif.']);
        }

        // Check Global Quota
        if ($voucher->quantity !== null && $voucher->used_count >= $voucher->quantity) {
             return response()->json(['valid' => false, 'message' => 'Kuota voucher telah habis.']);
        }

        // Check User Limit
        if (auth()->check()) {
            $userUsage = \App\Models\Order::where('user_id', auth()->id())
                ->where('voucher_code', $voucher->code)
                ->where('status', '!=', 'cancelled') // Optional: ignore cancelled orders
                ->count();
            
            if ($userUsage >= $voucher->limit_per_user) {
                return response()->json(['valid' => false, 'message' => 'Anda telah mencapai batas penggunaan voucher ini.']);
            }
        }

        $product = Product::with('category')->find($request->product_id);

        // Logic: Voucher only for Fish categories
        // Assuming Fish categories have slugs: ikan-cupang, ikan-guppy, ikan-molly
        // OR we can check if category name contains "Ikan"
        $isFish = \Illuminate\Support\Str::contains(strtolower($product->category->name ?? ''), 'ikan') ||
                  \Illuminate\Support\Str::contains(strtolower($product->category->slug ?? ''), 'ikan');

        if (!$isFish) {
            return response()->json([
                'valid' => false, 
                'message' => 'Voucher ini hanya berlaku untuk produk Ikan Hias, bukan ' . ($product->category->name ?? 'produk ini') . '.'
            ]);
        }

        // Additional check: Minimum purchase? (Check against product price just for info, though real check is on subtotal)
        if ($product->price < $voucher->min_purchase) {
             // We can allow it if they buy multiple, so just warn or allow. 
             // But for single product context, maybe just say valid.
             // Let's validity strictly based on Category for now as requested.
        }

        // Auto-apply to session
        session(['voucher_code' => $voucher->code]);

        return response()->json([
            'valid' => true, 
            'message' => "Voucher Valid! Diskon {$voucher->discount_label} ({$voucher->title}). Voucher akan otomatis digunakan saat checkout."
        ]);
    }
}
