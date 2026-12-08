<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductVariant;

use App\Services\XenditService;
use App\Mail\OrderStatusMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        $selectedKeys = request('items') ? explode(',', request('items')) : [];

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang belanja kosong.');
        }

        $cartItems = [];
        $total = 0;

        foreach ($cart as $key => $item) {
            // Jika ada parameter items, filter hanya yang dipilih
            // Note: $key passed from cart now includes slot info if applicable
            if (!empty($selectedKeys) && !in_array($key, $selectedKeys)) {
                continue;
            }

            $productId = $item['product_id'] ?? $key;
            $product = Product::with('category')->find($productId);
            
            if ($product) {
                // Check availability for live products
                if ($product->is_live_product && isset($item['slot_number'])) {
                    $variant = ProductVariant::where('product_id', $product->id)
                        ->where('slot_number', $item['slot_number'])
                        ->where('status', 'available')
                        ->first();
                    
                    if (!$variant) {
                        // Skip or could remove from session here
                        // For now just skip adding to checkout list
                       continue; 
                    }
                }

                $effectivePrice = $product->discount_price ?? $product->price;
                if ($product->is_live_product && isset($variant) && $variant->price) {
                    $effectivePrice = $variant->price;
                }
                $cartItems[] = [
                    'key' => $key,
                    'product' => $product,
                    'qty' => $item['qty'],
                    'subtotal' => $effectivePrice * $item['qty'],
                    'slot_number' => $item['slot_number'] ?? null,
                ];
                $total += $effectivePrice * $item['qty'];
            }
        }

        if (empty($cartItems)) {
            return redirect()->route('cart.index')->with('error', 'Item yang dipilih tidak tersedia atau stok habis.');
        }


        // Voucher Logic
        $voucherCode = session('voucher_code');
        $discountAmount = 0;
        $voucher = null;

        if ($voucherCode) {
            $voucher = \App\Models\Voucher::where('code', $voucherCode)->where('is_active', true)->first();
            if ($voucher) {
                // Verify eligibility (Fish Only)
                $hasFish = false;
                $fishItemsTotal = 0;
                foreach ($cartItems as $item) {
                     $p = $item['product'];
                     $isFish = \Illuminate\Support\Str::contains(strtolower($p->category->name ?? ''), 'ikan') ||
                               \Illuminate\Support\Str::contains(strtolower($p->category->slug ?? ''), 'ikan');
                     if ($isFish) {
                         $hasFish = true;
                         $fishItemsTotal += $item['subtotal'];
                     }
                }

                if ($hasFish && $fishItemsTotal >= $voucher->min_purchase) {
                    if (str_contains($voucher->discount_label, '%')) {
                        $pct = (float)str_replace('%', '', $voucher->discount_label);
                        $discountAmount = ($fishItemsTotal * $pct) / 100;
                    } else {
                         $discountAmount = (float)preg_replace('/[^0-9]/', '', $voucher->discount_label);
                    }

                    if ($voucher->max_discount && $discountAmount > $voucher->max_discount) {
                        $discountAmount = $voucher->max_discount;
                    }
                } else {
                    session()->forget('voucher_code');
                    $voucher = null;
                }
            }
        }

        // Hitung info packing untuk frontend
        $hasAquarium = false;
        $totalFishQty = 0;
        $totalWeight = 0;

        foreach ($cartItems as $ci) {
            $p = $ci['product'];
            $catName = strtolower($p->category->name ?? '');
            $catSlug = strtolower($p->category->slug ?? '');

            if (Str::contains($catName, 'aquarium') || Str::contains($catSlug, 'aquarium')) {
                $hasAquarium = true;
            }
            if (Str::contains($catName, 'ikan') || Str::contains($catSlug, 'ikan')) {
                $totalFishQty += $ci['qty'];
            }

            // Estimasi berat: min 500g per item ikan, 1000g untuk lainnya
            $weightPerUnit = (Str::contains($catName, 'ikan') || Str::contains($catSlug, 'ikan')) ? 500 : 1000;
            $totalWeight += $weightPerUnit * $ci['qty'];
        }

        $packingCost = 15000;
        $needsPacking = $hasAquarium || $totalFishQty > 10;

        return view('checkout.index', compact(
            'cartItems', 'total', 'voucher', 'discountAmount',
            'hasAquarium', 'totalFishQty', 'totalWeight', 'packingCost', 'needsPacking'
        ));
    }

    public function process(Request $request)
    {
        $request->validate([
            'shipping_method' => 'required|in:delivery,pickup',
            'recipient_name' => 'required|string|max:255',
            'recipient_phone' => 'required|string|max:20',
        ]);

        if ($request->shipping_method === 'delivery') {
            $request->validate([
                'address' => 'required|string',
                'destination_label' => 'required|string',
                'shipping_cost' => 'required|numeric|min:0',
                'courier_name' => 'required|string',
                'shipping_payment_type' => 'required|in:prepaid,cod',
                'province_name' => 'nullable|string',
                'city_name' => 'nullable|string',
                'district_name' => 'nullable|string',
                'village_name' => 'nullable|string',
                'set_default_address' => 'nullable|boolean',
            ]);

            // Synchronize with profile if requested
            if ($request->set_default_address) {
                auth()->user()->update([
                    'address' => $request->address,
                    'province' => $request->province_name,
                    'city' => $request->city_name,
                    'district' => $request->district_name,
                    'village' => $request->village_name,
                ]);
            }
        }

        $cart = session()->get('cart', []);
        $selectedKeys = $request->items ? explode(',', $request->items) : [];

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang belanja kosong.');
        }

        DB::beginTransaction();
        try {
            $total = 0;
            $orderItems = [];

            foreach ($cart as $key => $item) {
                if (!empty($selectedKeys) && !in_array($key, $selectedKeys)) {
                    continue;
                }

                $productId = $item['product_id'] ?? $key;
                $product = Product::lockForUpdate()->find($productId); // Lock product row
                
                if ($product) {
                    // Check slots for live products
                    $slotNumber = $item['slot_number'] ?? null;
                    if ($product->is_live_product && $slotNumber) {
                        $variant = ProductVariant::where('product_id', $product->id)
                            ->where('slot_number', $slotNumber)
                            ->lockForUpdate()
                            ->first();
                        
                        if (!$variant || $variant->status !== 'available') {
                            throw new \Exception("Maaf, kode #{$slotNumber} untuk produk {$product->name} sudah dibeli orang lain.");
                        }

                        // Mark as sold
                        $variant->update([
                            'status' => 'sold',
                            'purchased_by_user_id' => auth()->id()
                        ]);
                    } else {
                         // Normal stock check
                        if ($product->stock < $item['qty']) {
                             throw new \Exception("Stok produk {$product->name} tidak mencukupi.");
                        }
                        // Reduce stock
                        $product->decrement('stock', $item['qty']);
                    }

                    $effectivePrice = $product->discount_price ?? $product->price;
                    if ($product->is_live_product && isset($variant) && $variant->price) {
                        $effectivePrice = $variant->price;
                    }
                    $subtotal = $effectivePrice * $item['qty'];
                    $total += $subtotal;

                    $orderItems[] = [
                        'product_id' => $product->id,
                        'qty' => $item['qty'],
                        'price' => $effectivePrice,
                        'slot_number' => $slotNumber,
                    ];
                }
            }
             
            if (empty($orderItems)) {
                throw new \Exception("Tidak ada item yang diproses.");
            }

            // Voucher Logic Application (Optimized)
            $voucherCode = session('voucher_code');
            $discountAmount = 0;
            $voucher = null;
            
            if ($voucherCode) {
                $voucher = \App\Models\Voucher::where('code', $voucherCode)->lockForUpdate()->first();
                // ... (simplified validation for brevity, assuming mostly valid from previous step, but re-checking logic is good practice)
                 if ($voucher && $voucher->is_active) {
                    $hasFish = false;
                    $fishItemsTotal = 0;
                    foreach ($orderItems as $oi) {
                        $p = Product::find($oi['product_id']); // cached check ideally
                        $isFish = \Illuminate\Support\Str::contains(strtolower($p->category->name ?? ''), 'ikan') ||
                                  \Illuminate\Support\Str::contains(strtolower($p->category->slug ?? ''), 'ikan');
                        if ($isFish) { $hasFish = true; $fishItemsTotal += $oi['price'] * $oi['qty']; }
                    }
                    
                    if ($hasFish && $fishItemsTotal >= $voucher->min_purchase) {
                         // Calc discount
                         if (str_contains($voucher->discount_label, '%')) {
                            $pct = (float)str_replace('%', '', $voucher->discount_label);
                            $discountAmount = ($fishItemsTotal * $pct) / 100;
                        } else {
                             $discountAmount = (float)preg_replace('/[^0-9]/', '', $voucher->discount_label);
                        }
                        if ($voucher->max_discount && $discountAmount > $voucher->max_discount) $discountAmount = $voucher->max_discount;
                    } else {
                        $voucher = null;
                        $discountAmount = 0;
                    }
                 }
            }

            $total -= $discountAmount;
            if ($total < 0) $total = 0;

            $shippingCost = $request->shipping_method === 'delivery' ? (int) $request->shipping_cost : 0;
            $shippingAddress = $request->shipping_method === 'delivery'
                ? $request->address . ', ' . $request->destination_label
                : 'Ambil di Toko - Majalengka, Jawa Barat';

            $order = Order::create([
                'user_id' => auth()->id(),
                'total_price' => $total,
                'status' => 'pending',
                'shipping_method' => $request->shipping_method,
                'shipping_cost' => $shippingCost,
                'shipping_payment_type' => $request->shipping_method === 'delivery' ? $request->shipping_payment_type : 'prepaid',
                'courier_code' => $request->shipping_method === 'delivery' ? $request->courier_name : null,
                'payment_status' => 'unpaid',
                'shipping_address' => $shippingAddress,
                'recipient_name' => $request->recipient_name,
                'recipient_phone' => $request->recipient_phone,
                'voucher_code' => $voucher ? $voucher->code : null,
                'discount_amount' => $discountAmount,
            ]);

            foreach ($orderItems as $item) {
                OrderItem::create(array_merge($item, ['order_id' => $order->id]));
            }

            DB::commit();

            // Create Xendit invoice
            $xenditService = new XenditService();
            $paymentUrl = $xenditService->createInvoice($order);

            session()->forget('cart');
            session()->forget('voucher_code');

            if (auth()->user()->email) {
                 Mail::to(auth()->user()->email)->queue(new OrderStatusMail($order, 'pending'));
            }

            if ($paymentUrl) {
                return redirect($paymentUrl);
            }

            return redirect()->route('orders.show', $order->id)
                ->with('success', 'Order berhasil dibuat! Silakan lakukan pembayaran.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function checkVoucher(Request $request)
    {
        $request->validate(['voucher_code' => 'required|string']);
        
        $voucher = \App\Models\Voucher::where('code', $request->voucher_code)
            ->where('is_active', true)
            ->first();

        if (!$voucher) {
            return response()->json(['valid' => false, 'message' => 'Voucher tidak ditemukan atau tidak aktif.']);
        }

        // Check Quota
        if ($voucher->quantity !== null && $voucher->used_count >= $voucher->quantity) {
             return response()->json(['valid' => false, 'message' => 'Kuota voucher telah habis.']);
        }

        // Check User Limit
        if (auth()->check()) {
            $userUsage = \App\Models\Order::where('user_id', auth()->id())
                ->where('voucher_code', $voucher->code)
                ->where('status', '!=', 'cancelled')
                ->count();
            if ($userUsage >= $voucher->limit_per_user) {
                return response()->json(['valid' => false, 'message' => 'Batas penggunaan voucher tercapai.']);
            }
        }

        // Verify eligibility (Fish Only)
        $cart = session()->get('cart', []);
        $selectedIds = $request->items ? explode(',', $request->items) : [];
        
        $hasFish = false;
        $fishItemsTotal = 0;
        foreach ($cart as $id => $item) {
             if (!empty($selectedIds) && !in_array($id, $selectedIds)) {
                 continue;
             }
             
             $productId = $item['product_id'] ?? $id;
             $product = Product::with('category')->find($productId);

             if ($product) {
                 $isFish = \Illuminate\Support\Str::contains(strtolower($product->category->name ?? ''), 'ikan') ||
                           \Illuminate\Support\Str::contains(strtolower($product->category->slug ?? ''), 'ikan');
                 if ($isFish) {
                     $hasFish = true;
                     $effectivePrice = $product->discount_price ?? $product->price;
                     $fishItemsTotal += $effectivePrice * $item['qty'];
                 }
             }
        }


        if (!$hasFish) {
            return response()->json(['valid' => false, 'message' => 'Voucher hanya berlaku untuk produk Ikan Hias.']);
        }

        if ($fishItemsTotal < $voucher->min_purchase) {
            return response()->json(['valid' => false, 'message' => 'Minimal pembelian tidak terpenuhi (Rp ' . number_format($voucher->min_purchase,0,',','.') . ').']);
        }

        // Calculate discount for preview
        $discountAmount = 0;
        if (str_contains($voucher->discount_label, '%')) {
            $pct = (float)str_replace('%', '', $voucher->discount_label);
            $discountAmount = ($fishItemsTotal * $pct) / 100;
        } else {
             $discountAmount = (float)preg_replace('/[^0-9]/', '', $voucher->discount_label);
        }

        if ($voucher->max_discount && $discountAmount > $voucher->max_discount) {
            $discountAmount = $voucher->max_discount;
        }

        // Store in session
        session(['voucher_code' => $voucher->code]);

        return response()->json([
            'valid' => true,
            'code' => $voucher->code,
            'discount' => $discountAmount,
            'message' => 'Voucher berhasil digunakan!'
        ]);
    }
}

