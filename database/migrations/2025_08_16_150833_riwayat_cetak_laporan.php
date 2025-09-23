<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_cetak_laporan', function (Blueprint $table) {
            $table->id();
            $table->string('jenis_laporan'); // contoh: "laporan produk"
            $table->date('tanggal_filter')->nullable();
            $table->time('jam_mulai')->nullable();
            $table->time('jam_selesai')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();

            // ganti timestamp jadi datetime supaya bisa pakai timezone Laravel
            $table->timestamp('dicetak_pada')->useCurrent()->nullable();

            $table->string('file_path')->nullable();
            $table->timestamps(); // created_at & updated_at

            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_cetak_laporan');
    }
};
