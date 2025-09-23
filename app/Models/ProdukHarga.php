<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProdukHarga extends Model
{
    use HasFactory;

    protected $table = 'produk_harga';

    protected $fillable = [
        'id_produk',
        'kategori',
        'harga',
    ];

    /**
     * Override the boot method to disable automatic logging for product price creation
     * We'll use custom consolidated logging instead
     */
    protected static function boot()
    {
        parent::boot();

        // Disable automatic logging for created/updated events
        // We'll handle this manually in the controller
        static::created(function (self $model) {
            // Don't log automatically - handled in controller
        });

        static::updated(function (self $model) {
            // Don't log automatically - handled in controller
        });
    }

    public function produk()
    {
        return $this->belongsTo(Produk::class, 'id_produk');
    }
    public function hargaKategori()
    {
    return $this->belongsTo(ProdukHarga::class, 'id_produk_harga');
    }

}
