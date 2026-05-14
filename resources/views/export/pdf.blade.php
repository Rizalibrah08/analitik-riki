<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Penjualan</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        h1 { text-align: center; color: #1f2937; }
        .summary { margin: 20px 0; padding: 10px; background: #f3f4f6; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #d1d5db; padding: 6px 8px; text-align: left; }
        th { background: #374151; color: white; }
        .text-right { text-align: right; }
    </style>
</head>
<body>
    <h1>Laporan Analitik Penjualan</h1>
    <p style="text-align:center; color:#6b7280;">Digenerate: {{ date('d M Y H:i') }}</p>

    <div class="summary">
        <strong>Total Revenue:</strong> Rp {{ number_format($totalRevenue, 0, ',', '.') }} |
        <strong>Total Transaksi:</strong> {{ $totalTransaksi }}
    </div>

    <h3>Ringkasan per Produk</h3>
    <table>
        <thead>
            <tr><th>Produk</th><th class="text-right">Total Penjualan</th></tr>
        </thead>
        <tbody>
            @foreach($perProduk as $item)
            <tr>
                <td>{{ $item->produk }}</td>
                <td class="text-right">Rp {{ number_format($item->total, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <h3 style="margin-top:20px;">Detail Transaksi ({{ $data->count() }} record)</h3>
    <table>
        <thead>
            <tr><th>Tanggal</th><th>Produk</th><th>Kategori</th><th class="text-right">Qty</th><th class="text-right">Harga</th><th class="text-right">Total</th></tr>
        </thead>
        <tbody>
            @foreach($data->take(50) as $row)
            <tr>
                <td>{{ $row->tanggal?->format('d/m/Y') }}</td>
                <td>{{ $row->produk }}</td>
                <td>{{ $row->kategori }}</td>
                <td class="text-right">{{ $row->jumlah }}</td>
                <td class="text-right">{{ number_format($row->harga, 0, ',', '.') }}</td>
                <td class="text-right">{{ number_format($row->total, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @if($data->count() > 50)
        <p style="color:#6b7280; font-style:italic;">* Menampilkan 50 dari {{ $data->count() }} record.</p>
    @endif
</body>
</html>
