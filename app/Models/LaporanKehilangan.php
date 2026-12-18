<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class LaporanKehilangan extends Model
{
    use HasFactory;

    protected $table = 'laporan_kehilangan';

    protected $fillable = [
        'nomor_laporan',
        'pelapor_id',
        'nama_pelapor',
        'hubungan_pelapor',
        'kontak_pelapor',
        'nama_korban_hilang',
        'tempat_terakhir_dilihat',
        'tanggal_terakhir_dilihat',
        'status_laporan',
        'catatan_pelaporan',
    ];

    protected $casts = [
        'tanggal_terakhir_dilihat' => 'datetime',
    ];

    /**
     * Relasi ke Pelapor (User).
     * Foreign Key integrity: SET NULL.
     */
    public function pelapor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pelapor_id');
    }

    /**
     * Relasi ke berkas Data Antemortem turunan.
     * Foreign Key integrity: CASCADE (Data antemortem akan ikut terhapus jika laporan ini dihapus).
     */
    public function dataAntemortem(): HasOne
    {
        return $this->hasOne(DataAntemortem::class, 'laporan_kehilangan_id');
    }
}
