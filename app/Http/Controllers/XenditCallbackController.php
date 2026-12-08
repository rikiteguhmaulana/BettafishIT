<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class XenditCallbackController extends Controller
{
    public function handle(Request $request)
    {
        $callbackToken = $request->header('x-callback-token');

        if ($callbackToken !== config('services.xendit.callback_token')) {
            Log::warning('Xendit callback: Invalid token');
            return response()->json(['message' => 'Invalid token'], 403);
        }

        $externalId = $request->input('external_id');
        $status = $request->input('status');

        Log::info('Xendit Callback Received:', $request->all());
        Log::info("External ID: {$externalId}, Status: {$status}");

        if (!$externalId) {
            return response()->json(['message' => 'External ID missing'], 400);
        }

        $order = Order::where('external_id', $externalId)->first();

        if (!$order) {
            Log::warning('Xendit callback: Order not found for external_id ' . $externalId);
            return response()->json(['message' => 'Order not found'], 404);
        }

        if ($status === 'PAID') {
            $order->update([
                'payment_status' => 'paid',
                'status' => 'processing',
                'paid_at' => now(),
            ]);

            // Kirim email notifikasi 'Pembayaran Berhasil'
            if ($order->user && $order->user->email) {
                \Illuminate\Support\Facades\Mail::to($order->user->email)->queue(new \App\Mail\OrderStatusMail($order, 'paid'));
            }

            // Increment Voucher Usage
            if ($order->voucher_code) {
                \App\Models\Voucher::where('code', $order->voucher_code)->increment('used_count');
                Log::info('Xendit callback: Voucher quota decremented for order #' . $order->id);
            }

            Log::info('Xendit callback: Order #' . $order->id . ' marked as paid');
        }

        return response()->json(['message' => 'Callback processed']);
    }
}
