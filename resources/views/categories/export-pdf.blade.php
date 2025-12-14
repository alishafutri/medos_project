<!DOCTYPE html>
<html>
<head>
    <title>Invoice Buku</title>
    <style>
        body { font-family: Arial, sans-serif; }
        .header { text-align: center; margin-bottom: 20px; }
        .details { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .details th, .details td { border: 1px solid #000; padding: 8px; text-align: left; }
        .total { text-align: right; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>INVOICE BUKU</h2>
    </div>

    <table class="details">
        <tr>
            <th>No Transaksi</th>
            <th>Judul Buku</th>
            <th>Jumlah</th>
            <th>Harga Satuan</th>
            <th>Total</th>
        </tr>
        <tr>
            <td>{{ $transaction->id }}</td>
            <td>{{ $transaction->book->title }}</td>
            <td>{{ $transaction->quantity }}</td>
            <td>Rp. {{ number_format($transaction->book->price,0,',','.') }}</td>
            <td>Rp. {{ number_format($transaction->total_price,0,',','.') }}</td>
        </tr>
    </table>
</body>
</html>
