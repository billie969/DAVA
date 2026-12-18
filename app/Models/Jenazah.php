<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Jenazah extends Model
{
    use HasFactory;

    protected $table = 'jenazah';

    protected $fillable = [
        'nomor_jenazah',
        'lokasi_penemuan',
        'waktu_penemuan',
        'kondisi_jenazah',
        'jenis_kelamin_dugaan',
        'status_jenazah',
        'kantong_jenazah_kode',
        'petugas_evakuasi',
        'catatan_penemuan',
    ];

    protected $casts = [
        'waktu_penemuan' => 'datetime',
    ];

    /**
     * Relasi ke Data Postmortem turunan hasil pemeriksaan kamar jenazah.
     * Foreign Key integrity: CASCADE (Data postmortem akan ikut terhapus jika entitas jenazah dihapus).
     */
    public function dataPostmortem(): HasOne
    {
        return $this->hasOne(DataPostmortem::class, 'jenazah_id');
    }
}
