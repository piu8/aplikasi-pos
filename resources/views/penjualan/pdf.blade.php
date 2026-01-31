<!DOCTYPE html>
<html>

<head>
    <title>Penjualan PDF</title>
    <style>
        body {
            font-family: sans-serif;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 5px;
            text-align: left;
        }

        th {
            background: #f0f0f0;
        }

        td.text-right {
            text-align: right;
        }

        td.text-center {
            text-align: center;
        }
    </style>
</head>

<body>
    <h3>History Penjualan</h3>
    <table>
        <thead>
            <tr>
                <th>No Penjualan</th>
                <th>Tanggal</th>
                <th>Barang</th>
                <th>Qty</th>
                <th>Harga</th>
                <th>Total Harga</th>
            </tr>
        </thead>
        <tbody>
            @foreach($penjualans as $penjualan)
            @foreach($penjualan->details as $detail)
            <tr>
                <td>{{ $penjualan->no_penjualan }}</td>
                <td>{{ $penjualan->tanggal->format('d-m-Y') }}</td>
                <td>{{ $detail->barang->nama_barang }}</td>
                <td class="text-center">{{ $detail->qty }}</td>
                <td class="text-right">Rp {{ number_format($detail->harga,0,',','.') }}</td>
                <td class="text-right">Rp {{ number_format($detail->qty * $detail->harga,0,',','.') }}</td>
            </tr>
            @endforeach
            @endforeach
        </tbody>
    </table>
</body>

</html>