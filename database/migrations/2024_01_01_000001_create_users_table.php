<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            
            // 4 Peran Pengguna (RBAC DAVA):
            // 1. ADMIN (Kontrol penuh & audit log)
            // 2. PETUGAS_FORENSIK (Olah postmortem & verifikasi rekonsiliasi)
            // 3. PETUGAS_ADMINISTRASI (Input antemortem & pelayanan masyarakat)
            // 4. KELUARGA_PELAPOR (Pemantauan status mandiri)
            $table->enum('role', [
                'admin',
                'petugas_forensik',
                'petugas_administrasi',
                'keluarga_pelapor'
            ])->default('keluarga_pelapor');

            $table->string('nip_str')->nullable()->comment('Nomor Induk Pegawai / STR Tenaga Medis Forensik');
            $table->string('spesialisasi')->nullable()->comment('Bidang keahlian: Forensik, Odontologi, DNA, Administrasi DVI');
            $table->string('no_telepon', 30)->nullable();
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
