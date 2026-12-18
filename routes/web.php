<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AntemortemController;
use App\Http\Controllers\PostmortemController;
use App\Http\Controllers\RekonsiliasiController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\PortalKeluargaController;
use App\Http\Controllers\UserAccountController;


Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:6,1')->name('register.post');
});


Route::middleware('auth')->group(function () {
    // Logout sesi
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Root redirect cerdas berdasarkan peran pengguna
    Route::get('/', function () {
        $user = auth()->user();
        if ($user->role === 'keluarga_pelapor') {
            return redirect()->route('portal-keluarga.index');
        }
        return redirect()->route('dashboard');
    });

    // 1. MODUL UMUM & DASHBOARD
    Route::middleware('role:admin,petugas_forensik,petugas_administrasi')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/rekonsiliasi', [RekonsiliasiController::class, 'index'])->name('rekonsiliasi.index');
    });

    // 2. MODUL ANTEMORTEM & PELAYANAN
    Route::middleware('role:admin,petugas_administrasi')->prefix('antemortem')->name('antemortem.')->group(function () {
        Route::get('/create', [AntemortemController::class, 'create'])->name('create');
        Route::post('/', [AntemortemController::class, 'store'])->name('store');
    });

    // 3. MODUL POSTMORTEM & FORENSIK
    Route::middleware('role:admin,petugas_forensik')->prefix('postmortem')->name('postmortem.')->group(function () {
        Route::get('/create', [PostmortemController::class, 'create'])->name('create');
        Route::post('/', [PostmortemController::class, 'store'])->name('store');
    });

    // 4. MODUL KELUARGA PELAPOR
    Route::middleware('role:keluarga_pelapor,admin')->prefix('portal-keluarga')->name('portal-keluarga.')->group(function () {
        Route::get('/', [PortalKeluargaController::class, 'index'])->name('index');
        Route::get('/laporan/buat', [PortalKeluargaController::class, 'create'])->name('create');
        Route::post('/laporan', [PortalKeluargaController::class, 'store'])->name('store');
        Route::get('/{id}', [PortalKeluargaController::class, 'show'])->name('show');
    });

    // 5. MODUL EKSKLUSIF ADMIN
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/audit-log', [AuditLogController::class, 'index'])->name('audit-log');
        Route::get('/users', [UserAccountController::class, 'index'])->name('users.index');
        Route::get('/users/create', [UserAccountController::class, 'create'])->name('users.create');
        Route::post('/users', [UserAccountController::class, 'store'])->name('users.store');
    });
});