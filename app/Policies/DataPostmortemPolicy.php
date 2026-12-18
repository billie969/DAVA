<?php

namespace App\Policies;

use App\Models\User;
use App\Models\DataPostmortem;

class DataPostmortemPolicy
{
    /**
     * Otorisasi melihat daftar berkas postmortem.
     * Hanya ADMIN dan PETUGAS_FORENSIK.
     * Dilarang untuk PETUGAS_ADMINISTRASI dan KELUARGA_PELAPOR demi kerahasiaan medikolegal jenazah.
     */
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isPetugasForensik();
    }

    /**
     * Otorisasi melihat detail pemeriksaan autopsi jenazah.
     */
    public function view(User $user, DataPostmortem $postmortem): bool
    {
        return $user->isAdmin() || $user->isPetugasForensik();
    }

    /**
     * Otorisasi membuat berkas autopsi & pemeriksaan fisik postmortem baru.
     * Hanya PETUGAS_FORENSIK dan ADMIN.
     */
    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isPetugasForensik();
    }

    /**
     * Otorisasi memperbarui hasil pemeriksaan postmortem.
     */
    public function update(User $user, DataPostmortem $postmortem): bool
    {
        return $user->isAdmin() || $user->isPetugasForensik();
    }

    /**
     * Otorisasi menghapus data pemeriksaan jenazah.
     * Hanya ADMIN (Kontrol penuh).
     */
    public function delete(User $user, DataPostmortem $postmortem): bool
    {
        return $user->isAdmin();
    }
}
