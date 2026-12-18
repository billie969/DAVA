<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DataPostmortem extends Model
{
    use HasFactory;

    protected $table = 'data_postmortem';

    protected $fillable = [
        'kode_postmortem',
        'jenazah_id',
        'penanggung_jawab_medis_id',
        'jenis_kelamin',
        'golongan_darah',
        'tinggi_badan',
        'berat_badan',
        'warna_kulit',
        'ciri_khusus_fisik',
        'data_odontologi',
        'profil_dna',
        'penyebab_kematian',
        'perkiraan_waktu_kematian',
        'catatan_autopsi',
        'tanggal_pemeriksaan',
    ];

    /**
     * Type casting untuk atribut fisik desimal dan tanggal.
     */
    protected $casts = [
        'tinggi_badan' => 'decimal:2',
        'berat_badan' => 'decimal:2',
        'perkiraan_waktu_kematian' => 'datetime',
        'tanggal_pemeriksaan' => 'datetime',
    ];

    /**
     * Relasi ke data Jenazah fisik (Induk data turunan).
     * Foreign Key integrity: CASCADE.
     */
    public function jenazah(): BelongsTo
    {
        return $this->belongsTo(Jenazah::class, 'jenazah_id');
    }

    /**
     * Relasi ke Dokter Forensik / Penanggung Jawab Medis (User).
     * Foreign Key integrity: RESTRICT.
     */
    public function penanggungJawabMedis(): BelongsTo
    {
        return $this->belongsTo(User::class, 'penanggung_jawab_medis_id');
    }

    /**
     * Relasi ke Dokumen Pendukung Postmortem (Foto jenazah, rontgen jenazah, hasil lab DNA).
     * Foreign Key integrity: CASCADE.
     */
    public function dokumenPendukung(): HasMany
    {
        return $this->hasMany(DokumenPendukung::class, 'data_postmortem_id');
    }

    /**
     * Relasi ke riwayat rekonsiliasi kecocokan identifikasi.
     * Foreign Key integrity: CASCADE.
     */
    public function kecocokanIdentifikasi(): HasMany
    {
        return $this->hasMany(KecocokanIdentifikasi::class, 'data_postmortem_id');
    }
}
