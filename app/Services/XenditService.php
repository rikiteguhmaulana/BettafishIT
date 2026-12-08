<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class XenditService
{
    protected $secretKey;
    protected $baseUrl = 'https://api.xendit.co/v2/invoices';

    public function __construct()
    {
        $this->secretKey = config('services.xendit.secret_key');
    }

    public function createInvoice(Order $order)
    {
        $externalId = 'INV-' . strtoupper(Str::random(8)) . '-' . $order->id;

        try {
            $response = Http::withBasicAuth($this->secretKey, '')
                ->post($this->baseUrl, [
                    'external_id' => $externalId,
                    'amount' => $order->shipping_payment_type === 'cod'
                        ? $order->total_price  // COD: ongkir dibayar ke kurir terpisah
                        : $order->total_price + $order->shipping_cost,  // Prepaid: ongkir included
                    'payer_email' => $order->user->email,
                    'description' => 'Pembayaran Order #' . $order->id . ' - BetafishIT'
                        . ($order->shipping_payment_type === 'cod' ? ' (Ongkir COD)' : ''),
                    'success_redirect_url' => route('orders.show', $order->id),
                    'failure_redirect_url' => route('orders.show', $order->id),
                ]);

            if ($response->successful()) {
                $data = $response->json();
                $order->update([
                    'external_id' => $externalId,
                    'payment_url' => $data['invoice_url'],
                ]);
                return $data['invoice_url'];
            }

            \Illuminate\Support\Facades\Log::error('Xendit API Error: ' . $response->body());
            return null;
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Xendit Exception: ' . $e->getMessage());
            return null;
        }
    }

    public function getInvoice($id)
    {
        try {
            $response = Http::withBasicAuth($this->secretKey, '')
                ->get($this->baseUrl . '/' . $id);

            if ($response->successful()) {
                return $response->json();
            }
            return null;
        } catch (\Exception $e) {
            return null;
        }
    }
}
