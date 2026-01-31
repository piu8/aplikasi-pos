<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>History Pembelian</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 5px;
            text-align: left;
        }

        th {
            background-color: #eee;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }
    </style>
</head>

<body>
    <h2>History Pembelian</h2>
    <table>
        <thead>
            <tr>
                <th>No Pembelian</th>
                <th>Tanggal</th>
                <th>Barang</th>
                <th class="text-center">Qty</th>
                <th>Supplier</th>
                <th class="text-right">Harga</th>
                <th class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pembelians as $pembelian)
            @foreach($pembelian->details as $detail)
            <tr>
                <td>{{ $pembelian->no_pembelian }}</td>
                <td>{{ $pembelian->tanggal->format('d-m-Y') }}</td>
                <td>{{ $detail->barang->nama_barang }}</td>
                <td class="text-center">{{ $detail->qty }}</td>
                <td>{{ $pembelian->supplier->nama_pic }}</td>
                <td class="text-right">Rp {{ number_format($detail->harga, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($detail->qty * $detail->harga, 0, ',', '.') }}</td>
            </tr>
            @endforeach
            @endforeach
        </tbody>
    </table>
</body>

</html>