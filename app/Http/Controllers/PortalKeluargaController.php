<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\LaporanKehilangan;
use App\Models\AuditLog;

class PortalKeluargaController extends Controller
{
    /**
     * Menampilkan dashboard mandiri keluarga pelapor (Self-Monitoring DVI).
     * Menerapkan pembatasan data: Hanya laporan yang diajukan oleh akun pelapor yang login!
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        // Mengambil hanya laporan milik user yang sedang aktif
        $query = LaporanKehilangan::with([
            'dataAntemortem.dokumenPendukung',
            'dataAntemortem.kecocokanIdentifikasi'
        ])
        ->where('pelapor_id', $user->id);

        if ($request->filled('search')) {
            $search = trim($request->string('search'));
            $query->where(function ($q) use ($search) {
                $q->where('nomor_laporan', 'like', "%{$search}%")
                    ->orWhere('nama_korban_hilang', 'like', "%{$search}%")
                    ->orWhere('nama_pelapor', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status') && in_array($request->status, [
            'menunggu_verifikasi',
            'diproses',
            'teridentifikasi',
            'ditutup',
        ], true)) {
            $query->where('status_laporan', $request->status);
        }

        $myReports = $query->latest()->paginate(10)->withQueryString();

        return view('portal-keluarga.index', compact('myReports'));
    }

    public function create()
    {
        $nomorLaporan = $this->generateNomorLaporan();

        return view('portal-keluarga.create', compact('nomorLaporan'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_pelapor' => ['required', 'string', 'max:255'],
            'hubungan_pelapor' => ['required', 'string', 'max:50'],
            'kontak_pelapor' => ['required', 'string', 'max:30'],
            'nama_korban_hilang' => ['required', 'string', 'max:255'],
            'tempat_terakhir_dilihat' => ['required', 'string', 'max:255'],
            'tanggal_terakhir_dilihat' => ['required', 'date'],
            'catatan_pelaporan' => ['nullable', 'string'],
        ], [
            'nama_pelapor.required' => 'Nama lengkap pelapor wajib diisi.',
            'hubungan_pelapor.required' => 'Hubungan dengan korban wajib dipilih.',
            'kontak_pelapor.required' => 'Nomor kontak pelapor wajib diisi.',
            'nama_korban_hilang.required' => 'Nama korban yang hilang wajib diisi.',
            'tempat_terakhir_dilihat.required' => 'Lokasi terakhir melihat korban wajib diisi.',
            'tanggal_terakhir_dilihat.required' => 'Tanggal dan waktu terakhir melihat korban wajib diisi.',
        ]);

        DB::beginTransaction();

        try {
            $laporan = LaporanKehilangan::create([
                'nomor_laporan' => $this->generateNomorLaporan(),
                'pelapor_id' => $request->user()->id,
                'nama_pelapor' => $validated['nama_pelapor'],
                'hubungan_pelapor' => $validated['hubungan_pelapor'],
                'kontak_pelapor' => $validated['kontak_pelapor'],
                'nama_korban_hilang' => $validated['nama_korban_hilang'],
                'tempat_terakhir_dilihat' => $validated['tempat_terakhir_dilihat'],
                'tanggal_terakhir_dilihat' => $validated['tanggal_terakhir_dilihat'],
                'status_laporan' => 'menunggu_verifikasi',
                'catatan_pelaporan' => $validated['catatan_pelaporan'] ?? null,
            ]);

            AuditLog::record(
                action: 'CREATE_LAPORAN_KEHILANGAN',
                module: 'PORTAL_KELUARGA',
                description: "Keluarga {$laporan->nama_pelapor} mengajukan laporan kehilangan untuk {$laporan->nama_korban_hilang}.",
                properties: [
                    'nomor_laporan' => $laporan->nomor_laporan,
                    'pelapor_id' => $laporan->pelapor_id,
                ]
            );

            DB::commit();

            return redirect()->route('portal-keluarga.index')
                ->with('success', "Laporan {$laporan->nomor_laporan} berhasil dikirim.");
        } catch (\Throwable $e) {
            DB::rollBack();

            return back()->withInput()
                ->with('error', 'Laporan gagal disimpan. Silakan coba kembali.');
        }
    }

    /**
     * Menampilkan detail pemantauan laporan mandiri.
     */
    public function show($id)
    {
        $laporan = LaporanKehilangan::with([
            'dataAntemortem.dokumenPendukung',
            'dataAntemortem.kecocokanIdentifikasi.penanggungJawabMedis'
        ])->findOrFail($id);

        // Otorisasi Policy: Hanya keluarga pemilik laporan atau admin
        $this->authorize('view', $laporan);

        return view('portal-keluarga.show', compact('laporan'));
    }

    private function generateNomorLaporan(): string
    {
        do {
            $nomor = 'LP-' . now()->format('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));
        } while (LaporanKehilangan::where('nomor_laporan', $nomor)->exists());

        return $nomor;
    }
}
