<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\PemesananProduk;
use App\Models\Produk;
use App\Models\ProdukHarga;
use App\Models\RiwayatCetakLaporan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use App\Services\ActivityLogger;

class PemesananController extends Controller
{
    public function index(Request $request)
    {
        $query = PemesananProduk::with(['produk', 'produkHarga']);

        // 🔎 Filter nama produk
        if ($request->filled('search')) {
            $query->whereHas('produk', function ($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->search . '%');
            });
        }

        // 🔎 Filter metode pembayaran
        if ($request->filled('metode_pembayaran')) {
            $query->where('metode_pembayaran', $request->metode_pembayaran);
        }

        // ✅ Ambil semua no_transaksi unik + created_at terbaru
        $noTransaksi = $query->clone()
            ->select('no_transaksi', DB::raw('MAX(created_at) as created_at'))
            ->groupBy('no_transaksi')
            ->orderByDesc('created_at')
            ->paginate(10);

        // ✅ Ambil detail item per transaksi sesuai nomor
        $pemesanan = PemesananProduk::with(['produk', 'produkHarga'])
            ->whereIn('no_transaksi', $noTransaksi->pluck('no_transaksi'))
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy('no_transaksi');

        // ✅ Total penjualan sesuai filter
        $totalPenjualan = $query->sum('total_harga');

