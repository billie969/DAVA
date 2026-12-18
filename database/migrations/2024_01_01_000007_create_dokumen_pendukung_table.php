<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('dokumen_pendukung', function (Blueprint $table) {
            $table->id();

            // Aturan Integritas: CASCADE pada data turunan
            // Kolom nullable untuk Exclusive Arc (Mutex Foreign Key)
            $table->foreignId('data_antemortem_id')
                ->nullable()
                ->constrained('data_antemortem')
                ->cascadeOnDelete();

            $table->foreignId('data_postmortem_id')
                ->nullable()
                ->constrained('data_postmortem')
                ->cascadeOnDelete();

            $table->string('judul_dokumen');
            $table->enum('jenis_dokumen', [
                'foto_wajah_korban',
                'foto_ciri_khusus',
                'foto_jenazah',
                'rontgen_gigi',
                'odontogram',
                'rekam_medis',
                'hasil_uji_dna',
                'sidik_jari',
                'identitas_resmi',
                'lainnya'
            ]);
            $table->string('nomor_dokumen', 100)->nullable();
            $table->string('file_path');
            $table->string('file_extension', 10)->nullable();
            $table->decimal('file_size_kb', 8, 2)->nullable()->comment('Ukuran berkas dalam KB (DECIMAL)');
            $table->text('keterangan')->nullable();
            $table->dateTime('diunggah_pada');
            $table->timestamps();
        });

        // Perintah SQL mentah PostgreSQL 15: Menjamin salah satu relasi (Antemortem ATAU Postmortem) terisi
        // Menggunakan fungsi bawaan PostgreSQL: num_nonnulls(...) = 1
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('
                ALTER TABLE dokumen_pendukung 
                ADD CONSTRAINT chk_dokumen_pendukung_owner 
                CHECK (num_nonnulls(data_antemortem_id, data_postmortem_id) = 1);
            ');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop CHECK constraint sebelum drop table
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE dokumen_pendukung DROP CONSTRAINT IF EXISTS chk_dokumen_pendukung_owner;');
        }
        
        Schema::dropIfExists('dokumen_pendukung');
    }
};
