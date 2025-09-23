<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\ProdukHarga;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;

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
            'kategori_harga.*' => 'required|string',
            'harga_kategori.*' => 'required|string',
        ]);

        $validatedData['nama'] = ucfirst($validatedData['nama']);

        $produk = Produk::create([
            'nama' => $validatedData['nama'],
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
}
