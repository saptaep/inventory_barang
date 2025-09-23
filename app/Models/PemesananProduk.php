<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;

class PemesananProduk extends Model
{
    use HasFactory, LogsActivity;

    protected $table = 'pemesanan_produk';

    protected $fillable = [
        'no_transaksi',
        'kode_transaksi',
        'user_id',
        'id_produk',
        'id_produk_harga',
        'jumlah',
        'total_harga',
        'metode_pembayaran',
        'keterangan_bon',
    ];

    public function produk()
    {
        return $this->belongsTo(Produk::class, 'id_produk');
    }

    public function produkHarga()
    {
        return $this->belongsTo(ProdukHarga::class, 'id_produk_harga');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get identifier for the model (custom descriptive format for activity logs).
     */
    protected function getIdentifier(): string
    {
        // Ensure relationships are loaded
        if (!$this->relationLoaded('user')) {
            $this->load('user');
        }

        if (!$this->relationLoaded('produk')) {
            $this->load('produk');
        }

        if (!$this->relationLoaded('produkHarga')) {
            $this->load('produkHarga');
        }

        $userName = $this->user ? $this->user->name : 'Unknown User';
        $productName = $this->produk ? $this->produk->nama : 'Unknown Product';
        $totalHarga = $this->total_harga ?? 0;
        $formattedHarga = number_format($totalHarga, 0, ',', '.');
        $kategori = $this->produkHarga ? $this->produkHarga->kategori : 'Unknown';

        return "{$userName} {$formattedHarga}/{$kategori}";
    }

    /**
     * Get the activity description with detailed information.
     */
    protected function getActivityDescription(string $action): string
    {
        // Ensure relationships are loaded
        if (!$this->relationLoaded('user')) {
            $this->load('user');
        }

        if (!$this->relationLoaded('produk')) {
            $this->load('produk');
        }

        if (!$this->relationLoaded('produkHarga')) {
            $this->load('produkHarga');
        }

        $userName = $this->user ? $this->user->name : 'Unknown User';
        $productName = $this->produk ? $this->produk->nama : 'Unknown Product';
        $totalHarga = $this->total_harga ?? 0;
        $formattedHarga = number_format($totalHarga, 0, ',', '.');
        $kategori = $this->produkHarga ? $this->produkHarga->kategori : 'Unknown';
        $jumlah = $this->jumlah ?? 1;

        // Calculate subtotal (total_harga * jumlah)
        $subtotal = $totalHarga * $jumlah;
        $formattedSubtotal = number_format($subtotal, 0, ',', '.');

        $baseDescription = match($action) {
            'created' => "Menambahkan Pemesanan Produk: {$userName}{$jumlah} Qty {$jumlah} {$formattedHarga}/{$kategori} Sub Total {$formattedSubtotal}",
            'updated' => "Mengedit Pemesanan Produk: {$userName}{$jumlah} Qty {$jumlah} {$formattedHarga}/{$kategori} Sub Total {$formattedSubtotal}",
            'deleted' => "Menghapus Pemesanan Produk: {$userName}{$jumlah} Qty {$jumlah} {$formattedHarga}/{$kategori} Sub Total {$formattedSubtotal}",
            default => "Melakukan aksi {$action} pada Pemesanan Produk: {$userName}{$jumlah} Qty {$jumlah} {$formattedHarga}/{$kategori} Sub Total {$formattedSubtotal}",
        };

        return $baseDescription;
    }

    protected static function booted()
    {
        parent::booted();

        static::creating(function ($model) {
            $model->updated_at = null;
        });
    }
}
