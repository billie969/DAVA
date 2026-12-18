<?php

namespace App\Http\Controllers;

use App\Models\KecocokanIdentifikasi;

class RekonsiliasiController extends Controller
{
    /**
     * Tampilkan tabel matriks rekonsiliasi kecocokan identifikasi DVI.
     */
    public function index()
    {
        $matches = KecocokanIdentifikasi::with([
            'dataAntemortem.laporanKehilangan',
            'dataPostmortem.jenazah',
            'penanggungJawabMedis',
        ])->latest('tanggal_rekonsiliasi')->get();

        $formattedMatches = $matches->map(function (KecocokanIdentifikasi $match) {
            $am = $match->dataAntemortem;
            $pm = $match->dataPostmortem;
            $laporan = $am?->laporanKehilangan;
            $jenazah = $pm?->jenazah;
            $dokter = $match->penanggungJawabMedis;

            return [
                'id' => $match->id,
                'nomor_rekonsiliasi' => $match->nomor_rekonsiliasi,
                'tanggal_rekonsiliasi' => $match->tanggal_rekonsiliasi?->format('d M Y H:i') ?? '-',
                'nama_korban' => $laporan?->nama_korban_hilang ?? '-',
                'kode_antemortem' => $am?->kode_antemortem ?? '-',
                'am_tinggi' => $am?->tinggi_badan ?? '-',
                'am_goldar' => $am?->golongan_darah ?? '-',
                'am_ciri' => $this->formatCiriKhusus($am?->ciri_khusus_fisik),
                'am_odontologi' => $am?->data_odontologi ?? '-',
                'am_dna' => $am?->profil_dna ?? '-',
                'nomor_jenazah' => trim(($jenazah?->nomor_jenazah ?? '-') . ($jenazah?->kantong_jenazah_kode ? " ({$jenazah->kantong_jenazah_kode})" : '')),
                'kode_postmortem' => $pm?->kode_postmortem ?? '-',
                'pm_tinggi' => $pm?->tinggi_badan ?? '-',
                'pm_goldar' => $pm?->golongan_darah ?? '-',
                'pm_ciri' => $this->formatCiriKhusus($pm?->ciri_khusus_fisik),
                'pm_odontologi' => $pm?->data_odontologi ?? '-',
                'pm_dna' => $pm?->profil_dna ?? '-',
                'skor_kecocokan' => (float) $match->skor_kecocokan,
                'status_kecocokan' => $match->status_kecocokan,
                'metode_identifikasi' => $match->metode_identifikasi,
                'catatan_rekonsiliasi' => $match->catatan_rekonsiliasi ?? '-',
                'dokter_nama' => $dokter?->name ?? '-',
                'dokter_spesialisasi' => $dokter?->spesialisasi ?? '-',
            ];
        })->values();

        return view('rekonsiliasi.index', compact('matches', 'formattedMatches'));
    }

    /**
     * Format string JSON ciri khusus menjadi teks ringkas yang mudah dibaca.
     */
    private function formatCiriKhusus(?string $value): string
    {
        if (empty($value)) {
            return '-';
        }

        $decoded = json_decode($value, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
            $parts = collect($decoded)->map(function ($item) {
                if (!is_array($item)) {
                    return (string) $item;
                }
                $label = trim(($item['kategori'] ?? '') . (!empty($item['lokasi']) ? " ({$item['lokasi']})" : ''));
                $desc = trim((string) ($item['deskripsi'] ?? ''));

                return trim($label . ($label && $desc ? ': ' : '') . $desc);
            })->filter()->values();

            return $parts->isNotEmpty() ? $parts->implode('; ') : '-';
        }

        return $value;
    }
}
