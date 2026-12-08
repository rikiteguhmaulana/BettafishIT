<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Pesanan</title>
</head>
<body style="margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f0f4f8;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color: #f0f4f8; padding: 40px 0;">
        <tr>
            <td align="center">
                <table role="presentation" width="520" cellpadding="0" cellspacing="0" style="background-color: #ffffff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 24px rgba(0,0,0,0.06);">
                    <!-- Header -->
                    <tr>
                        <td style="background: linear-gradient(135deg, #0c4a6e 0%, #0369a1 50%, #0284c7 100%); padding: 32px 40px; text-align: center;">
                            <div style="margin-bottom: 8px;">
                                <img src="{{ $message->embed(public_path('storage/logo/logo_bettafishit.png')) }}" alt="BettafishIT Logo" style="height: 40px; width: 40px; border-radius: 50%; object-fit: cover;">
                            </div>
                            <p style="color: #bae6fd; font-size: 12px; margin: 6px 0 0; letter-spacing: 2px; text-transform: uppercase;">Premium Betta Fish Store</p>
                        </td>
                    </tr>

                    <!-- Status Banner -->
                    <tr>
                        <td style="padding: 0;">
                            @if($type === 'pending')
                                <div style="background: linear-gradient(135deg, #fef3c7, #fde68a); padding: 20px 40px; text-align: center;">
                                    <p style="color: #92400e; font-size: 14px; font-weight: 700; margin: 0;">🕐 Menunggu Pembayaran</p>
                                </div>
                            @elseif($type === 'paid')
                                <div style="background: linear-gradient(135deg, #dcfce7, #bbf7d0); padding: 20px 40px; text-align: center;">
                                    <p style="color: #166534; font-size: 14px; font-weight: 700; margin: 0;">✅ Pembayaran Berhasil</p>
                                </div>
                            @elseif($type === 'shipped')
                                <div style="background: linear-gradient(135deg, #dbeafe, #bfdbfe); padding: 20px 40px; text-align: center;">
                                    <p style="color: #1e40af; font-size: 14px; font-weight: 700; margin: 0;">🚚 Pesanan Sedang Dikirim</p>
                                </div>
                            @elseif($type === 'completed')
                                <div style="background: linear-gradient(135deg, #dcfce7, #bbf7d0); padding: 20px 40px; text-align: center;">
                                    <p style="color: #166534; font-size: 14px; font-weight: 700; margin: 0;">🎉 Pesanan Telah Selesai</p>
                                </div>
                            @endif
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="padding: 36px 40px;">
                            <p style="color: #334155; font-size: 14px; line-height: 1.7; margin: 0 0 20px;">
                                Halo <strong style="color: #0c4a6e;">{{ $order->user->name ?? 'Pelanggan' }}</strong>,
                            </p>

                            @if($type === 'pending')
                                <p style="color: #64748b; font-size: 14px; line-height: 1.7; margin: 0 0 20px;">
                                    Pesanan Anda telah berhasil dibuat! Silakan segera lakukan pembayaran agar pesanan dapat diproses.
                                </p>
                            @elseif($type === 'paid')
                                <p style="color: #64748b; font-size: 14px; line-height: 1.7; margin: 0 0 20px;">
                                    Terima kasih! Pembayaran Anda telah kami terima. Pesanan Anda sekarang sedang dalam tahap persiapan untuk dikirim.
                                </p>
                            @elseif($type === 'shipped')
                                <p style="color: #64748b; font-size: 14px; line-height: 1.7; margin: 0 0 20px;">
                                    Kabar gembira! Pesanan Anda sedang dalam perjalanan menuju alamat tujuan.
                                </p>
                            @elseif($type === 'completed')
                                <p style="color: #64748b; font-size: 14px; line-height: 1.7; margin: 0 0 20px;">
                                    Terima kasih telah berbelanja di <strong style="color: #0c4a6e;">BetafishIT</strong>! Pesanan Anda telah selesai. Kami harap Anda puas dengan layanan dan produk kami.
                                </p>
                            @endif

                            <!-- Order Info Box -->
                            <div style="background-color: #f8fafc; border-radius: 12px; padding: 24px; margin: 20px 0; border: 1px solid #e2e8f0;">
                                <table width="100%" cellpadding="0" cellspacing="0">
                                    <tr>
                                        <td style="padding: 6px 0;">
                                            <span style="color: #94a3b8; font-size: 11px; text-transform: uppercase; letter-spacing: 1px;">ID Pesanan</span><br>
                                            <span style="color: #0c4a6e; font-size: 15px; font-weight: 700;">#{{ $order->external_id ?: str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</span>
                                        </td>
                                        <td style="padding: 6px 0; text-align: right;">
                                            <span style="color: #94a3b8; font-size: 11px; text-transform: uppercase; letter-spacing: 1px;">Total</span><br>
                                            <span style="color: #0c4a6e; font-size: 15px; font-weight: 700;">{{ $order->formatted_total }}</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="2" style="padding-top: 12px; border-top: 1px solid #e2e8f0;">
                                            <span style="color: #94a3b8; font-size: 11px; text-transform: uppercase; letter-spacing: 1px;">Penerima</span><br>
                                            <span style="color: #334155; font-size: 13px; font-weight: 600;">{{ $order->recipient_name }} — {{ $order->recipient_phone }}</span>
                                        </td>
                                    </tr>

                                    @if($type === 'shipped' && $order->resi_number)
                                        <tr>
                                            <td colspan="2" style="padding-top: 16px;">
                                                <div style="background: linear-gradient(135deg, #eff6ff, #dbeafe); border-radius: 10px; padding: 16px; border: 1px solid #93c5fd;">
                                                    <span style="color: #1e40af; font-size: 11px; text-transform: uppercase; letter-spacing: 1px; font-weight: 600;">📦 Nomor Resi</span><br>
                                                    <span style="color: #1e3a5f; font-size: 18px; font-weight: 900; letter-spacing: 2px; font-family: 'Courier New', monospace;">{{ $order->resi_number }}</span>
                                                    <br>
                                                    <span style="color: #64748b; font-size: 11px;">Kurir: {{ strtoupper($order->courier_code ?? 'JNE') }}</span>
                                                </div>
                                            </td>
                                        </tr>
                                    @endif
                                </table>
                            </div>

                            <!-- Action Button -->
                            <div style="text-align: center; margin: 28px 0;">
                                @if($type === 'pending' && $order->payment_url)
                                    <a href="{{ $order->payment_url }}" style="display: inline-block; background: linear-gradient(135deg, #f59e0b, #d97706); color: #ffffff; text-decoration: none; padding: 14px 36px; border-radius: 12px; font-size: 14px; font-weight: 700; letter-spacing: 0.5px;">
                                        💳 Bayar Sekarang
                                    </a>
                                @elseif($type === 'paid')
                                    <a href="{{ route('orders.show', $order->id) }}" style="display: inline-block; background: linear-gradient(135deg, #059669, #047857); color: #ffffff; text-decoration: none; padding: 14px 36px; border-radius: 12px; font-size: 14px; font-weight: 700; letter-spacing: 0.5px;">
                                        🛍️ Lihat Pesanan
                                    </a>
                                @elseif($type === 'shipped')
                                    <a href="{{ url('/tracking') }}" style="display: inline-block; background: linear-gradient(135deg, #0284c7, #0369a1); color: #ffffff; text-decoration: none; padding: 14px 36px; border-radius: 12px; font-size: 14px; font-weight: 700; letter-spacing: 0.5px;">
                                        📍 Lacak Paket
                                    </a>
                                @elseif($type === 'completed')
                                    <a href="{{ route('orders.show', $order->id) }}" style="display: inline-block; background: linear-gradient(135deg, #059669, #047857); color: #ffffff; text-decoration: none; padding: 14px 36px; border-radius: 12px; font-size: 14px; font-weight: 700; letter-spacing: 0.5px;">
                                        🛍️ Lihat Pesanan
                                    </a>
                                @endif
                            </div>

                            <p style="color: #94a3b8; font-size: 12px; line-height: 1.6; margin: 20px 0 0; text-align: center;">
                                Terima kasih telah berbelanja di BettafishIT!
                            </p>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #f8fafc; padding: 20px 40px; text-align: center; border-top: 1px solid #e2e8f0;">
                            <p style="color: #94a3b8; font-size: 11px; margin: 0;">
                                &copy; {{ date('Y') }} BettafishIT — Premium Betta Fish Store
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
