<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan Produk - {{ \Carbon\Carbon::parse($tanggal)->format('d F Y') }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #000;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }

        table th, table td {
            border: 1px solid #000;
            padding: 6px 8px;
            text-align: left;
        }

        table th {
            background-color: #f2f2f2;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .footer-total {
            font-weight: bold;
        }

        .info {
            margin-bottom: 20px;
        }

    </style>
</head>
<body>

    <h2>LAPORAN PENJUALAN PRODUK<br><small>{{ \Carbon\Carbon::parse($tanggal)->format('d F Y') }}</small></h2>

    @if(count($laporan) > 0)
    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Nama Produk</th>
                <th>Harga Satuan</th>
                <th class="text-center">Jumlah</th>
                <th class="text-right">Total Harga</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($laporan as $row)
                <tr>
                    <td>
                        {{ \Carbon\Carbon::parse($row->tanggal_waktu)->timezone('Asia/Jakarta')->format('d/m/Y H:i') }}
                    </td>
                    <td>{{ $row->nama_produk }}</td>
                    <td>
                        Rp {{ number_format($row->harga_satuan, 0, ',', '.') }} / {{ $row->kategori_satuan }}
                    </td>
                    <td class="text-center">{{ $row->total_jumlah }}</td>
                    <td class="text-right">
                        Rp {{ number_format($row->total_penjualan, 0, ',', '.') }}
                    </td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="footer-total">
                <td colspan="4" class="text-right">Total Keseluruhan:</td>
                <td class="text-right">Rp {{ number_format($grandTotal, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>
    @else
        <p class="text-center">Tidak ada data penjualan pada tanggal ini.</p>
    @endif

</body>
</html>
