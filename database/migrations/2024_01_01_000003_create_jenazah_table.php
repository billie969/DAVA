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
        Schema::create('jenazah', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_jenazah', 50)->unique()->comment('Kode label/nomor kantong jenazah');
            $table->text('lokasi_penemuan');
            $table->dateTime('waktu_penemuan');
            $table->enum('kondisi_jenazah', [
                'utuh',
                'rusak_ringan',
                'dekomposisi_lanjut',
                'terbakar',
                'kerangka',
                'bagian_tubuh'
            ]);
            $table->enum('jenis_kelamin_dugaan', [
                'laki_laki',
                'perempuan',
                'tidak_dapat_ditentukan'
            ])->default('tidak_dapat_ditentukan');
            $table->enum('status_jenazah', [
                'belum_teridentifikasi',
                'teridentifikasi',
                'diserahkan_keluarga'
            ])->default('belum_teridentifikasi');
            $table->string('kantong_jenazah_kode', 50)->nullable();
            $table->string('petugas_evakuasi')->nullable();
            $table->text('catatan_penemuan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jenazah');
    }
};
