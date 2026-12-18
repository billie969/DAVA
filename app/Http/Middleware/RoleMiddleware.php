<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\AuditLog;

class RoleMiddleware
{
    /**
     * Menangani pemeriksaan otorisasi berbasis peran (RBAC) pada rute.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  ...$roles  Daftar peran yang diizinkan (misal: 'admin', 'petugas_forensik')
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        // 1. Verifikasi apakah pengguna telah login
        if (!$request->user()) {
            return redirect()->route('login')
                ->with('error', 'Sesi telah berakhir atau Anda belum login. Silakan masuk terlebih dahulu.');
        }

        $user = $request->user();

        // 2. Periksa kecocokan peran pengguna
        if (!in_array($user->role, $roles, true)) {
            // Catat upaya akses tidak terotorisasi ke Audit Log untuk pemantauan ADMIN
            AuditLog::record(
                action: 'ACCESS_DENIED',
                module: 'SECURITY',
                description: "Pengguna {$user->name} ({$user->role}) mencoba mengakses rute terproteksi: {$request->path()} [Ditolak]",
                properties: [
                    'attempted_path'  => $request->path(),
                    'required_roles'  => $roles,
                    'user_role'       => $user->role,
                ]
            );

            // Jika meminta JSON API
            if ($request->expectsJson()) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Akses ditolak. Anda tidak memiliki otoritas peran untuk mengakses sumber daya ini.',
                    'allowed_roles' => $roles,
                ], 403);
            }

            // Tampilkan pesan error dan kembalikan ke dashboard yang sesuai
            $redirectRoute = $user->isKeluargaPelapor() ? 'portal-keluarga.index' : 'dashboard';

            return redirect()->route($redirectRoute)
                ->with('error', "Akses Ditolak (403 Forbidden): Peran Anda sebagai [{$user->role_name}] tidak diizinkan mengakses modul tersebut.");
        }

        return $next($request);
    }
}
