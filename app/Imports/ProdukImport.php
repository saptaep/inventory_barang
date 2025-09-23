<?php

namespace App\Imports;

use App\Models\Produk;
use App\Models\ProdukHarga;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ProdukImport implements ToCollection, WithHeadingRow
{
    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            // Skip rows where nama is empty or null
            if (empty($row['nama']) || is_null($row['nama'])) {
                continue;
            }

            // Create or update product
            $produk = Produk::firstOrCreate(
                ['nama' => trim($row['nama'])],
                ['status' => $row['status'] ?? 'tersedia']
            );

            // Log product creation/update
            \Log::info("Processing product: {$produk->nama} (ID: {$produk->id})");

            // Parse Harga and Satuan columns
            if (isset($row['harga']) && !empty($row['harga']) && isset($row['satuan']) && !empty($row['satuan'])) {
                $harga = (int) str_replace(['.', ','], '', $row['harga']);
                $kategori = trim($row['satuan']);

                ProdukHarga::create([
                    'id_produk' => $produk->id,
                    'kategori' => $kategori,
                    'harga' => $harga,
                ]);

                \Log::info("Created price record: {$produk->nama} - {$kategori}: {$harga}");
            }
        }
    }
}
