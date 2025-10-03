<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\ProdukHarga;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ProdukExport;
use App\Imports\ProdukImport;

class ProdukController extends Controller
{
    public function index(Request $request)
    {
        $produk = Produk::with('hargaKategori')
            ->when($request->search, function ($query) use ($request) {
                $query->where('nama', 'like', "%{$request->search}%");
            })
            ->when($request->status_filter, function ($query) use ($request) {
                if ($request->status_filter === 'tersedia') {
                    $query->where('status', 'tersedia');
                } elseif ($request->status_filter === 'tidak tersedia') {
                    $query->where('status', 'tidak tersedia');
                }
            })
            ->orderBy('created_at', 'desc') // Data terbaru di atas
            ->paginate(10);

        return view('produk.index', compact('produk'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama' => 'required|string|max:255',
            'kategori_harga.*' => 'required|string',
            'harga_kategori.*' => 'required|string',
        ]);

        $validatedData['nama'] = ucfirst($validatedData['nama']);

        $produk = Produk::create([
            'nama' => $validatedData['nama'],
            'status' => 'tersedia', // default status saat tambah produk baru
        ]);

        $priceData = [];
        foreach ($request->kategori_harga ?? [] as $index => $kategori) {
            $harga = preg_replace('/[^\d]/', '', $request->harga_kategori[$index] ?? '0');
            ProdukHarga::create([
                'id_produk' => $produk->id,
                'kategori' => $kategori,
                'harga' => $harga,
            ]);
            $priceData[] = [
                'kategori' => $kategori,
                'harga' => $harga,
            ];
        }

        // Log consolidated product creation activity
        ActivityLogger::logProductCreation($produk->toArray(), $priceData);

        return redirect()->route('produk.index')->with('success', 'Produk berhasil ditambahkan!');
    }

    public function show($id)
    {
        $produk = Produk::with('hargaKategori')->findOrFail($id);
        return view('produk.show', compact('produk'));
    }

