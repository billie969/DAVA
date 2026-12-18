<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use App\Models\AuditLog;
use App\Models\User;
use App\Models\Jenazah;
use App\Models\DataPostmortem;
use App\Models\DokumenPendukung;

class PostmortemController extends Controller
{
    /**
     * Tampilkan formulir input Data Postmortem (Hasil Pemeriksaan Forensik).
     */
    public function create()
    {
        $doctors = User::whereIn('role', ['petugas_forensik', 'admin'])->get();

        return view('postmortem.create', compact('doctors'));
    }

    /**
     * Simpan data temuan jenazah dan berkas postmortem forensik turunan.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            // Validasi Jenazah
            'nomor_jenazah'             => 'required|string|max:50|unique:jenazah,nomor_jenazah',
            'lokasi_penemuan'           => 'required|string',
            'waktu_penemuan'            => 'required|date',
            'kondisi_jenazah'           => 'required|in:utuh,rusak_ringan,dekomposisi_lanjut,terbakar,kerangka,bagian_tubuh',
            'jenis_kelamin_dugaan'      => 'required|in:laki_laki,perempuan,tidak_dapat_ditentukan',
            'status_jenazah'            => 'required|in:belum_teridentifikasi,teridentifikasi,diserahkan_keluarga',
            'kantong_jenazah_kode'      => 'required|string|max:50',
            'petugas_evakuasi'          => 'nullable|string|max:255',

            // Validasi Data Postmortem Forensik
            'kode_postmortem'           => 'required|string|max:50|unique:data_postmortem,kode_postmortem',
            'penanggung_jawab_medis_id' => [
                'required',
                Rule::exists('users', 'id')->whereIn('role', [User::ROLE_PETUGAS_FORENSIK, User::ROLE_ADMIN]),
            ],
            'jenis_kelamin'             => 'required|in:laki_laki,perempuan,tidak_dapat_ditentukan',
            'golongan_darah'            => 'nullable|in:A+,A-,B+,B-,AB+,AB-,O+,O-',
            'tinggi_badan'              => 'required|numeric|between:30.00,250.00', // DECIMAL(5,2)
            'berat_badan'               => 'nullable|numeric|between:2.00,300.00',  // DECIMAL(5,2)
            'perkiraan_waktu_kematian'  => 'nullable|date',
            'penyebab_kematian'         => 'nullable|string',
            'data_odontologi'           => 'nullable|string',
            'profil_dna'                => 'nullable|string',
            'catatan_autopsi'           => 'nullable|string',
            'tanggal_pemeriksaan'       => 'required|date',

            // Ciri Khusus Dinamis dari Alpine.js
            'ciri_khusus_fisik'         => 'nullable|string',

            // Berkas Dokumen Pendukung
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
            'dokumen.*.berkas'          => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:10240',
        ], [
            'nomor_jenazah.required'             => 'Nomor / label jenazah wajib diisi.',
            'nomor_jenazah.unique'               => 'Nomor jenazah sudah terdaftar. Silakan muat ulang halaman untuk membuat nomor baru.',
            'lokasi_penemuan.required'           => 'Lokasi penemuan jenazah wajib dicantumkan.',
            'waktu_penemuan.required'            => 'Waktu penemuan di lapangan wajib diisi.',
            'kantong_jenazah_kode.required'      => 'Kode label kantong jenazah wajib diisi.',
            'kode_postmortem.unique'             => 'Kode postmortem sudah terdaftar.',
            'penanggung_jawab_medis_id.required' => 'Pilih dokter spesialis forensik pemeriksa.',
            'penanggung_jawab_medis_id.exists'   => 'Dokter penanggung jawab medis tidak valid.',
            'tinggi_badan.required'              => 'Tinggi/panjang jenazah wajib diisi (dalam cm).',
            'tinggi_badan.numeric'               => 'Tinggi/panjang jenazah harus berupa angka desimal valid.',
            'berat_badan.numeric'                => 'Berat badan jenazah harus berupa angka desimal valid.',
            'dokumen.*.judul_dokumen.required_with' => 'Judul dokumen wajib diisi jika melampirkan berkas.',
            'dokumen.*.berkas.mimes'             => 'Berkas dokumen harus berformat JPG, PNG, atau PDF.',
            'dokumen.*.berkas.max'               => 'Ukuran berkas dokumen maksimal 10MB.',
        ]);

        DB::beginTransaction();
        try {
            // 1. Simpan Data Entitas Jenazah
            $jenazah = Jenazah::create([
                'nomor_jenazah'        => $validated['nomor_jenazah'],
                'lokasi_penemuan'      => $validated['lokasi_penemuan'],
                'waktu_penemuan'       => $validated['waktu_penemuan'],
                'kondisi_jenazah'      => $validated['kondisi_jenazah'],
                'jenis_kelamin_dugaan' => $validated['jenis_kelamin_dugaan'],
                'status_jenazah'       => $validated['status_jenazah'],
                'kantong_jenazah_kode' => $validated['kantong_jenazah_kode'],
                'petugas_evakuasi'     => $validated['petugas_evakuasi'] ?? null,
            ]);

            // 2. Simpan Data Postmortem Turunan (CASCADE) dengan PJ Medis (RESTRICT)
            $postmortem = DataPostmortem::create([
                'kode_postmortem'           => $validated['kode_postmortem'],
                'jenazah_id'                => $jenazah->id,
                'penanggung_jawab_medis_id' => $validated['penanggung_jawab_medis_id'],
                'jenis_kelamin'             => $validated['jenis_kelamin'],
                'golongan_darah'            => $validated['golongan_darah'] ?? null,
                'tinggi_badan'              => $validated['tinggi_badan'],
                'berat_badan'               => $validated['berat_badan'] ?? null,
                'ciri_khusus_fisik'         => $validated['ciri_khusus_fisik'] ?? null,
                'data_odontologi'           => $validated['data_odontologi'] ?? null,
                'profil_dna'                => $validated['profil_dna'] ?? null,
                'penyebab_kematian'         => $validated['penyebab_kematian'] ?? null,
                'perkiraan_waktu_kematian'  => $validated['perkiraan_waktu_kematian'] ?? null,
                'catatan_autopsi'           => $validated['catatan_autopsi'] ?? null,
                'tanggal_pemeriksaan'       => $validated['tanggal_pemeriksaan'],
            ]);

            // 3. Simpan Dokumen Pendukung Postmortem (CHECK constraint num_nonnulls = 1)
            $dokumenInput = $request->input('dokumen', []);
            if (is_array($dokumenInput)) {
                foreach ($dokumenInput as $key => $docData) {
                    if ($request->hasFile("dokumen.{$key}.berkas")) {
                        $file = $request->file("dokumen.{$key}.berkas");
                        $ext = strtolower($file->getClientOriginalExtension());
                        $fileSize = round($file->getSize() / 1024, 2);
                        $filePath = $file->store('uploads/postmortem', 'public');
                        $judul = !empty($docData['judul_dokumen'])
                            ? $docData['judul_dokumen']
                            : pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);

                        DokumenPendukung::create([
                            'data_antemortem_id' => null, // Mutex: num_nonnulls(data_antemortem_id, data_postmortem_id) = 1
                            'data_postmortem_id' => $postmortem->id,
                            'judul_dokumen'      => $judul,
                            'jenis_dokumen'      => $docData['jenis_dokumen'] ?? 'foto_jenazah',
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
                action: 'CREATE_POSTMORTEM',
                module: 'POSTMORTEM',
                description: "Dokter Forensik " . auth()->user()->name . " melakukan pemeriksaan autopsi dan registrasi berkas [{$postmortem->kode_postmortem}] untuk Jenazah [{$jenazah->nomor_jenazah}].",
                properties: [
                    'kode_postmortem' => $postmortem->kode_postmortem,
                    'nomor_jenazah'   => $jenazah->nomor_jenazah,
                    'tinggi_badan'    => $postmortem->tinggi_badan,
                ]
            );

            DB::commit();

            return redirect()->route('postmortem.create')
                ->with('success', "Berkas Postmortem [{$postmortem->kode_postmortem}] untuk Jenazah [{$jenazah->nomor_jenazah}] berhasil disimpan!");
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->withInput()->with('error', 'Terjadi kesalahan sistem saat menyimpan data postmortem: ' . $e->getMessage());
        }
    }
}
