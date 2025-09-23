<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePemesananProdukTable extends Migration
{
    public function up()
    {
        Schema::create('pemesanan_produk', function (Blueprint $table) {
            $table->id();
            $table->string('no_transaksi')->index(); // ✅ tambahan untuk grouping transaksi
            $table->unsignedBigInteger('id_produk');
            $table->unsignedBigInteger('id_produk_harga');
            $table->integer('jumlah');
            $table->decimal('total_harga', 20, 2);
            $table->string('metode_pembayaran'); // tanpa after()
            $table->string('keterangan_bon')->nullable();
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable(); // agar bisa kosong

            $table->foreign('id_produk')->references('id')->on('produk')->onDelete('cascade');
            $table->foreign('id_produk_harga')->references('id')->on('produk_harga')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('pemesanan_produk');
    }
}