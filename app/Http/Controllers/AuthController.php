<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\AuditLog;
use App\Models\User;

class AuthController extends Controller
{
   
    public function showLoginForm()
    {
        if (Auth::check()) {
            $user = Auth::user();
            if ($user->role === User::ROLE_KELUARGA_PELAPOR) {
                return redirect()->route('portal-keluarga.index');
            }
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'no_telepon' => ['nullable', 'string', 'max:30'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.unique' => 'Alamat email sudah terdaftar.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak sesuai.',
        ]);

        $user = DB::transaction(function () use ($validated, $request) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'no_telepon' => $validated['no_telepon'] ?? null,
                'password' => Hash::make($validated['password']),
                'role' => User::ROLE_KELUARGA_PELAPOR,
            ]);

            AuditLog::create([
                'user_id' => $user->id,
                'action' => 'REGISTER',
                'module' => 'AUTH',
                'description' => "Pengguna {$user->name} mendaftarkan akun keluarga pelapor.",
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'properties' => [
                    'email' => $user->email,
                    'role' => $user->role,
                ],
                'created_at' => now(),
            ]);

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('portal-keluarga.index')
            ->with('success', "Akun berhasil dibuat. Selamat datang, {$user->name}.");
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ], [
            'email.required'    => 'Alamat surel (email) wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            // Mencegah Session Fixation Attack
            $request->session()->regenerate();

            /** @var User $user */
            $user = Auth::user();

            // Catat log keberhasilan login ke Audit Log
            AuditLog::record(
                action: 'LOGIN',
                module: 'AUTH',
                description: "Pengguna {$user->name} berhasil masuk ke sistem dengan peran [{$user->role_name}].",
                properties: [
                    'email' => $user->email,
                    'role'  => $user->role,
                ]
            );

     
            if ($user->role === User::ROLE_KELUARGA_PELAPOR) {
                return redirect()->intended(route('portal-keluarga.index'))
                    ->with('success', "Selamat datang, {$user->name}. Anda berada di Portal Pemantauan Mandiri Laporan Kehilangan.");
            }

            $spesialisasi = $user->spesialisasi ? " ({$user->spesialisasi})" : '';
            $welcomeMessage = match ($user->role) {
                User::ROLE_PETUGAS_FORENSIK => "Selamat bertugas, {$user->name}{$spesialisasi}. Dashboard dan modul Pemeriksaan Forensik siap digunakan.",
                User::ROLE_PETUGAS_ADMINISTRASI => "Selamat datang, {$user->name}. Dashboard dan modul Registrasi & Pelayanan Antemortem aktif.",
                default => "Selamat datang di Pusat Komando DAVA, {$user->name} [Administrator].",
            };

            return redirect()->intended(route('dashboard'))
                ->with('success', $welcomeMessage);
        }

        // Catat kegagalan login untuk audit keamanan
        AuditLog::record(
            action: 'LOGIN_FAILED',
            module: 'AUTH',
            description: "Upaya login gagal untuk surel: {$request->input('email')}",
            properties: ['email' => $request->input('email')]
        );

        return back()
            ->withInput($request->only('email', 'remember'))
            ->withErrors([
                'email' => 'Kombinasi alamat email dan kata sandi yang Anda masukkan tidak sesuai.',
            ]);
    }

    /**
     * Memproses keluar (logout) dan menghancurkan sesi.
     */
    public function logout(Request $request)
    {
        if (Auth::check()) {
            $user = Auth::user();
            AuditLog::record(
                action: 'LOGOUT',
                module: 'AUTH',
                description: "Pengguna {$user->name} ({$user->role}) keluar dari sesi sistem."
            );
        }

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('info', 'Anda telah berhasil keluar dari sesi sistem DAVA.');
    }
}
