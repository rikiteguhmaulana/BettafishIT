<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Mail\OrderStatusMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with('user')->latest();

        // Filter Status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Pencarian (Invoice, Nama, Email, Phone)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('external_id', 'like', "%{$search}%")
                  ->orWhere('id', 'like', "%{$search}%")
                  ->orWhere('recipient_name', 'like', "%{$search}%")
                  ->orWhere('recipient_phone', 'like', "%{$search}%")
                  ->orWhereHas('user', function($qu) use ($search) {
                      $qu->where('name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                  });
            });
        }

        $orders = $query->paginate(10)->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    public function show($id)
    {
        $order = Order::with(['user', 'items.product'])->findOrFail($id);
        
        // Mark as seen by admin when detail is opened
        if (!$order->is_seen_by_admin) {
            $order->update(['is_seen_by_admin' => true]);
        }

        $trackingData = null;
        if ($order->status === 'shipped' && $order->resi_number && $order->courier_code) {
            $binderbyte = new \App\Services\BinderbyteService();
            $trackingData = $binderbyte->trackPackage($order->courier_code, $order->resi_number);
        }

        return view('admin.orders.show', compact('order', 'trackingData'));
    }

    public function print($id)
    {
        $order = Order::with(['user', 'items.product'])->findOrFail($id);
        return view('admin.orders.invoice', compact('order'));
    }

    public function updateResi(Request $request, $id)
    {
        $request->validate([
            'courier_code' => 'required|string',
            'resi_number' => 'required|string',
        ]);

        $order = Order::with('user')->findOrFail($id);
        $order->update([
            'courier_code' => $request->courier_code,
            'resi_number' => $request->resi_number,
            'status' => 'shipped',
        ]);

        // Kirim email notifikasi 'Pesanan Dikirim' dengan nomor resi
        if ($order->user && $order->user->email) {
            Mail::to($order->user->email)->queue(new OrderStatusMail($order, 'shipped'));
        }

        return back()->with('success', 'Nomor resi berhasil disimpan! Status order diubah ke Dikirim.');
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,shipped,completed,cancelled',
        ]);

        $order = Order::findOrFail($id);
        
        $oldStatus = $order->status;
        $newStatus = $request->status;

        if ($newStatus === 'cancelled' && $oldStatus !== 'cancelled') {
            return $this->cancel($id);
        }

        // Quota Management for manual status changes
        if ($order->voucher_code) {
            $takenStatuses = ['processing', 'shipped', 'completed'];
            if ($oldStatus === 'pending' && in_array($newStatus, $takenStatuses)) {
                \App\Models\Voucher::where('code', $order->voucher_code)->increment('used_count');
            } elseif (in_array($oldStatus, $takenStatuses) && $newStatus === 'pending') {
                \App\Models\Voucher::where('code', $order->voucher_code)->decrement('used_count');
            }
        }

        if ($newStatus === 'completed' && $oldStatus !== 'completed') {
            $order->completed_at = now();
        }

        $order->update(['status' => $request->status]);

        return back()->with('success', 'Status order berhasil diperbarui!');
    }

    public function cancel($id)
    {
        $order = Order::with('items.product')->findOrFail($id);

        if ($order->status === 'cancelled') {
            return back()->with('info', 'Pesanan sudah dibatalkan sebelumnya.');
        }

        try {
            \DB::transaction(function () use ($order) {
                // Return Stock
                foreach ($order->items as $item) {
                    $item->product->increment('stock', $item->qty);
                }

                // Return Voucher Quota only if it was previously taken (not pending)
                if ($order->voucher_code && $order->status !== 'pending') {
                    $voucher = \App\Models\Voucher::where('code', $order->voucher_code)->first();
                    if ($voucher) {
                        $voucher->decrement('used_count');
                    }
                }

                $order->update(['status' => 'cancelled']);
            });

            return back()->with('success', 'Pesanan berhasil dibatalkan dan stok telah dikembalikan.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal membatalkan pesanan: ' . $e->getMessage());
        }
    }
}
