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
        Schema::create('data_antemortem', function (Blueprint $table) {
            $table->id();
            $table->string('kode_antemortem', 50)->unique();

            // Aturan Integritas: CASCADE pada data turunan dari laporan kehilangan
            $table->foreignId('laporan_kehilangan_id')
                ->constrained('laporan_kehilangan')
                ->cascadeOnDelete();

            // Aturan Integritas: RESTRICT untuk penanggung jawab medis
            $table->foreignId('penanggung_jawab_medis_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->enum('jenis_kelamin', ['laki_laki', 'perempuan']);
            $table->string('golongan_darah', 10)->nullable();

            // Atribut fisik menggunakan tipe DECIMAL
            $table->decimal('tinggi_badan', 5, 2)->comment('Tinggi badan dalam cm (DECIMAL)');
            $table->decimal('berat_badan', 5, 2)->nullable()->comment('Berat badan dalam kg (DECIMAL)');

            $table->string('warna_kulit', 50)->nullable();
            $table->text('ciri_khusus_fisik')->nullable()->comment('Tato, bekas luka/operasi, tahi lalat');
            $table->text('data_odontologi')->nullable()->comment('Formula gigi, tambalan, kawat gigi antemortem');
            $table->text('profil_dna')->nullable()->comment('Profil alel DNA rujukan keluarga');
            $table->text('pakaian_terakhir')->nullable();
            $table->text('aksesoris_terakhir')->nullable();
            $table->text('riwayat_medis')->nullable();
            $table->dateTime('tanggal_pencatatan');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('data_antemortem');
    }
};
