<!DOCTYPE html>
<html>
<head>
    <title>Rekap Hutang</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #000; padding-bottom: 10px; }
        .header h1 { margin: 0; font-size: 24px; }
        .header p { margin: 5px 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .text-right { text-align: right; }
        .footer { margin-top: 30px; text-align: right; }
        .summary { margin-top: 20px; width: 300px; float: right; }
        .summary table { border: none; }
        .summary td { border: none; padding: 4px; }
        .clearfix { clear: both; }
    </style>
</head>
<body>
    <div class="header">
        <h1>GUDANG PALAWIJA</h1>
        <p>Laporan Rekap Hutang</p>
        <p>Tanggal: {{ now()->format('d/m/Y H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Petani</th>
                <th>Barang</th>
                <th>Total Tagihan</th>
                <th>Sisa Tagihan</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $item->created_at->format('d/m/Y') }}</td>
                <td>{{ $item->stokMasuk->petani->nama_petani }}</td>
                <td>{{ $item->stokMasuk->barang->nama_barang }}</td>
                <td class="text-right">Rp {{ number_format($item->total_tagihan, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($item->sisa_tagihan, 0, ',', '.') }}</td>
                <td>{{ ucfirst($item->status) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="summary">
        <table>
            <tr>
                <td><strong>Total Hutang:</strong></td>
                <td class="text-right"><strong>Rp {{ number_format($summary['total_hutang'], 0, ',', '.') }}</strong></td>
            </tr>
            <tr>
                <td><strong>Total Terbayar:</strong></td>
                <td class="text-right"><strong>Rp {{ number_format($summary['total_terbayar'], 0, ',', '.') }}</strong></td>
            </tr>
            <tr>
                <td><strong>Total Sisa:</strong></td>
                <td class="text-right"><strong>Rp {{ number_format($summary['total_sisa'], 0, ',', '.') }}</strong></td>
            </tr>
        </table>
    </div>
    <div class="clearfix"></div>

    <div class="footer">
        <p>Dicetak oleh: {{ auth()->user()->name }}</p>
    </div>
</body>
</html>
