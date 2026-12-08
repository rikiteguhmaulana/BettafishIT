<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderStatusMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $order;
    public $type;

    public function __construct(Order $order, string $type)
    {
        $this->order = $order;
        $this->type = $type;
    }

    public function envelope()
    {
        $subjects = [
            'pending' => 'Pesanan Menunggu Pembayaran - BetafishIT',
            'paid' => 'Pembayaran Pesanan Berhasil - BetafishIT',
            'shipped' => 'Pesanan Anda Sedang Dikirim - BetafishIT',
            'completed' => 'Pesanan Telah Selesai - BetafishIT',
        ];

        return new Envelope(
            subject: $subjects[$this->type] ?? 'Update Status Pesanan - BetafishIT',
        );
    }

    public function content()
    {
        return new Content(
            view: 'emails.order-status',
        );
    }
}
