<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DataAntemortem extends Model
{
    use HasFactory;

    protected $table = 'data_antemortem';

    protected $fillable = [
        'kode_antemortem',
        'laporan_kehilangan_id',
        'penanggung_jawab_medis_id',
        'jenis_kelamin',
        'golongan_darah',
        'tinggi_badan',
        'berat_badan',
        'warna_kulit',
        'ciri_khusus_fisik',
        'data_odontologi',
        'profil_dna',
        'pakaian_terakhir',
        'aksesoris_terakhir',
        'riwayat_medis',
        'tanggal_pencatatan',
    ];

    /**
     * Type casting untuk menjamin atribut fisik dikelola sebagai tipe desimal berpresisi.
     */
    protected $casts = [
        'tinggi_badan' => 'decimal:2',
        'berat_badan' => 'decimal:2',
        'tanggal_pencatatan' => 'datetime',
    ];

    /**
     * Relasi ke Laporan Kehilangan (Induk data turunan).
     * Foreign Key integrity: CASCADE.
     */
    public function laporanKehilangan(): BelongsTo
    {
        return $this->belongsTo(LaporanKehilangan::class, 'laporan_kehilangan_id');
    }

    /**
     * Relasi ke Dokter / Penanggung Jawab Medis (User).
     * Foreign Key integrity: RESTRICT.
     */
    public function penanggungJawabMedis(): BelongsTo
    {
        return $this->belongsTo(User::class, 'penanggung_jawab_medis_id');
    }

    /**
     * Relasi ke Dokumen Pendukung Antemortem (Foto korban, rontgen lama, rekam medis).
     * Foreign Key integrity: CASCADE.
     */
    public function dokumenPendukung(): HasMany
    {
        return $this->hasMany(DokumenPendukung::class, 'data_antemortem_id');
    }

    /**
     * Relasi ke riwayat rekonsiliasi kecocokan identifikasi.
     * Foreign Key integrity: CASCADE.
     */
    public function kecocokanIdentifikasi(): HasMany
    {
        return $this->hasMany(KecocokanIdentifikasi::class, 'data_antemortem_id');
    }
}
