<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\User;
use App\Models\LaporanKehilangan;
use App\Models\DataPostmortem;
use App\Models\KecocokanIdentifikasi;
use App\Policies\LaporanKehilanganPolicy;
use App\Policies\DataPostmortemPolicy;
use App\Policies\KecocokanIdentifikasiPolicy;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * Pemetaan model ke Laravel Policy.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        LaporanKehilangan::class     => LaporanKehilanganPolicy::class,
        DataPostmortem::class        => DataPostmortemPolicy::class,
        KecocokanIdentifikasi::class => KecocokanIdentifikasiPolicy::class,
    ];

    /**
     * Mendaftarkan layanan autentikasi / otorisasi (Gates & RBAC).
     */
    public function boot(): void
    {
        $this->registerPolicies();

        // 1. Gate: Kontrol Penuh Administrator
        Gate::define('admin-control', function (User $user) {
            return $user->isAdmin();
        });

        // 2. Gate: Akses Audit Log Keamanan & Aktivitas Sistem (Eksklusif ADMIN)
        Gate::define('view-audit-log', function (User $user) {
            return $user->isAdmin();
        });

        // 3. Gate: Pengelolaan Data Forensik & Kamar Jenazah (ADMIN & PETUGAS_FORENSIK)
        Gate::define('manage-forensic', function (User $user) {
            return $user->isAdmin() || $user->isPetugasForensik();
        });

        // 4. Gate: Pengelolaan Berkas Antemortem & Pelayanan (ADMIN & PETUGAS_ADMINISTRASI)
        Gate::define('manage-antemortem', function (User $user) {
            return $user->isAdmin() || $user->isPetugasAdministrasi();
        });

        // 5. Gate: Verifikasi & Penetapan Sidang Rekonsiliasi (ADMIN & PETUGAS_FORENSIK)
        Gate::define('verify-reconciliation', function (User $user) {
            return $user->isAdmin() || $user->isPetugasForensik();
        });

        // 6. Gate: Pemantauan Status Mandiri (KELUARGA_PELAPOR)
        Gate::define('track-own-report', function (User $user) {
            return $user->isKeluargaPelapor() || $user->isAdmin();
        });
    }
}
