<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DokumenPendukung extends Model
{
    use HasFactory;

    protected $table = 'dokumen_pendukung';

    protected $fillable = [
        'data_antemortem_id',
        'data_postmortem_id',
        'judul_dokumen',
        'jenis_dokumen',
        'nomor_dokumen',
        'file_path',
        'file_extension',
        'file_size_kb',
        'keterangan',
        'diunggah_pada',
    ];

    protected $casts = [
        'file_size_kb' => 'decimal:2',
        'diunggah_pada' => 'datetime',
    ];

    /**
     * Relasi ke Data Antemortem (bila dokumen milik berkas Antemortem).
     * Foreign Key integrity: CASCADE.
     */
    public function dataAntemortem(): BelongsTo
    {
        return $this->belongsTo(DataAntemortem::class, 'data_antemortem_id');
    }

    /**
     * Relasi ke Data Postmortem (bila dokumen milik berkas Postmortem).
     * Foreign Key integrity: CASCADE.
     */
    public function dataPostmortem(): BelongsTo
    {
        return $this->belongsTo(DataPostmortem::class, 'data_postmortem_id');
    }

    /**
     * Accessor untuk mendeteksi induk pemilik dokumen (Exclusive Arc Helper).
     * Di level PostgreSQL, constraint CHECK (num_nonnulls(data_antemortem_id, data_postmortem_id) = 1)
     * menjamin bahwa tepat satu dari dua kolom ini yang tidak bernilai null.
     */
    public function getPemilikTypeAttribute(): string
    {
        return !is_null($this->data_antemortem_id) ? 'antemortem' : 'postmortem';
    }

    /**
     * Mengambil model entitas pemilik dokumen secara dinamis.
     */
    public function getPemilikAttribute(): Model|null
    {
        return $this->dataAntemortem ?? $this->dataPostmortem;
    }
}
