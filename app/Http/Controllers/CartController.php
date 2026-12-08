<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        $cartItems = [];
        $total = 0;

        foreach ($cart as $key => $item) {
            // Cart key format: "{id}" or "{id}_slot_{slot_number}"
            $productId = $item['product_id'] ?? $key; // Fallback for old sessions or simple keys
            
            $product = Product::where('is_archived', false)->find($productId);
            if ($product) {
                $effectivePrice = $product->discount_price ?? $product->price;
                $slotNumber = $item['slot_number'] ?? null;
                
                // Validate if slot is still available (optional: just display, validation on checkout)
                $isSlotAvailable = true;
                if ($slotNumber) {
                     $variant = ProductVariant::where('product_id', $product->id)
                        ->where('slot_number', $slotNumber)
                        ->first();
                     if ($variant) {
                         if ($variant->status !== 'available') {
                             $isSlotAvailable = false;
                         }
                         if ($variant->price) {
                             $effectivePrice = $variant->price;
                         }
                     } else {
                         $isSlotAvailable = false;
                     }
                }

                $cartItems[] = [
                    'key' => $key,
                    'product' => $product,
                    'qty' => $item['qty'],
                    'subtotal' => $effectivePrice * $item['qty'],
                    'slot_number' => $slotNumber,
                    'is_slot_available' => $isSlotAvailable,
                ];
                $total += $effectivePrice * $item['qty'];
            }
        }

        return view('cart.index', compact('cartItems', 'total'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'qty' => 'nullable|integer|min:1',
            'slot_number' => 'nullable|integer',
            'voucher_code' => 'nullable|string'
        ]);

        if ($request->filled('voucher_code')) {
            session(['voucher_code' => $request->voucher_code]);
        }

        $product = Product::where('is_archived', false)->findOrFail($request->product_id);
        $qty = $request->qty ?? 1;
        $slotNumber = $request->slot_number;

        // Logic for Live Product
        if ($product->is_live_product) {
            if (!$slotNumber) {
                return back()->with('error', 'Silakan pilih nomor slot/kode ikan.');
            }

            // Check availability
            $variant = ProductVariant::where('product_id', $product->id)
                ->where('slot_number', $slotNumber)
                ->where('status', 'available')
                ->first();

            if (!$variant) {
                return back()->with('error', "Kode #{$slotNumber} sudah tidak tersedia/terjual.");
            }

            // For live products, qty is always 1 per slot
            $qty = 1;
            $cartKey = "{$product->id}_slot_{$slotNumber}";
        } else {
            // Normal Product
            if ($product->stock < $qty) {
                return back()->with('error', 'Stok tidak mencukupi.');
            }
            $cartKey = $product->id;
        }

        $cart = session()->get('cart', []);

        if (isset($cart[$cartKey])) {
            $item = $cart[$cartKey];
            if (!$product->is_live_product) {
                $item['qty'] += $qty;
            } elseif (!$request->has('direct_checkout')) {
                return back()->with('error', 'Item ini sudah ada di keranjang Anda.');
            }
            unset($cart[$cartKey]);
            $cart = [$cartKey => $item] + $cart;
        } else {
            $cart = [$cartKey => [
                'product_id' => $product->id,
                'qty' => $qty,
                'slot_number' => $slotNumber
            ]] + $cart;
        }

        session()->put('cart', $cart);
        session()->put('last_added_key', $cartKey); 

        if ($request->has('direct_checkout')) {
             return redirect()->route('checkout.index', ['items' => $cartKey]);
        }

        return back()->with('success', 'Produk berhasil ditambahkan ke keranjang!');
    }

    public function update(Request $request)
    {
        $request->validate([
            'product_id' => 'required', // Can be composite key now, so just required
            'qty' => 'required|integer|min:1',
        ]);

        $cart = session()->get('cart', []);
        $key = $request->cart_key ?? $request->product_id; // Support both names if view not updated yet? No, view needs update.

        // If composite key wasn't passed, try to find it? 
        // Actually, we should update the view to pass the cart 'key' instead of just product_id.
        // For now let's assume 'product_id' param might contain the key if we updated the view.
        // But the previous view sent 'product_id' as simple ID. 
        // We need to update the view to send the cart Key.
        // I will assume the view sends 'cart_key' in the future update.
         
        // Fallback for old view submission
        if (!isset($request->cart_key) && isset($cart[$request->product_id])) {
            $key = $request->product_id;
        } elseif (isset($request->cart_key)) {
            $key = $request->cart_key;
        }

        if (isset($cart[$key])) {
            // Check if it's a live product slot
            if (isset($cart[$key]['slot_number'])) {
                // Cannot update qty for live product slots
                return back()->with('error', 'Jumlah item untuk produk live tidak bisa diubah (1 item per kode).');
            }
            
            $cart[$key]['qty'] = $request->qty;
            session()->put('cart', $cart);
        }

        return back()->with('success', 'Keranjang berhasil diperbarui.');
    }

    public function remove($id)
    {
        // $id here is the cart key (which might be "12" or "12_slot_5")
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return back()->with('success', 'Produk berhasil dihapus dari keranjang.');
    }
}
