<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('transaksi', function (Blueprint $table) {
            $table->id();
            $table->string('kode_transaksi')->unique();
            $table->dateTime('tanggal_transaksi');
            $table->decimal('total_harga', 15, 2);
            $table->decimal('jumlah_uang', 15, 2)->nullable();
            $table->decimal('kembalian', 15, 2)->nullable();
            $table->string('metode_pembayaran');
            $table->string('keterangan_bon')->nullable();
            $table->foreignId('user_id')->constrained('users');
            $table->timestamps();
        });

        // Update pemesanan_produk untuk referensi ke transaksi
        Schema::table('pemesanan_produk', function (Blueprint $table) {
            $table->foreignId('transaksi_id')->nullable()->constrained('transaksi');
            $table->string('kode_transaksi')->nullable();
        });
    }

    public function down()
    {
        Schema::table('pemesanan_produk', function (Blueprint $table) {
            $table->dropForeign(['transaksi_id']);
            $table->dropColumn(['transaksi_id', 'kode_transaksi']);
        });
        
        Schema::dropIfExists('transaksi');
    }
};
