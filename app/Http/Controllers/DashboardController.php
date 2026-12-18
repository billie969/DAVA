<?php

namespace App\Http\Controllers;

use App\Models\LaporanKehilangan;
use App\Models\Jenazah;
use App\Models\KecocokanIdentifikasi;

class DashboardController extends Controller
{
    /**
     * Menampilkan dashboard utama Sistem Informasi DAVA.
     */
    public function index()
    {
        $totalLaporan = LaporanKehilangan::count();
        $totalJenazah = Jenazah::count();
        $totalTeridentifikasi = KecocokanIdentifikasi::where('status_kecocokan', 'teridentifikasi_terkonfirmasi')->count();
        $totalProses = KecocokanIdentifikasi::whereIn('status_kecocokan', ['kemungkinan_cocok', 'meragukan'])->count();

        return view('dashboard', compact(
            'totalLaporan',
            'totalJenazah',
            'totalTeridentifikasi',
            'totalProses'
        ));
    }
}
