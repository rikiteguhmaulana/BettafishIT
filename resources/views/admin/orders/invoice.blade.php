<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice - {{ $order->external_id ?? 'INV-'.$order->id }}</title>
    <style>
        @page { size: A4; margin: 10mm; }
        body { font-family: 'Inter', system-ui, -apple-system, sans-serif; color: #1a1a1a; line-height: 1.3; margin: 0; padding: 0; background: #fff; font-size: 13px; }
        .invoice-box { max-width: 800px; margin: auto; }
        .header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 20px; padding-bottom: 15px; border-bottom: 2px solid #f3f4f6; }
        .brand { font-size: 20px; font-weight: 800; color: #0ea5e9; text-transform: uppercase; letter-spacing: 1px; }
        .invoice-title { font-size: 24px; font-weight: 900; color: #111827; margin: 0; text-align: right; }
        .details-grid { display: grid; grid-template-cols: 1fr 1fr; gap: 20px; margin-bottom: 20px; }
        .section-title { font-size: 10px; font-weight: 700; color: #6b7280; text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 8px; }
        .info-card { background: #f9fafb; padding: 15px; rounded: 8px; border: 1px solid #f3f4f6; }
        .info-text { font-size: 12px; margin: 2px 0; color: #374151; }
        .info-bold { font-weight: 700; color: #111827; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th { text-align: left; font-size: 11px; font-weight: 700; color: #6b7280; text-transform: uppercase; padding: 8px; border-bottom: 2px solid #e5e7eb; }
        td { padding: 10px 8px; font-size: 12px; border-bottom: 1px solid #f3f4f6; }
        .item-name { font-weight: 600; color: #111827; }
        .item-meta { font-size: 11px; color: #6b7280; margin-top: 2px; }
        .totals-container { margin-left: auto; width: 250px; }
        .total-row { display: flex; justify-content: space-between; padding: 4px 0; font-size: 12px; color: #4b5563; }
        .grand-total { font-size: 16px; font-weight: 800; color: #0ea5e9; border-top: 2px solid #e5e7eb; margin-top: 6px; padding-top: 8px; }
        .footer { margin-top: 30px; padding-top: 15px; border-top: 2px solid #f3f4f6; text-align: center; }
        .footer-text { font-size: 10px; color: #9ca3af; margin: 2px 0; }
        .status-badge { display: inline-block; padding: 3px 10px; border-radius: 9999px; font-size: 9px; font-weight: 700; text-transform: uppercase; margin-top: 6px; }
        .paid { background: #d1fae5; color: #065f46; }
        .unpaid { background: #ffedd5; color: #9a3412; }
        @media print {
            .no-print { display: none; }
            body { -webkit-print-color-adjust: exact; }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="invoice-box">
        <div class="header">
            <div>
                <img src="{{ public_path('storage/logo/logo_bettafishit.png') }}" alt="BettafishIT Logo" style="height: 40px; width: 40px; border-radius: 50%; object-fit: cover;">
                <div style="font-size: 11px; color: #6b7280; margin-top: 2px;">Premium Ornamental Fish & Supplies</div>
            </div>
            <div>
                <h1 class="invoice-title">INVOICE</h1>
                <div style="text-align: right; font-size: 12px; color: #6b7280; margin-top: 4px;">
                    #{{ $order->external_id ?? 'INV-'.str_pad($order->id, 4, '0', STR_PAD_LEFT) }}<br>
                    {{ $order->created_at->format('d M Y') }}
                </div>
            </div>
        </div>

        <div class="details-grid">
            <div class="info-card">
                <div class="section-title">Tagihan Dari</div>
                <div class="info-text info-bold">BettafishIT Admin</div>
                <div class="info-text">Majalengka, Jawa Barat</div>
                <div class="info-text">+62 812-3456-7890</div>
            </div>
            <div class="info-card">
                <div class="section-title">Tagihan Untuk</div>
                <div class="info-text info-bold">{{ $order->user->name }}</div>
                <div class="info-text">{{ $order->user->email }}</div>
                <div class="info-text">{{ $order->user->phone }}</div>
                <div class="info-text" style="margin-top: 6px; font-size: 11px; color: #6b7280;">
                    {{ $order->user->shipping_address ?? 'Ambil di Toko' }}
                </div>
            </div>
        </div>

        <div class="details-grid" style="margin-bottom: 15px; grid-template-cols: 2fr 1fr;">
            <div>
                <div class="section-title">Status Pembayaran</div>
                <div class="status-badge {{ $order->payment_status === 'paid' ? 'paid' : 'unpaid' }}">
                    {{ $order->payment_status === 'paid' ? 'LUNAS' : 'BELUM BAYAR' }}
                </div>
            </div>
            <div style="text-align: right;">
                <div class="section-title">Metode Pengiriman</div>
                <div class="info-text info-bold text-ocean-600" style="text-transform: uppercase;">
                    {{ $order->shipping_method === 'delivery' ? 'Layanan Antar' : 'Ambil di Toko' }}
                </div>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Item Deskripsi</th>
                    <th style="text-align: center;">Jml</th>
                    <th style="text-align: right;">Harga</th>
                    <th style="text-align: right;">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                <tr>
                    <td>
                        <div class="item-name">{{ $item->product->name }}</div>
                        <div class="item-meta">Ornamental Fish</div>
                    </td>
                    <td style="text-align: center;">{{ $item->qty }}</td>
                    <td style="text-align: right;">{{ number_format($item->price, 0, ',', '.') }}</td>
                    <td style="text-align: right; font-weight: 700;">{{ number_format($item->price * $item->qty, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="totals-container">
            <div class="total-row">
                <span>Subtotal</span>
                <span class="info-bold">Rp {{ number_format($order->total_price + $order->discount_amount, 0, ',', '.') }}</span>
            </div>
            @if($order->discount_amount > 0)
            <div class="total-row" style="color: #ef4444;">
                <span>Diskon Voucher</span>
                <span class="info-bold">-Rp {{ number_format($order->discount_amount, 0, ',', '.') }}</span>
            </div>
            @endif
            <div class="total-row">
                <span>Ongkos Kirim {{ $order->shipping_payment_type === 'cod' ? '(Bayar ditempat)' : '' }}</span>
                <span class="info-bold">Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
            </div>
            <div class="total-row grand-total">
                <span>Total Pembayaran</span>
                <span>Rp {{ number_format($order->shipping_payment_type === 'cod' ? $order->total_price : ($order->total_price + $order->shipping_cost), 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="footer">
            <p class="info-bold" style="color: #111827; margin-bottom: 5px;">Terima kasih atas pesanan Anda!</p>
            <p class="footer-text">BettafishIT - Platform Ikan Hias Majalengka</p>
        </div>
        
        <div class="no-print" style="margin-top: 30px; text-align: center;">
            <button onclick="window.print()" style="padding: 8px 24px; background: #0ea5e9; color: white; border: none; border-radius: 6px; cursor: pointer; font-weight: 600; font-size: 12px;">Print Sekarang</button>
        </div>
    </div>
</body>
</html>
