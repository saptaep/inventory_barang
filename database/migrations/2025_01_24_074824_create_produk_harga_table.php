<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('produk_harga', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_produk')->constrained('produk')->onDelete('cascade');
            $table->string('kategori');
            $table->decimal('harga', 20, 2); // simpan sebagai angka, bukan string 'Rp 20.000'
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('produk_harga');
    }
};
