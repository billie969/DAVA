<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use App\Models\AuditLog;
use App\Models\User;
use App\Models\LaporanKehilangan;
use App\Models\DataAntemortem;
use App\Models\DokumenPendukung;

class AntemortemController extends Controller
{
    /**
     * Tampilkan formulir input Data Antemortem (Laporan Kehilangan).
     */
    public function create()
    {
        $doctors = User::whereIn('role', ['petugas_forensik', 'admin'])->get();

        return view('antemortem.create', compact('doctors'));
    }

    /**
     * Simpan data laporan kehilangan dan data antemortem turunan.
     */
    public function store(Request $request)
    {
        // Validasi input server-side dengan pesan bahasa Indonesia
        $validated = $request->validate([
            // Validasi Laporan Kehilangan
            'nomor_laporan'             => 'required|string|max:50|unique:laporan_kehilangan,nomor_laporan',
            'nama_pelapor'              => 'required|string|max:255',
            'hubungan_pelapor'          => 'required|string|max:50',
            'kontak_pelapor'            => 'required|string|max:30',
            'nama_korban_hilang'        => 'required|string|max:255',
            'tempat_terakhir_dilihat'   => 'required|string|max:255',
            'tanggal_terakhir_dilihat'  => 'required|date',
            'catatan_pelaporan'         => 'nullable|string',

            // Validasi Data Antemortem
            'kode_antemortem'           => 'required|string|max:50|unique:data_antemortem,kode_antemortem',
            'penanggung_jawab_medis_id' => [
                'required',
                Rule::exists('users', 'id')->whereIn('role', [User::ROLE_PETUGAS_FORENSIK, User::ROLE_ADMIN]),
            ],
            'jenis_kelamin'             => 'required|in:laki_laki,perempuan',
            'golongan_darah'            => 'nullable|in:A+,A-,B+,B-,AB+,AB-,O+,O-',
            'tinggi_badan'              => 'required|numeric|between:30.00,250.00', // DECIMAL(5,2)
            'berat_badan'               => 'nullable|numeric|between:2.00,300.00',  // DECIMAL(5,2)
            'warna_kulit'               => 'nullable|string|max:50',
            'pakaian_terakhir'          => 'nullable|string',
            'data_odontologi'           => 'nullable|string',
            'profil_dna'                => 'nullable|string',
            'tanggal_pencatatan'        => 'required|date',

            // Validasi Ciri Khusus Dinamis dari Alpine.js
            'ciri_khusus_fisik'         => 'nullable|string',

            // Validasi Berkas Dokumen Pendukung
            'dokumen'                   => 'nullable|array',
            'dokumen.*.jenis_dokumen'   => [
                'nullable',
                Rule::in([
                    'foto_wajah_korban', 'foto_ciri_khusus', 'foto_jenazah',
                    'rontgen_gigi', 'odontogram', 'rekam_medis',
                    'hasil_uji_dna', 'sidik_jari', 'identitas_resmi', 'lainnya',
                ]),
            ],
            'dokumen.*.judul_dokumen'   => 'required_with:dokumen.*.berkas|nullable|string|max:255',
            'dokumen.*.berkas'          => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:10240', // Maks 10MB
        ], [
            'nomor_laporan.required'             => 'Nomor laporan wajib diisi.',
            'nomor_laporan.unique'               => 'Nomor laporan sudah terdaftar. Silakan muat ulang halaman untuk membuat nomor baru.',
            'nama_pelapor.required'              => 'Nama lengkap pelapor wajib diisi.',
            'hubungan_pelapor.required'          => 'Pilih hubungan pelapor dengan korban.',
            'kontak_pelapor.required'            => 'Nomor telepon/kontak pelapor wajib diisi.',
            'nama_korban_hilang.required'        => 'Nama korban hilang wajib diisi.',
            'tempat_terakhir_dilihat.required'   => 'Tempat terakhir dilihat wajib diisi.',
            'tanggal_terakhir_dilihat.required'  => 'Tanggal & waktu terakhir dilihat wajib diisi.',
            'kode_antemortem.unique'             => 'Kode antemortem sudah terdaftar.',
            'penanggung_jawab_medis_id.required' => 'Pilih dokter penanggung jawab medis.',
            'penanggung_jawab_medis_id.exists'   => 'Penanggung jawab medis tidak valid.',
            'tinggi_badan.required'              => 'Tinggi badan korban wajib diisi (dalam cm).',
            'tinggi_badan.numeric'               => 'Tinggi badan harus berupa angka desimal valid.',
            'berat_badan.numeric'                => 'Berat badan harus berupa angka desimal valid.',
            'dokumen.*.judul_dokumen.required_with' => 'Judul dokumen wajib diisi jika melampirkan berkas.',
            'dokumen.*.berkas.mimes'             => 'Berkas dokumen harus berformat JPG, PNG, atau PDF.',
            'dokumen.*.berkas.max'               => 'Ukuran berkas dokumen maksimal 10MB.',
        ]);

        $currentUser = $request->user();
        $pelaporId = $currentUser instanceof User && $currentUser->isKeluargaPelapor()
            ? $currentUser->getKey()
            : null;

        DB::beginTransaction();
        try {
            // 1. Simpan Laporan Kehilangan (Pelaporan)
            // pelapor_id hanya diisi jika user login adalah keluarga_pelapor (SET NULL)
            $laporan = LaporanKehilangan::create([
                'nomor_laporan'            => $validated['nomor_laporan'],
                'pelapor_id'               => $pelaporId,
                'nama_pelapor'             => $validated['nama_pelapor'],
                'hubungan_pelapor'         => $validated['hubungan_pelapor'],
                'kontak_pelapor'           => $validated['kontak_pelapor'],
                'nama_korban_hilang'       => $validated['nama_korban_hilang'],
                'tempat_terakhir_dilihat'  => $validated['tempat_terakhir_dilihat'],
                'tanggal_terakhir_dilihat' => $validated['tanggal_terakhir_dilihat'],
                'status_laporan'           => 'diproses',
                'catatan_pelaporan'        => $validated['catatan_pelaporan'] ?? null,
            ]);

            // 2. Simpan Data Antemortem Turunan (CASCADE) dengan PJ Medis (RESTRICT)
            $antemortem = DataAntemortem::create([
                'kode_antemortem'           => $validated['kode_antemortem'],
                'laporan_kehilangan_id'     => $laporan->id,
                'penanggung_jawab_medis_id' => $validated['penanggung_jawab_medis_id'],
                'jenis_kelamin'             => $validated['jenis_kelamin'],
                'golongan_darah'            => $validated['golongan_darah'] ?? null,
                'tinggi_badan'              => $validated['tinggi_badan'],
                'berat_badan'               => $validated['berat_badan'] ?? null,
                'warna_kulit'               => $validated['warna_kulit'] ?? null,
                'ciri_khusus_fisik'         => $validated['ciri_khusus_fisik'] ?? null,
                'data_odontologi'           => $validated['data_odontologi'] ?? null,
                'profil_dna'                => $validated['profil_dna'] ?? null,
                'pakaian_terakhir'          => $validated['pakaian_terakhir'] ?? null,
                'tanggal_pencatatan'        => $validated['tanggal_pencatatan'],
            ]);

            // 3. Simpan Dokumen Pendukung (CHECK constraint num_nonnulls = 1)
            $dokumenInput = $request->input('dokumen', []);
            if (is_array($dokumenInput)) {
                foreach ($dokumenInput as $key => $docData) {
                    if ($request->hasFile("dokumen.{$key}.berkas")) {
                        $file = $request->file("dokumen.{$key}.berkas");
                        $ext = strtolower($file->getClientOriginalExtension());
                        $fileSize = round($file->getSize() / 1024, 2);
                        $filePath = $file->store('uploads/antemortem', 'public');
                        $judul = !empty($docData['judul_dokumen'])
                            ? $docData['judul_dokumen']
                            : pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);

                        DokumenPendukung::create([
                            'data_antemortem_id' => $antemortem->id,
                            'data_postmortem_id' => null, // Mutex: num_nonnulls(data_antemortem_id, data_postmortem_id) = 1
                            'judul_dokumen'      => $judul,
                            'jenis_dokumen'      => $docData['jenis_dokumen'] ?? 'lainnya',
                            'file_path'          => $filePath,
                            'file_extension'     => $ext,
                            'file_size_kb'       => $fileSize,
                            'diunggah_pada'      => now(),
                        ]);
                    }
                }
            }

            // Catat aktivitas ke Audit Log
            AuditLog::record(
                action: 'CREATE_ANTEMORTEM',
                module: 'ANTEMORTEM',
                description: "Petugas " . auth()->user()->name . " mendaftarkan berkas Antemortem [{$antemortem->kode_antemortem}] untuk korban {$laporan->nama_korban_hilang}.",
                properties: [
                    'kode_antemortem' => $antemortem->kode_antemortem,
                    'nomor_laporan'   => $laporan->nomor_laporan,
                    'tinggi_badan'    => $antemortem->tinggi_badan,
                ]
            );

            DB::commit();

            return redirect()->route('antemortem.create')
                ->with('success', "Berkas Antemortem [{$antemortem->kode_antemortem}] dan Laporan [{$laporan->nomor_laporan}] berhasil disimpan ke dalam sistem!");
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->withInput()->with('error', 'Terjadi kesalahan sistem saat menyimpan data: ' . $e->getMessage());
        }
    }
}