        return view('pemesanan.index', [
            'pemesanan' => $pemesanan,
            'noTransaksi' => $noTransaksi, // paginator buat links()
            'totalPenjualan' => $totalPenjualan
        ]);
    }

    public function edit($no_transaksi)
    {
        $pemesanan = PemesananProduk::with(['produk', 'produkHarga'])
            ->where('no_transaksi', $no_transaksi)
            ->get();

        if ($pemesanan->isEmpty()) {
            abort(404, 'Transaksi tidak ditemukan');
        }

        $produk = Produk::with('hargaKategori')->get();

        return view('pemesanan.edit', [
            'pemesanan' => $pemesanan,
            'produk' => $produk,
            'no_transaksi' => $no_transaksi
        ]);
    }

    public function update(Request $request, $no_transaksi)
    {
        $validated = $request->validate([
            'produk.*.id_produk' => ['required', 'exists:produk,id'],
            'produk.*.id_produk_harga' => ['required', 'exists:produk_harga,id'],
            'produk.*.jumlah' => ['required', 'integer', 'min:1'],
            'metode_pembayaran' => ['required', 'in:Cash,qris,bon'],
            'keterangan_bon' => ['required_if:metode_pembayaran,bon', 'nullable', 'string', 'max:255'],
        ]);

        // Get old data for logging
        $oldItems = PemesananProduk::with(['produk', 'produkHarga', 'user'])
            ->where('no_transaksi', $no_transaksi)
            ->get();

        // Hapus item pemesanan yang ada tanpa memicu events
        PemesananProduk::where('no_transaksi', $no_transaksi)->delete();

        $newItems = [];
        foreach ($validated['produk'] as $item) {
            $harga = ProdukHarga::findOrFail($item['id_produk_harga']);

            // Buat instance model baru tanpa memicu events
            $pemesanan = PemesananProduk::create([
                'no_transaksi'      => $no_transaksi,
                'user_id'           => Auth::id(), // ✅ Added user_id
                'id_produk'         => $item['id_produk'],
                'id_produk_harga'   => $item['id_produk_harga'],
                'jumlah'            => $item['jumlah'],
                'metode_pembayaran' => $validated['metode_pembayaran'],
                'keterangan_bon'    => $validated['metode_pembayaran'] === 'bon' ? $validated['keterangan_bon'] : null,
                'total_harga'       => $harga->harga * $item['jumlah'],
            ]);

            $newItems[] = [
                'id' => $pemesanan->id,
                'user_name' => $pemesanan->user ? $pemesanan->user->name : 'Unknown User',
                'product_name' => $pemesanan->produk ? $pemesanan->produk->nama : 'Unknown Product',
                'total_harga' => $pemesanan->total_harga,
                'kategori' => $pemesanan->produkHarga ? $pemesanan->produkHarga->kategori : 'Unknown',
                'jumlah' => $pemesanan->jumlah,
            ];
        }

        // Log consolidated update activity
        if (!empty($oldItems) && !empty($newItems)) {
            $firstOldItem = $oldItems->first();
            $firstNewItem = $newItems[0];

            ActivityLogger::logPemesananProdukUpdate(
                [
                    'user_name' => $firstOldItem->user ? $firstOldItem->user->name : 'Unknown User',
                    'product_name' => $firstOldItem->produk ? $firstOldItem->produk->nama : 'Unknown Product',
                    'total_harga' => $firstOldItem->total_harga ?? 0,
                    'kategori' => $firstOldItem->produkHarga ? $firstOldItem->produkHarga->kategori : 'Unknown',
                    'jumlah' => $firstOldItem->jumlah ?? 1,
                ],
                [
                    'user_name' => $firstNewItem['user_name'],
                    'product_name' => $firstNewItem['product_name'],
                    'total_harga' => $firstNewItem['total_harga'],
                    'kategori' => $firstNewItem['kategori'],
                    'jumlah' => $firstNewItem['jumlah'],
                ]
            );
        }

        return redirect()->route('pemesanan.index')->with('success', 'Transaksi berhasil diupdate.');
    }

    public function destroy($no_transaksi)
    {
        // Get data before deletion for logging
        $items = PemesananProduk::with(['produk', 'produkHarga', 'user'])
            ->where('no_transaksi', $no_transaksi)
            ->get();

        if ($items->isNotEmpty()) {
            $firstItem = $items->first();

            // Hapus item pemesanan tanpa memicu events
            PemesananProduk::where('no_transaksi', $no_transaksi)->delete();

            // Log consolidated deletion activity
            ActivityLogger::logPemesananProdukDeletion([
                'user_name' => $firstItem->user ? $firstItem->user->name : 'Unknown User',
                'product_name' => $firstItem->produk ? $firstItem->produk->nama : 'Unknown Product',
                'total_harga' => $firstItem->total_harga,
                'kategori' => $firstItem->produkHarga ? $firstItem->produkHarga->kategori : 'Unknown',
                'jumlah' => $firstItem->jumlah,
            ]);
        }

        return redirect()->route('pemesanan.index')
            ->with('success', 'Transaksi berhasil dihapus.');
    }

    public function cetakPdf()
    {
        // ✅ ambil semua pemesanan + group by no_transaksi
        $pemesanan = PemesananProduk::with(['produk', 'produkHarga'])
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy('no_transaksi');

        // ✅ total penjualan
        $totalPenjualan = $pemesanan->flatten()->sum('total_harga');

        $pdf = Pdf::loadView('pemesanan.pdf', compact('pemesanan', 'totalPenjualan'))
                  ->setPaper('a4', 'portrait');

        $fileName = 'laporan-penjualan-' . now()->format('Ymd_His') . '.pdf';
        $filePath = 'riwayat_laporan/' . $fileName;

        if (!\Storage::disk('public')->exists('riwayat_laporan')) {
            \Storage::disk('public')->makeDirectory('riwayat_laporan');
        }
        \Storage::disk('public')->put($filePath, $pdf->output());

        RiwayatCetakLaporan::create([
            'jenis_laporan'   => 'penjualan',
            'tanggal_filter'  => null,
            'jam_mulai'       => null,
            'jam_selesai'     => null,
            'user_id'         => Auth::id(),
            'dicetak_pada'    => now('Asia/Jakarta'),
            'file_path'       => $filePath,
        ]);

        session(['laporan_dicetak' => true]);

        return $pdf->stream($fileName);
    }

    public function reset(Request $request)
    {
        \Log::info('Reset function called');
        \Log::info('Session laporan_dicetak: ' . (session('laporan_dicetak') ? 'true' : 'false'));
        \Log::info('Session data: ' . json_encode(session()->all()));

        if (!session('laporan_dicetak')) {
            \Log::info('Reset attempt without laporan_dicetak session');
            return back()
                ->with('error', 'Data tidak bisa direset sebelum laporan dicetak.')
                ->with('showResetModal', true);
        }

        $request->validate([
            'password' => ['required', 'string']
        ]);

        // Debug: Check if user is authenticated
        if (!Auth::check()) {
            \Log::info('User is not authenticated. Auth::check() returned false');
            \Log::info('Session data: ' . json_encode(session()->all()));
            return back()
                ->withErrors(['password' => 'Anda harus login terlebih dahulu.'], 'reset')
                ->with('showResetModal', true);
        }

        $user = Auth::user();

        // Debug: Check user password with more detailed logging
        \Log::info('Checking password for user: ' . $user->id . ', email: ' . $user->email);
        \Log::info('Input password: ' . $request->password);
        \Log::info('Stored password hash: ' . $user->password);

        $checkResult = Hash::check($request->password, $user->password);
        \Log::info('Hash check result: ' . ($checkResult ? 'true' : 'false'));

        if (!$checkResult) {
            \Log::info('Password check failed for user: ' . $user->id);
            return back()
                ->withErrors(['password' => 'Password salah.'], 'reset')
                ->with('showResetModal', true);
        }

        try {
            // Get data before deletion for logging
            $items = PemesananProduk::with(['produk', 'produkHarga', 'user'])->get();

            // Hapus semua item pemesanan tanpa memicu events
            PemesananProduk::query()->delete();

            // Log consolidated reset activity
            if ($items->isNotEmpty()) {
                $firstItem = $items->first();
                ActivityLogger::logCustom('reset', 'Data pemesanan berhasil direset oleh pengguna.', [
                    'user_id' => Auth::id(),
                    'user_name' => $firstItem->user ? $firstItem->user->name : 'Unknown User',
                ]);
            }
        } catch (\Exception $e) {
            // fallback kalau delete gagal
            PemesananProduk::query()->delete();
        }

        session()->forget('laporan_dicetak');

        return redirect()->route('pemesanan.index')
            ->with('success', 'Data penjualan berhasil direset.');
    }

    // Admin methods
    public function adminIndex(Request $request)
    {
        $query = PemesananProduk::with(['produk', 'produkHarga']);

        // 🔎 Filter nama produk
        if ($request->filled('search')) {
            $query->whereHas('produk', function ($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->search . '%');
            });
        }

        // 🔎 Filter metode pembayaran
        if ($request->filled('metode_pembayaran')) {
            $query->where('metode_pembayaran', $request->metode_pembayaran);
        }

        // ✅ Ambil semua no_transaksi unik + created_at terbaru
        $noTransaksi = $query->clone()
            ->select('no_transaksi', DB::raw('MAX(created_at) as created_at'))
            ->groupBy('no_transaksi')
            ->orderByDesc('created_at')
            ->paginate(10);

        // ✅ Ambil detail item per transaksi sesuai nomor
        $pemesanan = PemesananProduk::with(['produk', 'produkHarga'])
            ->whereIn('no_transaksi', $noTransaksi->pluck('no_transaksi'))
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy('no_transaksi');

        // ✅ Total penjualan sesuai filter
        $totalPenjualan = $query->sum('total_harga');

        return view('admin.pemesanan.index', [
            'pemesanan' => $pemesanan,
            'noTransaksi' => $noTransaksi,
            'totalPenjualan' => $totalPenjualan
        ]);
    }

    public function adminEdit($no_transaksi)
    {
        $pemesanan = PemesananProduk::with(['produk', 'produkHarga'])
            ->where('no_transaksi', $no_transaksi)
            ->get();

        if ($pemesanan->isEmpty()) {
            abort(404, 'Transaksi tidak ditemukan');
        }

        $produk = Produk::with('hargaKategori')->get();

        return view('admin.pemesanan.edit', [
            'pemesanan' => $pemesanan,
            'produk' => $produk,
            'no_transaksi' => $no_transaksi
        ]);
    }

    public function adminUpdate(Request $request, $no_transaksi)
    {
        $validated = $request->validate([
            'produk.*.id_produk' => ['required', 'exists:produk,id'],
            'produk.*.id_produk_harga' => ['required', 'exists:produk_harga,id'],
            'produk.*.jumlah' => ['required', 'integer', 'min:1'],
            'metode_pembayaran' => ['required', 'in:Cash,qris,bon'],
            'keterangan_bon' => ['required_if:metode_pembayaran,bon', 'nullable', 'string', 'max:255'],
        ]);

        // Get old data for logging
        $oldItems = PemesananProduk::with(['produk', 'produkHarga', 'user'])
            ->where('no_transaksi', $no_transaksi)
            ->get();

        // Hapus item pemesanan yang ada tanpa memicu events
        PemesananProduk::where('no_transaksi', $no_transaksi)->delete();

        $newItems = [];
        foreach ($validated['produk'] as $item) {
            $harga = ProdukHarga::findOrFail($item['id_produk_harga']);

            // Buat instance model baru tanpa memicu events
            $pemesanan = PemesananProduk::create([
                'no_transaksi'      => $no_transaksi,
                'user_id'           => Auth::id(), // ✅ Added user_id for admin too
                'id_produk'         => $item['id_produk'],
                'id_produk_harga'   => $item['id_produk_harga'],
                'jumlah'            => $item['jumlah'],
                'metode_pembayaran' => $validated['metode_pembayaran'],
                'keterangan_bon'    => $validated['metode_pembayaran'] === 'bon' ? $validated['keterangan_bon'] : null,
                'total_harga'       => $harga->harga * $item['jumlah'],
            ]);

            $newItems[] = [
                'id' => $pemesanan->id,
                'user_name' => $pemesanan->user ? $pemesanan->user->name : 'Unknown User',
                'product_name' => $pemesanan->produk ? $pemesanan->produk->nama : 'Unknown Product',
                'total_harga' => $pemesanan->total_harga,
                'kategori' => $pemesanan->produkHarga ? $pemesanan->produkHarga->kategori : 'Unknown',
                'jumlah' => $pemesanan->jumlah,
            ];
        }

        // Log consolidated update activity
        if (!empty($oldItems) && !empty($newItems)) {
            $firstOldItem = $oldItems->first();
            $firstNewItem = $newItems[0];

            ActivityLogger::logPemesananProdukUpdate(
                [
                    'user_name' => $firstOldItem->user ? $firstOldItem->user->name : 'Unknown User',
                    'product_name' => $firstOldItem->produk ? $firstOldItem->produk->nama : 'Unknown Product',
                    'total_harga' => $firstOldItem->total_harga ?? 0,
                    'kategori' => $firstOldItem->produkHarga ? $firstOldItem->produkHarga->kategori : 'Unknown',
                    'jumlah' => $firstOldItem->jumlah ?? 1,
                ],
                [
                    'user_name' => $firstNewItem['user_name'],
                    'product_name' => $firstNewItem['product_name'],
                    'total_harga' => $firstNewItem['total_harga'],
                    'kategori' => $firstNewItem['kategori'],
                    'jumlah' => $firstNewItem['jumlah'],
                ]
            );
        }

        return redirect()->route('admin.pemesanan.index')->with('success', 'Transaksi berhasil diupdate.');
    }

    public function adminDestroy($no_transaksi)
    {
        // Get data before deletion for logging
        $items = PemesananProduk::with(['produk', 'produkHarga', 'user'])
            ->where('no_transaksi', $no_transaksi)
            ->get();

        if ($items->isNotEmpty()) {
            $firstItem = $items->first();

            // Hapus item pemesanan tanpa memicu events
            PemesananProduk::where('no_transaksi', $no_transaksi)->delete();

            // Log consolidated deletion activity
            ActivityLogger::logPemesananProdukDeletion([
                'user_name' => $firstItem->user ? $firstItem->user->name : 'Unknown User',
                'product_name' => $firstItem->produk ? $firstItem->produk->nama : 'Unknown Product',
                'total_harga' => $firstItem->total_harga,
                'kategori' => $firstItem->produkHarga ? $firstItem->produkHarga->kategori : 'Unknown',
                'jumlah' => $firstItem->jumlah,
            ]);
        }

        return redirect()->route('admin.pemesanan.index')
            ->with('success', 'Transaksi berhasil dihapus.');
    }

    public function adminReset(Request $request)
    {
        \Log::info('Admin reset function called');

        // Untuk admin, kita tidak perlu cek session laporan_dicetak
        // karena admin bisa reset kapan saja
        $request->validate([
            'password' => ['required', 'string']
        ]);

        // Debug: Check if user is authenticated
        if (!Auth::check()) {
            \Log::info('Admin is not authenticated. Auth::check() returned false');
            return back()
                ->withErrors(['password' => 'Anda harus login terlebih dahulu.'], 'reset')
                ->with('showResetModal', true);
        }

        $user = Auth::user();

        // Debug: Check user password with more detailed logging
        \Log::info('Checking password for admin user: ' . $user->id . ', email: ' . $user->email);
        \Log::info('Input password: ' . $request->password);
        \Log::info('Stored password hash: ' . $user->password);

        $checkResult = Hash::check($request->password, $user->password);
        \Log::info('Hash check result: ' . ($checkResult ? 'true' : 'false'));

        if (!$checkResult) {
            \Log::info('Password check failed for admin user: ' . $user->id);
            return back()
                ->withErrors(['password' => 'Password salah.'], 'reset')
                ->with('showResetModal', true);
        }

        try {
            // Get data before deletion for logging
            $items = PemesananProduk::with(['produk', 'produkHarga', 'user'])->get();

            // Hapus semua item pemesanan tanpa memicu events
            PemesananProduk::query()->delete();

            // Log consolidated reset activity
            if ($items->isNotEmpty()) {
                $firstItem = $items->first();
                ActivityLogger::logCustom('reset', 'Data pemesanan berhasil direset oleh admin.', [
                    'user_id' => Auth::id(),
                    'user_name' => $firstItem->user ? $firstItem->user->name : 'Unknown User',
                ]);
            }
        } catch (\Exception $e) {
            // fallback kalau delete gagal
            PemesananProduk::query()->delete();
        }

        return redirect()->route('admin.pemesanan.index')
            ->with('success', 'Data penjualan berhasil direset.');
    }
}
