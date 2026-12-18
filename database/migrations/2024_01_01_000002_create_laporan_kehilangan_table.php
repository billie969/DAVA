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
        Schema::create('laporan_kehilangan', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_laporan', 50)->unique();
            
            // Aturan Integritas: SET NULL pada pelaporan jika user pelapor dihapus
            $table->foreignId('pelapor_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('nama_pelapor');
            $table->string('hubungan_pelapor', 50)->comment('Hubungan dengan korban: Ayah, Ibu, Anak, Pasangan, dll.');
            $table->string('kontak_pelapor', 30);
            $table->string('nama_korban_hilang');
            $table->string('tempat_terakhir_dilihat');
            $table->dateTime('tanggal_terakhir_dilihat');
            $table->enum('status_laporan', [
                'menunggu_verifikasi',
                'diproses',
                'teridentifikasi',
                'ditutup'
            ])->default('menunggu_verifikasi');
            $table->text('catatan_pelaporan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laporan_kehilangan');
    }
};
