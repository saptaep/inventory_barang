@extends('layouts.app')

@section('content')
<div class="max-w-lg mx-auto bg-white shadow-xl rounded-2xl p-6 sm:p-8">
    <!-- Header -->
    <div class="text-center border-b pb-4 mb-4">
        <h2 class="text-2xl font-extrabold text-gray-800">🧾 STRUK PENJUALAN</h2>
        <p class="text-sm text-gray-500 mt-1">Terima kasih sudah berbelanja</p>
    </div>

    <!-- Info Transaksi -->
    <div class="space-y-1 text-gray-700 text-sm sm:text-base">
        <p><span class="font-semibold">No Transaksi:</span> {{ $no_transaksi }}</p>
        <p><span class="font-semibold">Tanggal:</span> {{ now()->format('d/m/Y H:i') }}</p>
        <p><span class="font-semibold">Metode Pembayaran:</span> {{ strtoupper($metode) }}</p>
        @if($metode === 'bon')
            <p><span class="font-semibold">Keterangan:</span> {{ $keteranganBon }}</p>
        @endif
    </div>

    <!-- Tabel Produk -->
    <div class="overflow-x-auto mt-5">
        <table class="w-full text-sm sm:text-base border-collapse">
            <thead>
                <tr class="bg-gray-100 text-gray-700">
                    <th class="py-2 px-2 text-left">Produk</th>
                    <th class="py-2 px-2 text-center">Harga/Satuan</th>
                    <th class="py-2 px-2 text-center">Qty</th>
                    <th class="py-2 px-2 text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transaksi as $item)
                <tr class="border-b hover:bg-gray-50">
                    <td class="py-2 px-2">{{ $item->produk->nama }}</td>
                    <td class="py-2 px-2 text-center">
                        Rp {{ number_format($item->produkHarga->harga, 0, ',', '.') }} / {{ $item->produkHarga->kategori }}
                    </td>
                    <td class="py-2 px-2 text-center">{{ $item->jumlah }}</td>
                    <td class="py-2 px-2 text-right">
                        Rp {{ number_format($item->total_harga,0,',','.') }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Total -->
    <div class="flex justify-between items-center font-bold text-lg sm:text-xl mt-5 border-t pt-4">
        <span>Total</span>
        <span class="text-green-600">Rp {{ number_format($total,0,',','.') }}</span>
    </div>

    <!-- Tombol Aksi -->
    <div class="mt-6 flex flex-col sm:flex-row gap-3 justify-center">
        <a href="{{ route('transaksi.index') }}"
           class="px-5 py-2.5 bg-green-600 text-white rounded-xl shadow hover:bg-green-700 transition text-center">
            Simpan
        </a>
    </div>
</div>
@endsection
