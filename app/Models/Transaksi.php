<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory, LogsActivity;

    protected $table = 'transaksi';
    
    protected $fillable = [
        'kode_transaksi',
        'tanggal_transaksi',
        'total_harga',
        'jumlah_uang',
        'kembalian',
        'metode_pembayaran',
        'keterangan_bon',
        'user_id'
    ];

    protected $casts = [
        'tanggal_transaksi' => 'datetime',
        'total_harga' => 'decimal:2',
        'jumlah_uang' => 'decimal:2',
        'kembalian' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function pemesananProduk()
    {
        return $this->hasMany(PemesananProduk::class, 'kode_transaksi', 'kode_transaksi');
    }

    public function produk()
    {
        return $this->hasManyThrough(
            Produk::class,
            PemesananProduk::class,
            'transaksi_id',
            'id',
            'id',
            'id_produk'
        );
    }

}