    public function update(Request $request, $id)
    {
        $produk = Produk::findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:255',
            'kategori_harga.*' => 'required|string',
            'harga_kategori.*' => 'required|string',
            'status' => 'required|in:tersedia,tidak tersedia', // validasi status
        ]);

        // Store old data for logging
        $oldProductData = $produk->toArray();
        $oldPriceData = $produk->hargaKategori()->get()->toArray();

        $produk->update([
            'nama' => ucfirst($request->nama),
            'status' => $request->status,
        ]);

        $produk->hargaKategori()->delete();

        $newPriceData = [];
        foreach ($request->kategori_harga ?? [] as $index => $kategori) {
            $harga = preg_replace('/[^\d]/', '', $request->harga_kategori[$index] ?? '0');
            ProdukHarga::create([
                'id_produk' => $produk->id,
                'kategori' => $kategori,
                'harga' => $harga,
            ]);
            $newPriceData[] = [
                'kategori' => $kategori,
                'harga' => $harga,
            ];
        }

        // Log consolidated product update activity
        ActivityLogger::logProductUpdate($oldProductData, $produk->toArray(), $oldPriceData, $newPriceData);

        return redirect()->route('produk.index')->with('success', 'Produk berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $produk = Produk::findOrFail($id);

        // Store data for logging before deletion
        $productData = $produk->toArray();
        $priceData = $produk->hargaKategori()->get()->toArray();

        $produk->delete();

        // Log consolidated product deletion activity
        ActivityLogger::logProductDeletion($productData, $priceData);

        return redirect()->route('produk.index')->with('success', 'Produk berhasil dihapus');
    }

    // Admin methods
    public function adminIndex(Request $request)
    {
        $produk = Produk::with('hargaKategori')
            ->when($request->search, function ($query) use ($request) {
                $query->where('nama', 'like', "%{$request->search}%");
            })
            ->when($request->status_filter, function ($query) use ($request) {
                if ($request->status_filter === 'tersedia') {
                    $query->where('status', 'tersedia');
                } elseif ($request->status_filter === 'tidak tersedia') {
                    $query->where('status', 'tidak tersedia');
                }
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.produk.index', compact('produk'));
    }

    public function adminCreate()
    {
        return view('admin.produk.create');
    }

    public function adminStore(Request $request)
    {
        $validatedData = $request->validate([
            'nama' => 'required|string|max:255',
            'barcode' => 'nullable|string|unique:produk,barcode',
            'kategori_harga.*' => 'required|string',
            'harga_kategori.*' => 'required|string',
        ]);

        $validatedData['nama'] = ucfirst($validatedData['nama']);

        $produk = Produk::create([
            'nama' => $validatedData['nama'],
            'barcode' => $request->barcode,
            'status' => 'tersedia',
        ]);

        $priceData = [];
        foreach ($request->kategori_harga ?? [] as $index => $kategori) {
            $harga = preg_replace('/[^\d]/', '', $request->harga_kategori[$index] ?? '0');
            ProdukHarga::create([
                'id_produk' => $produk->id,
                'kategori' => $kategori,
                'harga' => $harga,
            ]);
            $priceData[] = [
                'kategori' => $kategori,
                'harga' => $harga,
            ];
        }

        // Log consolidated product creation activity
        ActivityLogger::logProductCreation($produk->toArray(), $priceData);

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil ditambahkan!');
    }

    public function adminEdit($id)
    {
        $produk = Produk::with('hargaKategori')->findOrFail($id);
        return view('admin.produk.edit', compact('produk'));
    }

    public function adminUpdate(Request $request, $id)
    {
        $produk = Produk::findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:255',
            'kategori_harga.*' => 'required|string',
            'harga_kategori.*' => 'required|string',
            'status' => 'required|in:tersedia,tidak tersedia',
        ]);

        // Store old data for logging
        $oldProductData = $produk->toArray();
        $oldPriceData = $produk->hargaKategori()->get()->toArray();

        $produk->update([
            'nama' => ucfirst($request->nama),
            'status' => $request->status,
        ]);

        $produk->hargaKategori()->delete();

        $newPriceData = [];
        foreach ($request->kategori_harga ?? [] as $index => $kategori) {
            $harga = preg_replace('/[^\d]/', '', $request->harga_kategori[$index] ?? '0');
            ProdukHarga::create([
                'id_produk' => $produk->id,
                'kategori' => $kategori,
                'harga' => $harga,
            ]);
            $newPriceData[] = [
                'kategori' => $kategori,
                'harga' => $harga,
            ];
        }

        // Log consolidated product update activity
        ActivityLogger::logProductUpdate($oldProductData, $produk->toArray(), $oldPriceData, $newPriceData);

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil diperbarui!');
    }

    public function adminDestroy($id)
    {
        $produk = Produk::findOrFail($id);

        // Store data for logging before deletion
        $productData = $produk->toArray();
        $priceData = $produk->hargaKategori()->get()->toArray();

        $produk->delete();

        // Log consolidated product deletion activity
        ActivityLogger::logProductDeletion($productData, $priceData);

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil dihapus');
    }

    public function adminExport()
    {
        ActivityLogger::logCustom('export', 'Mendownload Semua Produk');
        return Excel::download(new ProdukExport, 'produk.xlsx');
    }

    public function adminImport(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls',
        ]);

        try {
            $import = new ProdukImport();
            Excel::import($import, $request->file('file'));

            ActivityLogger::logCustom('import', 'Mengupload Semua Produk');

            return redirect()->route('admin.produk.index')->with('success', 'Data produk berhasil diimpor!');
        } catch (\Exception $e) {
            return redirect()->route('admin.produk.index')->with('error', 'Terjadi kesalahan saat mengimpor data: ' . $e->getMessage());
        }
    }

    public function adminReset(Request $request)
    {
        $request->validate([
            'password' => 'required|string',
        ]);

        if (!Auth::check()) {
            return back()->withErrors(['password' => 'Anda harus login terlebih dahulu.'], 'reset')->with('showResetModal', true);
        }

        $user = Auth::user();

        if (!Hash::check($request->password, $user->password)) {
            return back()->withErrors(['password' => 'Password salah.'], 'reset')->with('showResetModal', true);
        }

        try {
            // Get data before deletion for logging
            $products = Produk::with('hargaKategori')->get();

            // Delete all products and their prices
            ProdukHarga::query()->delete();
            Produk::query()->delete();

            // Log reset activity
            if ($products->isNotEmpty()) {
                ActivityLogger::logCustom('reset', 'Data produk berhasil direset oleh admin.', [
                    'user_id' => Auth::id(),
                    'user_name' => $user->name,
                ]);
            }
        } catch (\Exception $e) {
            // Fallback
            ProdukHarga::query()->delete();
            Produk::query()->delete();
        }

        return redirect()->route('admin.produk.index')->with('success', 'Data produk berhasil direset.');
    }
}
