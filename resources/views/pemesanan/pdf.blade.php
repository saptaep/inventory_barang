<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan</title>
    <style>
        body { 
            font-family: Arial, Helvetica, sans-serif; 
            font-size: 12px; 
            margin: 15px; 
            line-height: 1.4; 
        }
        h2 { text-align: center; margin-bottom: 20px; font-size: 18px; }
        .total { text-align: right; font-size: 14px; font-weight: bold; margin-bottom: 10px; }
        .tanggal { text-align: right; font-size: 12px; margin-bottom: 5px; }

        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 10px; 
            table-layout: auto; /* biar menyesuaikan isi */
        }
        th, td { 
            border: 1px solid #000; 
            padding: 6px 4px; 
            font-size: 11px; 
            vertical-align: top;
        }
        th { 
            background-color: #f2f2f2; 
            text-align: center; 
        }

        .text-center { text-align: center; }
        .text-right { text-align: right; }

        tbody tr:nth-child(even) { background-color: #f9f9f9; }

        /* Rapihin list */
        ul {
            list-style-type: none;
            margin: 0;
            padding: 0;
        }
        ul li {
            margin: 2px 0;
        }

        /* Responsive print font */
        @media print {
            body { font-size: 11px; }
            th, td { padding: 4px 3px; }
        }
    </style>
</head>
<body>
    <h2>LAPORAN PENJUALAN</h2>

    <div class="tanggal">
        Dicetak: {{ \Carbon\Carbon::now()->timezone('Asia/Jakarta')->translatedFormat('d F Y | H:i') }}
    </div>

    @if ($pemesanan->count() > 0)
        <div class="total">
            Total Penjualan: Rp {{ number_format($totalPenjualan, 0, ',', '.') }}
        </div>
    @endif

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Produk</th>
                <th>Jumlah</th>
                <th>Harga/Satuan</th>
                <th>Metode Pembayaran</th>
                <th>Tanggal</th>
                <th>Total Harga</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($pemesanan as $no_transaksi => $items)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>
                        <ul>
                            @foreach ($items as $item)
                                <li>{{ $item->produk->nama }}</li>
                            @endforeach
                        </ul>
                    </td>
                    <td class="text-center">
                        <ul>
                            @foreach ($items as $item)
                                <li>{{ $item->jumlah }}</li>
                            @endforeach
                        </ul>
                    </td>
                    <td>
                        <ul>
                            @foreach ($items as $item)
                                <li>
                                    Rp {{ number_format($item->produkHarga->harga, 0, ',', '.') }} / {{ $item->produkHarga->kategori }}
                                </li>
                            @endforeach
                        </ul>
                    </td>
                    <td>
                        {{ strtoupper($items->first()->metode_pembayaran) }}
                        @if($items->first()->metode_pembayaran === 'bon' && $items->first()->keterangan_bon)
                            ({{ $items->first()->keterangan_bon }})
                        @endif
                    </td>
                    <td class="text-center">
                        {{ $items->first()->created_at->timezone('Asia/Jakarta')->translatedFormat('d F Y | H:i') }}
                    </td>
                    <td class="text-right">
                        Rp {{ number_format($items->sum('total_harga'), 0, ',', '.') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">Belum ada transaksi.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
