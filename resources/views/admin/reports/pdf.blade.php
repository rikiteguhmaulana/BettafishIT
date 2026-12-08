<!DOCTYPE html>
<html>
<head>
    <title>Laporan Penjualan - BettafishIT</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; margin-bottom: 30px; }
        .header h1 { margin: 0; color: #0c4a6e; }
        .summary { margin-bottom: 30px; }
        .summary table { width: 100%; border-collapse: collapse; }
        .summary td { padding: 10px; border: 1px solid #e2e8f0; }
        .table { width: 100%; border-collapse: collapse; }
        .table th { background: #f8fafc; text-align: left; padding: 10px; border: 1px solid #e2e8f0; font-size: 11px; }
        .table td { padding: 10px; border: 1px solid #e2e8f0; vertical-align: top; }
        .footer { margin-top: 50px; text-align: right; font-size: 10px; color: #94a3b8; }
        .badge { padding: 2px 8px; border-radius: 999px; font-size: 9px; font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Laporan Penjualan BettafishIT</h1>
        <p>Periode: {{ $startDate ?? '-' }} s/d {{ $endDate ?? '-' }}</p>
        <p>Status: {{ $status == 'all' ? 'Semua' : ucfirst($status) }}</p>
    </div>

    <div class="summary">
        <table>
            <tr>
                <td><strong>Total Pendapatan:</strong><br>Rp {{ number_format($totalRevenue, 0, ',', '.') }}</td>
                <td><strong>Total Pesanan:</strong><br>{{ $orders->count() }}</td>
            </tr>
        </table>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>No. Invoice</th>
                <th>Nama Pelanggan</th>
                <th>Total Pembayaran</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
            <tr>
                <td>{{ $order->created_at->format('d/m/Y') }}</td>
                <td>{{ $order->external_id ?? 'ORDER-' . $order->id }}</td>
                <td>{{ $order->user->name ?? '-' }}</td>
                <td>Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                <td>{{ ucfirst($order->status) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada: {{ now()->format('d/m/Y H:i') }}
    </div>
</body>
</html>
