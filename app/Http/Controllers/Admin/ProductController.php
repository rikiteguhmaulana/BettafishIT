<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category')->withCount(['variants as available_slots_count' => function($q) {
            $q->where('status', 'available');
        }, 'variants as sold_slots_count' => function($q) {
            $q->where('status', 'sold');
        }])->withSum(['orderItems as sold_sum' => function($query) {
            $query->whereHas('order', function($q) {
                $q->whereIn('status', ['processing', 'shipped', 'completed']);
            });
        }], 'qty');

        $filter = $request->get('filter', 'live');

        if ($filter == 'live') {
            $query->where('is_archived', false)->where('stock', '>', 0);
        } elseif ($filter == 'habis') {
            $query->where('is_archived', false)->where('stock', 0);
        } elseif ($filter == 'archived') {
            $query->where('is_archived', true);
        }

        $products = $query->latest()->paginate(15)->withQueryString();
        
        return view('admin.products.index', compact('products', 'filter'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $rules = [
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0',
            'weight' => 'required|integer|min:1',
            'packing_cost' => 'nullable|numeric|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'images.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_featured' => 'nullable|boolean',
            'is_live_product' => 'nullable|boolean',
        ];

        // Jika produk live, validasi jumlah slot
        if ($request->has('is_live_product')) {
            $rules['live_slot_count'] = 'required|integer|min:1|max:50';
        } else {
            $rules['stock'] = 'required|integer|min:0';
        }

        $request->validate($rules);

        $data = $request->except('image');
        $data['slug'] = Str::slug($request->name) . '-' . Str::random(5);
        $data['is_featured'] = $request->has('is_featured');
        $data['is_live_product'] = $request->has('is_live_product');

        if ($data['is_live_product']) {
            $data['live_slot_count'] = $request->live_slot_count;
            $data['stock'] = $request->live_slot_count; // Stok = jumlah slot
        }

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product = Product::create($data);

        // Handle gallery images
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $imageFile) {
                $path = $imageFile->store('products/gallery', 'public');
                $product->images()->create([
                    'image_path' => $path,
                    'sort_order' => $index
                ]);

                // Set first gallery image as main image if no main image uploaded
                if (!$product->image && $index === 0) {
                    $product->update(['image' => $path]);
                }
            }
        }

        // Generate slot untuk produk live
        if ($product->is_live_product) {
            $this->generateSlots($product, $product->live_slot_count);
        }

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil ditambahkan!');
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        $product->load('variants');
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $rules = [
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0',
            'weight' => 'required|integer|min:1',
            'packing_cost' => 'nullable|numeric|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'images.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_featured' => 'nullable|boolean',
            'is_live_product' => 'nullable|boolean',
        ];

        if ($request->has('is_live_product')) {
            $rules['live_slot_count'] = 'required|integer|min:1|max:50';
        } else {
            $rules['stock'] = 'required|integer|min:0';
        }

        $request->validate($rules);

        $data = $request->except('image');
        $data['is_featured'] = $request->has('is_featured');
        $data['is_live_product'] = $request->has('is_live_product');

        if ($data['is_live_product']) {
            $data['live_slot_count'] = $request->live_slot_count;
            // Update stok berdasarkan slot yang tersedia
            $data['stock'] = ProductVariant::where('product_id', $product->id)->where('status', 'available')->count();

            // Jika jumlah slot berubah, sesuaikan
            $oldSlotCount = $product->live_slot_count ?? 0;
            $newSlotCount = (int)$request->live_slot_count;

            if ($newSlotCount > $oldSlotCount) {
                // Tambahkan slot baru
                $defaultPrice = $product->discount_price ?? $product->price;
                for ($i = $oldSlotCount + 1; $i <= $newSlotCount; $i++) {
                    ProductVariant::create([
                        'product_id' => $product->id,
                        'slot_number' => $i,
                        'price' => $defaultPrice,
                        'status' => 'available',
                    ]);
                }
                $data['stock'] = ProductVariant::where('product_id', $product->id)->where('status', 'available')->count();
            }
        } else {
            $data['live_slot_count'] = null;
            // Jika berubah dari live ke non-live, hapus semua slot yang available
            if ($product->is_live_product) {
                $product->variants()->where('status', 'available')->delete();
            }
        }

        if ($request->hasFile('image')) {
            if ($product->image && \Storage::disk('public')->exists($product->image)) {
                \Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        // Handle gallery image deletions
        if ($request->has('delete_images')) {
            foreach ($request->delete_images as $imgId) {
                if ($imgId === 'main') {
                    if (!$request->hasFile('image')) {
                        if ($product->image && \Storage::disk('public')->exists($product->image)) {
                            \Storage::disk('public')->delete($product->image);
                        }
                        $product->update(['image' => null]);
                    }
                } else {
                    $img = $product->images()->find($imgId);
                    if ($img) {
                        if (\Storage::disk('public')->exists($img->image_path)) {
                            \Storage::disk('public')->delete($img->image_path);
                        }
                        $img->delete();
                    }
                }
            }
        }

        // Handle gallery images
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $imageFile) {
                $path = $imageFile->store('products/gallery', 'public');
                $product->images()->create([
                    'image_path' => $path,
                    'sort_order' => $product->images()->count() + $index
                ]);
            }
        }

        // Fallback: if no main image, take first from gallery
        if (!$product->image && $product->images()->exists()) {
            $firstGallery = $product->images()->first();
            $product->update(['image' => $firstGallery->image_path]);
            $firstGallery->delete();
        }

        // Sinkronisasi harga slot yang tersedia jika harga utama berubah
        if ($product->is_live_product) {
            $effectivePrice = $product->discount_price ?? $product->price;
            $product->variants()->where('status', 'available')->update(['price' => $effectivePrice]);
        }

        // Update variant prices if provided (manual override from grid)
        if ($product->is_live_product && $request->has('variants')) {
            foreach ($request->variants as $variantData) {
                if (isset($variantData['id'])) {
                    $updateData = [];
                    if (isset($variantData['price'])) {
                        $updateData['price'] = $variantData['price'];
                    }
                    
                    if (!empty($updateData)) {
                        ProductVariant::where('id', $variantData['id'])->update($updateData);
                    }
                }
            }
        }

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil diperbarui!');
    }

    public function destroy(Product $product)
    {
        if ($product->image && \Storage::disk('public')->exists($product->image)) {
            \Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil dihapus!');
    }

    public function archive(Product $product)
    {
        $product->update(['is_archived' => true]);
        return back()->with('success', 'Produk berhasil diarsipkan!');
    }

    public function restore(Product $product)
    {
        $product->update(['is_archived' => false]);
        return back()->with('success', 'Produk berhasil dimunculkan kembali!');
    }

    /**
     * Reset satu slot kembali ke available
     */
    public function resetSlot(Product $product, $slotNumber)
    {
        $variant = ProductVariant::where('product_id', $product->id)
            ->where('slot_number', $slotNumber)
            ->firstOrFail();

        $variant->update([
            'status' => 'available',
            'purchased_by_user_id' => null,
        ]);

        // Update stok produk
        $product->update([
            'stock' => $product->variants()->where('status', 'available')->count(),
        ]);

        return back()->with('success', "Slot Kode #{$slotNumber} berhasil direset!");
    }

    /**
     * Reset semua slot kembali ke available
     */
    public function resetAllSlots(Product $product)
    {
        $product->variants()->update([
            'status' => 'available',
            'purchased_by_user_id' => null,
        ]);

        $product->update([
            'stock' => $product->variants()->count(),
        ]);

        return back()->with('success', 'Semua slot berhasil direset!');
    }

    /**
     * Generate slot untuk produk live
     */
    private function generateSlots(Product $product, int $count)
    {
        $slots = [];
        $defaultPrice = $product->discount_price ?? $product->price;
        for ($i = 1; $i <= $count; $i++) {
            $slots[] = [
                'product_id' => $product->id,
                'slot_number' => $i,
                'price' => $defaultPrice,
                'status' => 'available',
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        ProductVariant::insert($slots);
    }
}
