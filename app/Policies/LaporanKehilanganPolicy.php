<?php

namespace App\Policies;

use App\Models\User;
use App\Models\LaporanKehilangan;

class LaporanKehilanganPolicy
{
    /**
     * Otorisasi melihat daftar seluruh laporan kehilangan.
     * ADMIN, PETUGAS_ADMINISTRASI, dan PETUGAS_FORENSIK dapat melihat daftar.
     */
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isPetugasAdministrasi() || $user->isPetugasForensik();
    }

    /**
     * Otorisasi melihat detail laporan spesifik.
     * KELUARGA_PELAPOR hanya boleh memantau laporan yang diajukannya sendiri!
     */
    public function view(User $user, LaporanKehilangan $laporan): bool
    {
        // Admin dan petugas administrasi/forensik memiliki akses dinas
        if ($user->isAdmin() || $user->isPetugasAdministrasi() || $user->isPetugasForensik()) {
            return true;
        }

        // Keluarga pelapor: Hanya laporan miliknya sendiri (Pemantauan Status Mandiri)
        return $user->isKeluargaPelapor() && $laporan->pelapor_id === $user->id;
    }

    /**
     * Otorisasi membuat laporan baru.
     * ADMIN, PETUGAS_ADMINISTRASI, atau KELUARGA_PELAPOR.
     */
    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isPetugasAdministrasi() || $user->isKeluargaPelapor();
    }

    /**
     * Otorisasi mengubah data laporan kehilangan.
     * Hanya ADMIN dan PETUGAS_ADMINISTRASI. Petugas Forensik & Keluarga tidak boleh merubah berkas dinas.
     */
    public function update(User $user, LaporanKehilangan $laporan): bool
    {
        return $user->isAdmin() || $user->isPetugasAdministrasi();
    }

    /**
     * Otorisasi menghapus laporan kehilangan.
     * Kontrol penuh hanya dimiliki ADMIN.
     */
    public function delete(User $user, LaporanKehilangan $laporan): bool
    {
        return $user->isAdmin();
    }
}
