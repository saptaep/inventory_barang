<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\ProdukHarga;
use App\Models\PemesananProduk;
use App\Services\ActivityLogger;

class TransaksiProdukController extends Controller
{   
    public function index()
{
    return view('transaksi.index');
}
    public function create()
    {
        $produk = Produk::with('hargaKategori')->get();

        $hargaOptions = $produk->flatMap(function ($item) {
            return $item->hargaKategori->map(function ($harga) use ($item) {
                return [
                    'id' => $harga->id,
                    'produk_id' => $item->id,
                    'harga' => $harga->harga,
                    'kategori' => $harga->kategori,
                    'text' => 'Rp ' . number_format($harga->harga, 0, ',', '.') . ' /' . $harga->kategori,
                ];
            });
        })->values();

        return view('transaksi.create', compact('produk', 'hargaOptions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'produk.*.id_produk' => ['required', 'exists:produk,id'],
            'produk.*.id_produk_harga' => ['required', 'exists:produk_harga,id'],
            'produk.*.jumlah' => ['required', 'integer', 'min:1'],
            'metode_pembayaran' => ['required', 'in:Cash,qris,bon'],
            'keterangan_bon' => ['required_if:metode_pembayaran,bon', 'nullable', 'string', 'max:255'],
        ]);

        $noTransaksi = 'TRX-' . now()->format('YmdHis') . '-' . rand(100, 999);

        foreach ($validated['produk'] as $item) {
            $harga = ProdukHarga::findOrFail($item['id_produk_harga']);
            $produk = Produk::findOrFail($item['id_produk']);

            // Buat instance model baru untuk memicu event 'created'
            $pemesanan = new PemesananProduk([
                'no_transaksi'      => $noTransaksi,
                'user_id'           => auth()->id(),
                'id_produk'         => $item['id_produk'],
                'id_produk_harga'   => $item['id_produk_harga'],
                'jumlah'            => $item['jumlah'],
                'metode_pembayaran' => $validated['metode_pembayaran'],
                'keterangan_bon'    => $validated['metode_pembayaran'] === 'bon' ? $validated['keterangan_bon'] : null,
                'total_harga'       => $harga->harga * $item['jumlah'],
            ]);
            $pemesanan->save(); // Ini akan memicu event 'created'

            // Log the activity
            ActivityLogger::logPemesananProdukCreation([
                'id' => $pemesanan->id,
                'user_name' => auth()->user()->name,
                'product_name' => $produk->nama,
                'total_harga' => $harga->harga,
                'kategori' => $harga->kategori,
                'jumlah' => $item['jumlah'],
            ]);
        }

        return redirect()->route('transaksi.struk', $noTransaksi);
    }
    public function struk($no_transaksi)
    {
        $transaksi = PemesananProduk::with(['produk', 'produkHarga'])
            ->where('no_transaksi', $no_transaksi)
            ->get();

        if ($transaksi->isEmpty()) {
            abort(404, 'Transaksi tidak ditemukan');
        }

        $total = $transaksi->sum('total_harga');
        $metode = $transaksi->first()->metode_pembayaran;
        $keteranganBon = $transaksi->first()->keterangan_bon;

        return view('transaksi.struk', compact('transaksi', 'total', 'no_transaksi', 'metode', 'keteranganBon'));
    }

    // Admin methods
    public function adminIndex()
    {
        return view('admin.transaksi.index');
    }

    public function adminCreate()
    {
        $produk = Produk::with('hargaKategori')->get();

        $hargaOptions = $produk->flatMap(function ($item) {
            return $item->hargaKategori->map(function ($harga) use ($item) {
                return [
                    'id' => $harga->id,
                    'produk_id' => $item->id,
                    'harga' => $harga->harga,
                    'kategori' => $harga->kategori,
                    'text' => 'Rp ' . number_format($harga->harga, 0, ',', '.') . ' /' . $harga->kategori,
                ];
            });
        })->values();

        return view('admin.transaksi.create', compact('produk', 'hargaOptions'));
    }

    public function adminStore(Request $request)
    {
        $validated = $request->validate([
            'produk.*.id_produk' => ['required', 'exists:produk,id'],
            'produk.*.id_produk_harga' => ['required', 'exists:produk_harga,id'],
            'produk.*.jumlah' => ['required', 'integer', 'min:1'],
            'metode_pembayaran' => ['required', 'in:Cash,qris,bon'],
            'keterangan_bon' => ['required_if:metode_pembayaran,bon', 'nullable', 'string', 'max:255'],
        ]);

        $noTransaksi = 'TRX-' . now()->format('YmdHis') . '-' . rand(100, 999);

        foreach ($validated['produk'] as $item) {
            $harga = ProdukHarga::findOrFail($item['id_produk_harga']);
            $produk = Produk::findOrFail($item['id_produk']);

            // Buat instance model baru untuk memicu event 'created'
            $pemesanan = new PemesananProduk([
                'no_transaksi'      => $noTransaksi,
                'user_id'           => auth()->id(),
                'id_produk'         => $item['id_produk'],
                'id_produk_harga'   => $item['id_produk_harga'],
                'jumlah'            => $item['jumlah'],
                'metode_pembayaran' => $validated['metode_pembayaran'],
                'keterangan_bon'    => $validated['metode_pembayaran'] === 'bon' ? $validated['keterangan_bon'] : null,
                'total_harga'       => $harga->harga * $item['jumlah'],
            ]);
            $pemesanan->save(); // Ini akan memicu event 'created'

            // Log the activity
            ActivityLogger::logPemesananProdukCreation([
                'id' => $pemesanan->id,
                'user_name' => auth()->user()->name,
                'product_name' => $produk->nama,
                'total_harga' => $harga->harga,
                'kategori' => $harga->kategori,
                'jumlah' => $item['jumlah'],
            ]);
        }

        return redirect()->route('admin.transaksi.index')->with('success', 'Transaksi berhasil dibuat!');
    }
}
