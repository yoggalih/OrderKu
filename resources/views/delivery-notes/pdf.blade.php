<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #222;
        }

        h2 {
            text-align: center;
            margin-bottom: 5px;
        }

        .muted {
            color: #666;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 9px;
        }

        th {
            background: #f1f5f9;
        }

        .right {
            text-align: right;
        }

        .center {
            text-align: center;
        }

        .total {
            text-align: right;
            margin-top: 20px;
            font-size: 16px;
            font-weight: bold;
        }

        .signatures {
            width: 100%;
            margin-top: 70px;
        }

        .signatures td {
            border: 0;
            text-align: center;
        }
    </style>
</head>

<body>
    <h2>NOTA PENGIRIMAN</h2>
    <p class="center muted">{{ $deliveryNote->note_number }}</p>

    <table>
        <tr>
            <td width="50%">
                <strong>Kepada:</strong><br>
                {{ $deliveryNote->order->store->name }}<br>
                {{ $deliveryNote->order->store->address }}
            </td>
            <td>
                <strong>Tanggal:</strong><br>
                {{ $deliveryNote->issued_at->format('d/m/Y') }}<br>
                <strong>No. Pesanan:</strong><br>
                {{ $deliveryNote->order->order_number }}
            </td>
        </tr>
    </table>

    <table>
        <thead>
            <tr>
                <th>Produk</th>
                <th class="center">Jumlah</th>
                <th class="right">Harga</th>
                <th class="right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($deliveryNote->order->items as $item)
                <tr>
                    <td>{{ $item->product_name }}</td>
                    <td class="center">{{ $item->quantity }} {{ $item->unit ?? 'pcs' }}</td>
                    <td class="right">Rp{{ number_format($item->selling_price, 0, ',', '.') }}</td>
                    <td class="right">Rp{{ number_format($item->subtotal, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="total">
        Total: Rp{{ number_format($deliveryNote->order->total, 0, ',', '.') }}
    </div>

    <table class="signatures">
        <tr>
            <td>Penerima,<br><br><br><br>(........................)</td>
            <td>Pengirim,<br><br><br><br>(........................)</td>
        </tr>
    </table>
</body>

</html>
