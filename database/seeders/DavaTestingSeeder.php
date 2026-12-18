<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\LaporanKehilangan;
use App\Models\Jenazah;
use App\Models\DataAntemortem;
use App\Models\DataPostmortem;
use App\Models\KecocokanIdentifikasi;
use App\Models\DokumenPendukung;
use App\Models\AuditLog;

class DavaTestingSeeder extends Seeder
{

    public function run(): void
    {
        $admin = User::create([
            'name' => 'Kombes Pol. Dr. Irwan Setiawan (Admin DVI)',
            'email' => 'admin@dava.go.id',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_ADMIN,
            'nip_str' => '197508101999031001',
            'spesialisasi' => 'Pusat Komando Forensik & IT DVI',
            'no_telepon' => '081100000001',
        ]);

        $petugasForensik1 = User::create([
            'name' => 'dr. Budi Santoso, Sp.FM',
            'email' => 'forensik@dava.go.id',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_PETUGAS_FORENSIK,
            'nip_str' => '198005122005011002',
            'spesialisasi' => 'Spesialis Forensik & Medikolegal',
            'no_telepon' => '081234567890',
        ]);

        $petugasForensik2 = User::create([
            'name' => 'drg. Siti Aminah, Sp.OF',
            'email' => 'drg.siti@dava.go.id',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_PETUGAS_FORENSIK,
            'nip_str' => '198503142010012003',
            'spesialisasi' => 'Odontologi Forensik',
            'no_telepon' => '081298765432',
        ]);

        // PERAN 3: PETUGAS ADMINISTRASI (Input antemortem & pelayanan)
        $petugasAdmin = User::create([
            'name' => 'Hendra Pratama, S.Sos',
            'email' => 'administrasi@dava.go.id',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_PETUGAS_ADMINISTRASI,
            'nip_str' => '199002152014021004',
            'spesialisasi' => 'Registrasi & Pelayanan Korban Bencana',
            'no_telepon' => '081377889900',
        ]);

        // PERAN 4: KELUARGA PELAPOR (Pemantauan status mandiri)
        $keluarga1 = User::create([
            'name' => 'Ahmad Fauzi (Keluarga Korban Rian)',
            'email' => 'keluarga@dava.go.id', // Demo akun keluarga pelapor utama
            'password' => Hash::make('password123'),
            'role' => User::ROLE_KELUARGA_PELAPOR,
            'no_telepon' => '085711223344',
        ]);

        $keluarga2 = User::create([
            'name' => 'Dewi Lestari (Keluarga Korban Bambang)',
            'email' => 'dewi.lestari@gmail.com',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_KELUARGA_PELAPOR,
            'no_telepon' => '087855667788',
        ]);

        // -------------------------------------------------------------
        // 2. LAPORAN KEHILANGAN (PELAPORAN ANTEMORTEM OLEH KELUARGA)
        // -------------------------------------------------------------
        $laporan1 = LaporanKehilangan::create([
            'nomor_laporan' => 'LP-AM-2026-0001',
            'pelapor_id' => $keluarga1->id, // Terhubung ke user keluarga1
            'nama_pelapor' => 'Ahmad Fauzi',
            'hubungan_pelapor' => 'Ayah Kandung',
            'kontak_pelapor' => '085711223344',
            'nama_korban_hilang' => 'Rian Hidayat',
            'tempat_terakhir_dilihat' => 'Bumi Perkemahan Kaliurang Sektor C',
            'tanggal_terakhir_dilihat' => '2026-10-10 14:30:00',
            'status_laporan' => 'teridentifikasi',
            'catatan_pelaporan' => 'Korban terpisah saat banjir lahar dingin melanda jalur evakuasi.',
        ]);

        $laporan2 = LaporanKehilangan::create([
            'nomor_laporan' => 'LP-AM-2026-0002',
            'pelapor_id' => $keluarga2->id,
            'nama_pelapor' => 'Dewi Lestari',
            'hubungan_pelapor' => 'Istri',
            'kontak_pelapor' => '087855667788',
            'nama_korban_hilang' => 'Bambang Sudarsono',
            'tempat_terakhir_dilihat' => 'Pos Pengamatan Desa Sukamaju',
            'tanggal_terakhir_dilihat' => '2026-10-11 09:15:00',
            'status_laporan' => 'diproses',
            'catatan_pelaporan' => 'Korban mengenakan rompi relawan saat bertugas.',
        ]);

        // -------------------------------------------------------------
        // 3. DATA JENAZAH (POSTMORTEM INTAKE)
        // -------------------------------------------------------------
        $jenazah1 = Jenazah::create([
            'nomor_jenazah' => 'JN-PM-2026-001',
            'lokasi_penemuan' => 'Bantaran Sungai Opak, Radius 4 km dari jembatan',
            'waktu_penemuan' => '2026-10-12 07:45:00',
            'kondisi_jenazah' => 'rusak_ringan',
            'jenis_kelamin_dugaan' => 'laki_laki',
            'status_jenazah' => 'teridentifikasi',
            'kantong_jenazah_kode' => 'BAG-A-101',
            'petugas_evakuasi' => 'Tim SAR Gabungan Regu 2',
            'catatan_penemuan' => 'Ditemukan tersangkut pada bebatuan sungai, pakaian sebagian masih utuh.',
        ]);

        $jenazah2 = Jenazah::create([
            'nomor_jenazah' => 'JN-PM-2026-002',
            'lokasi_penemuan' => 'Puing Reruntuhan Pos Pengamatan Sektor Barat',
            'waktu_penemuan' => '2026-10-13 11:20:00',
            'kondisi_jenazah' => 'dekomposisi_lanjut',
            'jenis_kelamin_dugaan' => 'laki_laki',
            'status_jenazah' => 'belum_teridentifikasi',
            'kantong_jenazah_kode' => 'BAG-B-205',
            'petugas_evakuasi' => 'BPBD Unit Evakuasi Reaksi Cepat',
            'catatan_penemuan' => 'Jenazah tertimbun material lumpur sedalam 1.5 meter.',
        ]);

        // -------------------------------------------------------------
        // 4. DATA ANTEMORTEM (INPUT OLEH PETUGAS ADMINISTRASI & PJ MEDIS)
        // -------------------------------------------------------------
        $am1 = DataAntemortem::create([
            'kode_antemortem' => 'AM-2026-0001',
            'laporan_kehilangan_id' => $laporan1->id,
            'penanggung_jawab_medis_id' => $petugasForensik1->id,
            'jenis_kelamin' => 'laki_laki',
            'golongan_darah' => 'O+',
            'tinggi_badan' => 172.50,
            'berat_badan' => 68.20,
            'warna_kulit' => 'Sawo Matang',
            'ciri_khusus_fisik' => 'Tato motif burung elang di lengan kanan atas. Bekas jahitan operasi usus buntu di perut kanan bawah sepanjang 6 cm.',
            'data_odontologi' => 'Gigi Molar kedua kanan bawah (47) terdapat tambalan komposit estetis. Gigi premolar kiri atas (24) sedikit rotasi.',
            'profil_dna' => 'D3S1358: 15,16; TH01: 7,9; D21S11: 29,31.2; FGA: 21,24; VWA: 16,18',
            'pakaian_terakhir' => 'Kaos oblong hitam bergambar logo band, celana jeans biru tua merk Lea ukuran 32.',
            'aksesoris_terakhir' => 'Jam tangan Casio G-Shock tali karet hitam pada pergelangan tangan kiri.',
            'riwayat_medis' => 'Apendiktomi tahun 2021 di RSUD.',
            'tanggal_pencatatan' => '2026-10-11 10:00:00',
        ]);

        $am2 = DataAntemortem::create([
            'kode_antemortem' => 'AM-2026-0002',
            'laporan_kehilangan_id' => $laporan2->id,
            'penanggung_jawab_medis_id' => $petugasForensik2->id,
            'jenis_kelamin' => 'laki_laki',
            'golongan_darah' => 'B+',
            'tinggi_badan' => 168.00,
            'berat_badan' => 64.50,
            'warna_kulit' => 'Kuning Langsat',
            'ciri_khusus_fisik' => 'Tahi lalat hidup berdiameter 0.4 cm di bawah sudut bibir kiri.',
            'data_odontologi' => 'Diastema (renggang) antara gigi seri atas 11 dan 21.',
            'profil_dna' => 'D3S1358: 14,17; TH01: 6,8; D21S11: 30,30; FGA: 20,22; VWA: 14,17',
            'pakaian_terakhir' => 'Rompi jingga BPBD dengan bordir nama panggilan di dada.',
            'aksesoris_terakhir' => 'Cincin perak bertuliskan inisial DL di jari manis tangan kanan.',
            'riwayat_medis' => 'Tidak ada riwayat operasi besar.',
            'tanggal_pencatatan' => '2026-10-12 13:45:00',
        ]);

        // -------------------------------------------------------------
        // 5. DATA POSTMORTEM (OLAH OLEH PETUGAS FORENSIK)
        // -------------------------------------------------------------
        $pm1 = DataPostmortem::create([
            'kode_postmortem' => 'PM-2026-001',
            'jenazah_id' => $jenazah1->id,
            'penanggung_jawab_medis_id' => $petugasForensik1->id,
            'jenis_kelamin' => 'laki_laki',
            'golongan_darah' => 'O+',
            'tinggi_badan' => 172.00,
            'berat_badan' => 67.80,
            'warna_kulit' => 'Sawo Matang',
            'ciri_khusus_fisik' => 'Tato burung elang teridentifikasi jelas pada deltoid dextra. Sikatriks linear 6.2 cm pada regio iliaka dekstra (bekas operasi).',
            'data_odontologi' => 'Odontogram postmortem: Restorasi komposit pada oklusal elemen 47. Rotasi mesiolingual pada elemen 24.',
            'profil_dna' => 'D3S1358: 15,16; TH01: 7,9; D21S11: 29,31.2; FGA: 21,24; VWA: 16,18 (Match 100%)',
            'penyebab_kematian' => 'Asfiksia mekanik akibat tenggelam (drowning) disertai edema paru berat.',
            'perkiraan_waktu_kematian' => '2026-10-10 18:00:00',
            'catatan_autopsi' => 'Ditemukan pasir dan diatom pada saluran pernapasan dalam. Properti jam tangan G-Shock hitam masih menempel.',
            'tanggal_pemeriksaan' => '2026-10-12 14:00:00',
        ]);

        $pm2 = DataPostmortem::create([
            'kode_postmortem' => 'PM-2026-002',
            'jenazah_id' => $jenazah2->id,
            'penanggung_jawab_medis_id' => $petugasForensik2->id,
            'jenis_kelamin' => 'laki_laki',
            'golongan_darah' => 'B+',
            'tinggi_badan' => 167.50,
            'berat_badan' => 62.00,
            'warna_kulit' => 'Sulit ditentukan akibat dekomposisi',
            'ciri_khusus_fisik' => 'Jaringan lunak sebagian besar lisis, struktur tulang masih utuh.',
            'data_odontologi' => 'Ditemukan celah diastema 2.1 mm pada incisivus sentral rahang atas.',
            'profil_dna' => 'Dalam proses ekstraksi laboratorium DNA forensik.',
            'penyebab_kematian' => 'Trauma multipel pada tulang tengkorak dan toraks akibat tertimpa reruntuhan.',
            'perkiraan_waktu_kematian' => '2026-10-11 10:30:00',
            'catatan_autopsi' => 'Pengambilan sampel tulang femur untuk profil DNA sekunder.',
            'tanggal_pemeriksaan' => '2026-10-13 15:30:00',
        ]);

        // -------------------------------------------------------------
        // 6. KECOCOKAN IDENTIFIKASI (VERIFIKASI PETUGAS FORENSIK)
        // -------------------------------------------------------------
        $match1 = KecocokanIdentifikasi::create([
            'nomor_rekonsiliasi' => 'REK-DAVA-2026-001',
            'data_antemortem_id' => $am1->id,
            'data_postmortem_id' => $pm1->id,
            'penanggung_jawab_medis_id' => $petugasForensik1->id,
            'skor_kecocokan' => 98.75,
            'status_kecocokan' => 'teridentifikasi_terkonfirmasi',
            'metode_identifikasi' => 'Data Primer (Kecocokan Profil DNA 16 Lokus STR dan Odontogram Forensik)',
            'catatan_rekonsiliasi' => 'Sidang rekonsiliasi pleno DVI menyepakati bahwa Jenazah JN-PM-2026-001 secara ilmiah identik tak terbantahkan dengan korban hilang Rian Hidayat (AM-2026-0001).',
            'tanggal_rekonsiliasi' => '2026-10-14 16:30:00',
        ]);

        // -------------------------------------------------------------
        // 7. DOKUMEN PENDUKUNG (CHECK: num_nonnulls = 1)
        // -------------------------------------------------------------
        DokumenPendukung::create([
            'data_antemortem_id' => $am1->id,
            'data_postmortem_id' => null,
            'judul_dokumen' => 'Foto Wajah Korban Semasa Hidup',
            'jenis_dokumen' => 'foto_wajah_korban',
            'nomor_dokumen' => 'DOC-AM-001-FOTO',
            'file_path' => 'dokumen/antemortem/AM-2026-0001/foto_keluarga_terakhir.jpg',
            'file_extension' => 'jpg',
            'file_size_kb' => 2048.50,
            'keterangan' => 'Foto resolusi tinggi yang memperlihatkan senyuman dan struktur gigi anterior.',
            'diunggah_pada' => '2026-10-11 10:15:00',
        ]);

        DokumenPendukung::create([
            'data_antemortem_id' => null,
            'data_postmortem_id' => $pm1->id,
            'judul_dokumen' => 'Lembar Odontogram Pemeriksaan Kamar Jenazah',
            'jenis_dokumen' => 'odontogram',
            'nomor_dokumen' => 'ODONT-PM-2026-001',
            'file_path' => 'dokumen/postmortem/PM-2026-001/lembar_odontogram_postmortem.pdf',
            'file_extension' => 'pdf',
            'file_size_kb' => 1280.25,
            'keterangan' => 'Odontogram resmi ditandatangani oleh dokter gigi forensik pemeriksa.',
            'diunggah_pada' => '2026-10-12 16:30:00',
        ]);

        // -------------------------------------------------------------
        // 8. AUDIT LOG AWAL (UNTUK KONTROL PENUH & AUDIT ADMIN)
        // -------------------------------------------------------------
        AuditLog::create([
            'user_id' => $admin->id,
            'action' => 'SYSTEM_INIT',
            'module' => 'ADMIN',
            'description' => 'Sistem Informasi DAVA diinisialisasi dengan konfigurasi RBAC PostgreSQL 15.',
            'ip_address' => '127.0.0.1',
            'user_agent' => 'DAVA-System-Seeder/1.0',
            'properties' => ['roles' => ['admin', 'petugas_forensik', 'petugas_administrasi', 'keluarga_pelapor']],
            'created_at' => now()->subHours(6),
        ]);

        AuditLog::create([
            'user_id' => $petugasAdmin->id,
            'action' => 'CREATE_ANTEMORTEM',
            'module' => 'ANTEMORTEM',
            'description' => 'Petugas Administrasi Hendra Pratama mendaftarkan berkas AM-2026-0001 untuk pelapor Ahmad Fauzi.',
            'ip_address' => '192.168.1.10',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)',
            'properties' => ['kode_antemortem' => 'AM-2026-0001', 'nama_korban' => 'Rian Hidayat'],
            'created_at' => now()->subHours(4),
        ]);

        AuditLog::create([
            'user_id' => $petugasForensik1->id,
            'action' => 'CREATE_POSTMORTEM',
            'module' => 'POSTMORTEM',
            'description' => 'Dokter Forensik dr. Budi Santoso melakukan autopsi dan registrasi berkas PM-2026-001 (BAG-A-101).',
            'ip_address' => '192.168.1.25',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)',
            'properties' => ['kode_postmortem' => 'PM-2026-001', 'tinggi_badan' => 172.00],
            'created_at' => now()->subHours(3),
        ]);

        AuditLog::create([
            'user_id' => $petugasForensik1->id,
            'action' => 'VERIFY_MATCH',
            'module' => 'REKONSILIASI',
            'description' => 'Sidang Pleno DVI menetapkan status TERIDENTIFIKASI TERKONFIRMASI pada nomor rekonsiliasi REK-DAVA-2026-001.',
            'ip_address' => '192.168.1.25',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)',
            'properties' => ['nomor_rekonsiliasi' => 'REK-DAVA-2026-001', 'skor_kecocokan' => 98.75],
            'created_at' => now()->subHours(1),
        ]);
    }
}
