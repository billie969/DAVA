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
        Schema::create('kecocokan_identifikasi', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_rekonsiliasi', 50)->unique();

            // Aturan Integritas: CASCADE pada data turunan rekonsiliasi AM & PM
            $table->foreignId('data_antemortem_id')
                ->constrained('data_antemortem')
                ->cascadeOnDelete();

            $table->foreignId('data_postmortem_id')
                ->constrained('data_postmortem')
                ->cascadeOnDelete();

            // Aturan Integritas: RESTRICT untuk dokter/penanggung jawab medis yang memverifikasi
            $table->foreignId('penanggung_jawab_medis_id')
                ->constrained('users')
                ->restrictOnDelete();

            // Atribut kuantitatif/skor kecocokan bertipe DECIMAL
            $table->decimal('skor_kecocokan', 5, 2)->comment('Skor persentase kecocokan 0.00 - 100.00 (DECIMAL)');

            $table->enum('status_kecocokan', [
                'meragukan',
                'kemungkinan_cocok',
                'teridentifikasi_terkonfirmasi',
                'bukan_kecocokan'
            ])->default('kemungkinan_cocok');

            $table->string('metode_identifikasi')->comment('Primer (DNA, Odontologi, Sidik Jari) atau Sekunder (Medis, Properti)');
            $table->text('catatan_rekonsiliasi')->nullable();
            $table->dateTime('tanggal_rekonsiliasi');
            $table->timestamps();

            // Menghindari duplikasi pasangan antemortem dan postmortem yang sama
            $table->unique(['data_antemortem_id', 'data_postmortem_id'], 'uniq_am_pm_match');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kecocokan_identifikasi');
    }
};
