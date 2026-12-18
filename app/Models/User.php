<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // Konstanta 4 Peran Utama RBAC DAVA
    public const ROLE_ADMIN = 'admin';
    public const ROLE_PETUGAS_FORENSIK = 'petugas_forensik';
    public const ROLE_PETUGAS_ADMINISTRASI = 'petugas_administrasi';
    public const ROLE_KELUARGA_PELAPOR = 'keluarga_pelapor';

    protected $table = 'users';

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'nip_str',
        'spesialisasi',
        'no_telepon',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // =========================================================================
    // HELPER RBAC & OTORISASI
    // =========================================================================

    /**
     * Memeriksa apakah user adalah ADMIN (Kontrol penuh & audit log).
     */
    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    /**
     * Memeriksa apakah user adalah PETUGAS FORENSIK (Olah postmortem & verifikasi).
     */
    public function isPetugasForensik(): bool
    {
        return $this->role === self::ROLE_PETUGAS_FORENSIK;
    }

    /**
     * Memeriksa apakah user adalah PETUGAS ADMINISTRASI (Input antemortem & pelayanan).
     */
    public function isPetugasAdministrasi(): bool
    {
        return $this->role === self::ROLE_PETUGAS_ADMINISTRASI;
    }

    /**
     * Memeriksa apakah user adalah KELUARGA PELAPOR (Pemantauan status mandiri).
     */
    public function isKeluargaPelapor(): bool
    {
        return $this->role === self::ROLE_KELUARGA_PELAPOR;
    }

    /**
     * Memeriksa apakah user memiliki salah satu peran yang diizinkan.
     * @param string|array $roles
     */
    public function hasRole(string|array $roles): bool
    {
        if (is_array($roles)) {
            return in_array($this->role, $roles, true);
        }

        return $this->role === $roles;
    }

    /**
     * Label representatif peran untuk UI.
     */
    public function getRoleNameAttribute(): string
    {
        return match ($this->role) {
            self::ROLE_ADMIN => 'Administrator Sistem',
            self::ROLE_PETUGAS_FORENSIK => 'Petugas Forensik / PJ Medis',
            self::ROLE_PETUGAS_ADMINISTRASI => 'Petugas Administrasi & Pelayanan',
            self::ROLE_KELUARGA_PELAPOR => 'Keluarga Pelapor',
            default => 'Pengguna',
        };
    }

    // =========================================================================
    // RELASI DATA ELOQUENT
    // =========================================================================

    /**
     * Relasi ke Laporan Kehilangan yang diajukan (KELUARGA_PELAPOR).
     */
    public function laporanKehilangan(): HasMany
    {
        return $this->hasMany(LaporanKehilangan::class, 'pelapor_id');
    }

    /**
     * Relasi ke Data Antemortem yang diverifikasi (PETUGAS_ADMINISTRASI / PJ Medis).
     */
    public function dataAntemortemDiperiksa(): HasMany
    {
        return $this->hasMany(DataAntemortem::class, 'penanggung_jawab_medis_id');
    }

    /**
     * Relasi ke Data Postmortem yang diperiksa (PETUGAS_FORENSIK).
     */
    public function dataPostmortemDiperiksa(): HasMany
    {
        return $this->hasMany(DataPostmortem::class, 'penanggung_jawab_medis_id');
    }

    /**
     * Relasi ke Hasil Rekonsiliasi yang diverifikasi (PETUGAS_FORENSIK / PJ Medis).
     */
    public function kecocokanDiverifikasi(): HasMany
    {
        return $this->hasMany(KecocokanIdentifikasi::class, 'penanggung_jawab_medis_id');
    }

    /**
     * Relasi ke log audit aktivitas pengguna (ADMIN).
     */
    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class, 'user_id');
    }
}
