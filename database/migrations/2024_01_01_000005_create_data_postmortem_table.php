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
        Schema::create('data_postmortem', function (Blueprint $table) {
            $table->id();
            $table->string('kode_postmortem', 50)->unique();

            // Aturan Integritas: CASCADE pada data turunan dari tabel jenazah
            $table->foreignId('jenazah_id')
                ->constrained('jenazah')
                ->cascadeOnDelete();

            // Aturan Integritas: RESTRICT untuk penanggung jawab medis
            $table->foreignId('penanggung_jawab_medis_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->enum('jenis_kelamin', [
                'laki_laki',
                'perempuan',
                'tidak_dapat_ditentukan'
            ]);
            $table->string('golongan_darah', 10)->nullable();

            // Atribut fisik menggunakan tipe DECIMAL
            $table->decimal('tinggi_badan', 5, 2)->comment('Tinggi badan jenazah dalam cm (DECIMAL)');
            $table->decimal('berat_badan', 5, 2)->nullable()->comment('Berat badan jenazah dalam kg (DECIMAL)');

            $table->string('warna_kulit', 50)->nullable();
            $table->text('ciri_khusus_fisik')->nullable()->comment('Deskripsi temuan fisik, tato, deformitas');
            $table->text('data_odontologi')->nullable()->comment('Hasil pemeriksaan odontogram postmortem');
            $table->text('profil_dna')->nullable()->comment('Profil DNA sampel postmortem');
            $table->text('penyebab_kematian')->nullable();
            $table->dateTime('perkiraan_waktu_kematian')->nullable();
            $table->text('catatan_autopsi')->nullable();
            $table->dateTime('tanggal_pemeriksaan');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('data_postmortem');
    }
};
