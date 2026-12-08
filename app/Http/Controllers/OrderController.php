<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function show($id)
    {
        $order = Order::where('user_id', auth()->id())
            ->with(['items.product', 'user'])
            ->findOrFail($id);

        $trackingData = null;
        if ($order->status === 'shipped' && $order->resi_number && $order->courier_code) {
            $binderbyte = new \App\Services\BinderbyteService();
            $trackingData = $binderbyte->trackPackage($order->courier_code, $order->resi_number);
        }

        return view('orders.show', compact('order', 'trackingData'));
    }

    public function print($id)
    {
        $order = Order::where('user_id', auth()->id())
            ->with('items.product')
            ->findOrFail($id);

        return view('admin.orders.invoice', compact('order'));
    }

    public function checkPaymentStatus($id)
    {
        $order = Order::where('user_id', auth()->id())->findOrFail($id);

        if ($order->payment_status === 'paid') {
            return redirect()->back()->with('success', 'Pesanan sudah dibayar.');
        }

        if (!$order->external_id) {
             return redirect()->back()->with('error', 'Invoice belum dibuat untuk pesanan ini.');
        }

        $xenditService = new \App\Services\XenditService();
        $invoice = $xenditService->getInvoice($order->external_id);

        if ($invoice && ($invoice['status'] === 'PAID' || $invoice['status'] === 'SETTLED')) {
            $order->update([
                'payment_status' => 'paid',
                'status' => 'processing', // Auto-move to processing
                'paid_at' => now(),
            ]);

            // Kirim email notifikasi 'Pembayaran Berhasil'
            if ($order->user && $order->user->email) {
                \Illuminate\Support\Facades\Mail::to($order->user->email)->queue(new \App\Mail\OrderStatusMail($order, 'paid'));
            }

            // Increment Voucher Usage
            if ($order->voucher_code) {
                \App\Models\Voucher::where('code', $order->voucher_code)->increment('used_count');
            }
            return redirect()->back()->with('success', 'Pembayaran berhasil diverifikasi! Status pesanan diperbarui.');
        }

        return redirect()->back()->with('info', 'Status pembayaran saat ini: ' . ($invoice['status'] ?? 'UNKNOWN'));
    }

    public function cancel($id)
    {
        $order = Order::where('user_id', auth()->id())
            ->where('status', 'pending')
            ->findOrFail($id);

        try {
            \DB::transaction(function () use ($order) {
                // Return Stock
                foreach ($order->items as $item) {
                    $item->product->increment('stock', $item->qty);
                }

                $order->update(['status' => 'cancelled']);
            });

            return redirect()->route('orders.index')->with('success', 'Pesanan berhasil dibatalkan dan stok telah dikembalikan.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal membatalkan pesanan: ' . $e->getMessage());
        }
    }

    public function pay($id)
    {
        $order = Order::where('user_id', auth()->id())
            ->where('status', 'pending')
            ->findOrFail($id);

        $xenditService = new \App\Services\XenditService();
        
        // Cek status invoice lama jika ada external_id
        if ($order->external_id) {
            $invoice = $xenditService->getInvoice($order->external_id);
            
            // Jika invoice masih aktif (PENDING), langsung arahkan ke URL yang ada
            if ($invoice && $invoice['status'] === 'PENDING') {
                return redirect($order->payment_url);
            }
        }

        // Jika invoice tidak ditemukan, EXPIRED, atau belum ada, buat baru
        $paymentUrl = $xenditService->createInvoice($order);

        if ($paymentUrl) {
            return redirect($paymentUrl);
        }

        return redirect()->back()->with('error', 'Gagal membuat tautan pembayaran baru. Silakan coba lagi nanti.');
    }

    public function complete($id)
    {
        $order = Order::where('user_id', auth()->id())
            ->where('status', 'shipped')
            ->findOrFail($id);

        $order->update([
            'status' => 'completed',
            'completed_at' => now(),
        ]);

        // Kirim email notifikasi 'Pesanan Selesai'
        if ($order->user && $order->user->email) {
            \Illuminate\Support\Facades\Mail::to($order->user->email)->queue(new \App\Mail\OrderStatusMail($order, 'completed'));
        }

        return redirect()->back()->with('success', 'Pesanan telah selesai. Terima kasih telah berbelanja!');
    }
}
