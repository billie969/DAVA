<?php

namespace App\Policies;

use App\Models\User;
use App\Models\KecocokanIdentifikasi;

class KecocokanIdentifikasiPolicy
{
    /**
     * Otorisasi melihat matriks rekonsiliasi.
     * ADMIN, PETUGAS_FORENSIK, dan PETUGAS_ADMINISTRASI.
     */
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isPetugasForensik() || $user->isPetugasAdministrasi();
    }

    /**
     * Otorisasi verifikasi dan penetapan status kecocokan identifikasi (Sidang Pleno DVI).
     * Wewenang eksklusif PETUGAS_FORENSIK (Dokter Pemeriksa/Odontolog) dan ADMIN.
     */
    public function verify(User $user, KecocokanIdentifikasi $match): bool
    {
        return $user->isAdmin() || $user->isPetugasForensik();
    }

    /**
     * Otorisasi pembatalan/penghapusan hasil rekonsiliasi.
     * Hanya ADMIN.
     */
    public function delete(User $user, KecocokanIdentifikasi $match): bool
    {
        return $user->isAdmin();
    }
}
