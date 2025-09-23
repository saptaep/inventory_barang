<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\RiwayatCetakLaporan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class LaporanController extends Controller
{
    public function laporanProduk(Request $request)
    {
        $tanggal = $request->input('tanggal');
        $jamMulai = $request->input('jam_mulai');
        $jamSelesai = $request->input('jam_selesai');

        // Set waktu filter Asia/Jakarta secara konsisten
        $start = null;
        $end = null;
        
        if ($tanggal) {
            $start = Carbon::parse($tanggal . ' ' . ($jamMulai ?? '00:00'), 'Asia/Jakarta');
            $end = Carbon::parse($tanggal . ' ' . ($jamSelesai ?? '23:59'), 'Asia/Jakarta');
        }

        // Query laporan produk dengan timezone Asia/Jakarta - TANPA GROUPING
        $query = DB::table('pemesanan_produk')
            ->join('produk', 'pemesanan_produk.id_produk', '=', 'produk.id')
            ->join('produk_harga', 'pemesanan_produk.id_produk_harga', '=', 'produk_harga.id')
            ->select(
                'pemesanan_produk.id',
                'pemesanan_produk.created_at as tanggal_waktu_raw',
                'produk.nama as nama_produk',
                'produk_harga.kategori as kategori_satuan',
                'produk_harga.harga as harga_satuan',
                'pemesanan_produk.jumlah as total_jumlah',
                'pemesanan_produk.total_harga as total_penjualan',
                'pemesanan_produk.metode_pembayaran',
                DB::raw('DATE(pemesanan_produk.created_at) as tanggal_group')
            );

        if ($tanggal) {
            $query->whereBetween('pemesanan_produk.created_at', [$start, $end]);
        }

        $laporan = $query->orderBy('pemesanan_produk.created_at', 'desc')
            ->paginate(10);

        // Konversi ke format yang konsisten
        $laporan->getCollection()->transform(function ($item) {
            $item->tanggal_waktu = Carbon::parse($item->tanggal_waktu_raw)->timezone('Asia/Jakarta');
            return $item;
        });

        $grandTotal = $laporan->sum('total_penjualan');

        // Statistik grafik dengan filter yang sama
        $statistikTanggalQuery = DB::table('pemesanan_produk')
            ->select(
                DB::raw('DATE(created_at) as tanggal'),
                DB::raw('SUM(total_harga) as total')
            );

        if ($tanggal) {
            $statistikTanggalQuery->whereBetween('created_at', [$start, $end]);
        }

        $statistikTanggal = $statistikTanggalQuery->groupBy('tanggal')
            ->orderBy('tanggal')
            ->get();

        $grandTotalGrafik = $statistikTanggal->sum('total');

        // Riwayat cetak dengan filter yang konsisten - menggunakan range waktu yang sama
        $riwayatCetak = RiwayatCetakLaporan::with('user')
            ->when($tanggal, function ($q) use ($start, $end) {
                $q->whereBetween('dicetak_pada', [$start, $end]);
            })
            ->orderBy('dicetak_pada', 'desc')
            ->paginate(5, ['*'], 'riwayat_page');

        // Konversi timezone yang konsisten
        $riwayatCetak->getCollection()->transform(function ($item) {
            $item->dicetak_pada = Carbon::parse($item->dicetak_pada)->timezone('Asia/Jakarta');
            return $item;
        });

        return view('laporan.produk', compact(
            'laporan',
            'tanggal',
            'jamMulai',
            'jamSelesai',
            'grandTotal',
            'statistikTanggal',
            'grandTotalGrafik',
            'riwayatCetak'
        ));
    }

    public function cetakPdf(Request $request)
    {
        $tanggal   = $request->input('tanggal');
        $jamMulai  = $request->input('jam_mulai');
        $jamSelesai= $request->input('jam_selesai');

        // Set waktu filter Asia/Jakarta secara konsisten
        $start = null;
        $end = null;
        
        if ($tanggal) {
            $start = Carbon::parse($tanggal . ' ' . ($jamMulai ?? '00:00'), 'Asia/Jakarta');
            $end = Carbon::parse($tanggal . ' ' . ($jamSelesai ?? '23:59'), 'Asia/Jakarta');
        }

        $query = DB::table('pemesanan_produk')
            ->join('produk', 'pemesanan_produk.id_produk', '=', 'produk.id')
            ->join('produk_harga', 'pemesanan_produk.id_produk_harga', '=', 'produk_harga.id')
            ->select(
                DB::raw('DATE(pemesanan_produk.created_at) as tanggal_group'),
                'produk.nama as nama_produk',
                'produk_harga.kategori as kategori_satuan',
                'produk_harga.harga as harga_satuan',
                DB::raw('SUM(pemesanan_produk.jumlah) as total_jumlah'),
                DB::raw('SUM(pemesanan_produk.total_harga) as total_penjualan'),
                DB::raw('MIN(pemesanan_produk.created_at) as tanggal_waktu_raw')
            );

        if ($tanggal) {
            $query->whereBetween('pemesanan_produk.created_at', [$start, $end]);
        }

        $laporan = $query->groupBy('tanggal_group', 'produk.nama', 'produk_harga.kategori', 'produk_harga.harga')
            ->orderBy('tanggal_group', 'desc')
            ->orderBy('nama_produk')
            ->get();

        $laporan->transform(function ($item) {
            $item->tanggal_waktu = Carbon::parse($item->tanggal_waktu_raw)->timezone('Asia/Jakarta');
            return $item;
        });

        $grandTotal = $laporan->sum('total_penjualan');

        $pdf = Pdf::loadView('laporan.pdf', compact('laporan', 'tanggal', 'jamMulai', 'jamSelesai', 'grandTotal'));

        $fileName = 'laporan-penjualan-' . now()->format('Ymd_His') . '.pdf';
        $filePath = 'riwayat_laporan/' . $fileName;

        Storage::disk('public')->put($filePath, $pdf->output());

        RiwayatCetakLaporan::create([
            'jenis_laporan'   => 'laporan produk',
            'tanggal_filter'  => $tanggal,
            'jam_mulai'       => $jamMulai,
            'jam_selesai'     => $jamSelesai,
            'user_id'         => Auth::id(),
            'dicetak_pada'    => now('Asia/Jakarta'),
            'file_path'       => $filePath,
        ]);

        return $pdf->stream($fileName);
    }

    public function resetRiwayat(Request $request)
    {
        // Validasi password
        $validator = Validator::make($request->all(), [
            'password' => ['required', 'string'],
        ], [
            'password.required' => 'Password wajib diisi.',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator, 'resetRiwayat')
                ->with('showResetRiwayatModal', true);
        }

        if (!Hash::check($request->password, Auth::user()->password)) {
            return back()
                ->withErrors(['password' => 'Password yang Anda masukkan salah.'], 'resetRiwayat')
                ->with('showResetRiwayatModal', true);
        }

        Storage::disk('public')->deleteDirectory('riwayat_laporan');

        RiwayatCetakLaporan::truncate();

        return redirect()->route('laporan.produk')->with('success', 'Riwayat cetak berhasil direset.');
    }

    // Admin methods
    public function adminLaporanProduk(Request $request)
    {
        return $this->laporanProduk($request);
    }

    public function adminCetakPdf(Request $request)
    {
        return $this->cetakPdf($request);
    }

    public function adminResetRiwayat(Request $request)
    {
        // Validasi password
        $validator = Validator::make($request->all(), [
            'password' => ['required', 'string'],
        ], [
            'password.required' => 'Password wajib diisi.',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator, 'resetRiwayat')
                ->with('showResetRiwayatModal', true);
        }

        if (!Hash::check($request->password, Auth::user()->password)) {
            return back()
                ->withErrors(['password' => 'Password yang Anda masukkan salah.'], 'resetRiwayat')
                ->with('showResetRiwayatModal', true);
        }

        Storage::disk('public')->deleteDirectory('riwayat_laporan');

        RiwayatCetakLaporan::truncate();

        return redirect()->route('admin.laporan.produk')->with('success', 'Riwayat cetak berhasil direset.');
    }
}
