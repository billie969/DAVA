<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KecocokanIdentifikasi extends Model
{
    use HasFactory;

    protected $table = 'kecocokan_identifikasi';

    protected $fillable = [
        'nomor_rekonsiliasi',
        'data_antemortem_id',
        'data_postmortem_id',
        'penanggung_jawab_medis_id',
        'skor_kecocokan',
        'status_kecocokan',
        'metode_identifikasi',
        'catatan_rekonsiliasi',
        'tanggal_rekonsiliasi',
    ];

    /**
     * Type casting untuk skor kecocokan desimal dan tanggal rekonsiliasi.
     */
    protected $casts = [
        'skor_kecocokan' => 'decimal:2',
        'tanggal_rekonsiliasi' => 'datetime',
    ];

    /**
     * Relasi ke berkas Data Antemortem.
     * Foreign Key integrity: CASCADE.
     */
    public function dataAntemortem(): BelongsTo
    {
        return $this->belongsTo(DataAntemortem::class, 'data_antemortem_id');
    }

    /**
     * Relasi ke berkas Data Postmortem.
     * Foreign Key integrity: CASCADE.
     */
    public function dataPostmortem(): BelongsTo
    {
        return $this->belongsTo(DataPostmortem::class, 'data_postmortem_id');
    }

    /**
     * Relasi ke Dokter / Penanggung Jawab Medis yang menetapkan status identifikasi.
     * Foreign Key integrity: RESTRICT.
     */
    public function penanggungJawabMedis(): BelongsTo
    {
        return $this->belongsTo(User::class, 'penanggung_jawab_medis_id');
    }
}
