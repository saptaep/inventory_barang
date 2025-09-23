<?php 

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;

class RiwayatCetakLaporan extends Model
{
    use HasFactory, LogsActivity;

    protected $table = 'riwayat_cetak_laporan'; // ✅ pastikan sesuai
    public $timestamps = false; // ✅ biar Laravel ga cari created_at & updated_at

    protected $fillable = [
        'jenis_laporan',
        'tanggal_filter',
        'jam_mulai',
        'jam_selesai',
        'user_id',
        'dicetak_pada',
        'file_path', // ✅ tambahin
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

}
