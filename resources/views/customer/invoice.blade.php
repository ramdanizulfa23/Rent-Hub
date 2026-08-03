<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Invoice RENT-{{ $rental->id }}</title>
    <style>
        body { font-family: DejaVu Sans, Arial, Helvetica, sans-serif; color: #222; }
        .header { display:flex; justify-content:space-between; margin-bottom:20px }
        .logo { font-size:20px; font-weight:700 }
        .meta { text-align:right }
        table { width:100%; border-collapse:collapse; margin-top:20px }
        th, td { padding:8px; border:1px solid #ddd }
        .right { text-align:right }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">RentHub</div>
        <div class="meta">
            <div>Invoice: RENT-{{ $rental->id }}</div>
            <div>Tanggal: {{ \Carbon\Carbon::parse($rental->created_at)->format('d M Y') }}</div>
            <div>Status: {{ ucfirst($rental->status) }}</div>
        </div>
    </div>

    <div>
        <strong>Penyewa</strong><br>
        {{ $rental->user->name }}<br>
        {{ $rental->user->email }}<br>
        {{ $rental->user->phone ?? '' }}
    </div>

    <div style="margin-top:16px">
        <strong>Vendor</strong><br>
        {{ $rental->item->seller->store_name ?? $rental->item->seller->user->name ?? 'Vendor' }}<br>
        {{ $rental->item->seller->user->email ?? '' }}
    </div>

    <table>
        <thead>
            <tr>
                <th>Item</th>
                <th>Harga / Hari</th>
                <th>Durasi (hari)</th>
                <th class="right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $rental->item->name }}</td>
                <td class="right">Rp {{ number_format($rental->item->price_per_day ?? ($rental->total_price / max(1, $rental->duration_days)), 0, ',', '.') }}</td>
                <td class="right">{{ $rental->duration_days }}</td>
                <td class="right">Rp {{ number_format($rental->total_price, 0, ',', '.') }}</td>
            </tr>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="3" class="right">Total</th>
                <th class="right">Rp {{ number_format($rental->total_price, 0, ',', '.') }}</th>
            </tr>
            <tr>
                <td colspan="4">Metode Pembayaran: {{ ucfirst($rental->payment_method ?? 'N/A') }} | Payment status: {{ ucfirst($rental->payment_status ?? 'N/A') }}</td>
            </tr>
        </tfoot>
    </table>

    <p style="margin-top:20px; font-size:12px; color:#666">Terima kasih telah menggunakan RentHub. Simpan nota ini sebagai bukti transaksi.</p>
</body>
</html>