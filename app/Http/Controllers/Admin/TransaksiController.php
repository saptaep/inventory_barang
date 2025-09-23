<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PemesananProduk;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    /**
     * Display a listing of the transactions.
     */
    public function index()
    {
        // Get recent transactions grouped by transaction number with their order items
        $transactions = PemesananProduk::with(['produk', 'produkHarga'])
            ->select('no_transaksi', 'metode_pembayaran', 'keterangan_bon', 'created_at')
            ->selectRaw('SUM(total_harga) as total_transaksi')
            ->groupBy('no_transaksi', 'metode_pembayaran', 'keterangan_bon', 'created_at')
            ->orderBy('created_at', 'desc')
            ->paginate(10);
            
        // Get all order items for the transactions
        $transactionNumbers = $transactions->pluck('no_transaksi');
        $orderItems = PemesananProduk::with(['produk', 'produkHarga'])
            ->whereIn('no_transaksi', $transactionNumbers)
            ->get()
            ->groupBy('no_transaksi');

        return view('admin.transaksi.index', compact(
            'transactions',
            'orderItems'
        ));
    }

    /**
     * Get transaction details for modal
     */
    public function getTransactionDetail($transactionId)
    {
        try {
            // Get transaction details
            $transaction = PemesananProduk::with(['produk', 'produkHarga'])
                ->select('no_transaksi', 'metode_pembayaran', 'keterangan_bon', 'created_at')
                ->selectRaw('SUM(total_harga) as total_transaksi')
                ->where('no_transaksi', $transactionId)
                ->groupBy('no_transaksi', 'metode_pembayaran', 'keterangan_bon', 'created_at')
                ->first();

            if (!$transaction) {
                return response()->json([
                    'error' => 'Transaksi tidak ditemukan'
                ], 404);
            }

            // Get order items for this transaction
            $items = PemesananProduk::with(['produk', 'produkHarga'])
                ->where('no_transaksi', $transactionId)
                ->get();

            return response()->json([
                'transaction' => $transaction,
                'items' => $items
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Terjadi kesalahan saat mengambil data transaksi'
            ], 500);
        }
    }
}
