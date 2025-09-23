<?php

namespace App\Exports;

use App\Models\Produk;
use App\Models\ProdukHarga;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ProdukExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        $data = collect();

        $produks = Produk::with('hargaKategori')->get();

        foreach ($produks as $produk) {
            $hargaKategori = $produk->hargaKategori ?? collect();

            if ($hargaKategori->count() > 0) {
                foreach ($hargaKategori as $harga) {
                    $data->push([
                        'id' => $produk->id,
                        'nama' => $produk->nama,
                        'harga' => $harga->harga,
                        'satuan' => $harga->kategori,
                        'status' => $produk->status,
                    ]);
                }
            } else {
                $data->push([
                    'id' => $produk->id,
                    'nama' => $produk->nama,
                    'harga' => '',
                    'satuan' => '',
                    'status' => $produk->status,
                ]);
            }
        }

        return $data;
    }

    public function headings(): array
    {
        return [
            '#',
            'Nama',
            'Harga',
            'Satuan',
            'Status'
        ];
    }
}
