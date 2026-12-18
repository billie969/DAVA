<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use App\Models\AuditLog;

class AuditLogController extends Controller
{
    /**
     * Menampilkan riwayat rekam jejak aktivitas (Audit Log) eksklusif untuk ADMIN.
     */
    public function index(Request $request)
    {
        // Otorisasi ketat: Hanya ADMIN yang berhak melihat audit log
        if (!Gate::allows('view-audit-log')) {
            abort(403, 'Akses Ditolak: Modul Audit Log hanya dapat dibuka oleh peran Administrator.');
        }

        $query = AuditLog::with('user')->orderBy('created_at', 'desc');

        // Filter modul jika ada
        if ($request->filled('module')) {
            $query->where('module', $request->input('module'));
        }

        // Filter aksi jika ada
        if ($request->filled('action')) {
            $query->where('action', $request->input('action'));
        }

        // Filter pencarian
        if ($request->filled('q')) {
            $keyword = '%' . $request->input('q') . '%';
            $query->where(function ($q) use ($keyword) {
                $q->where('description', 'like', $keyword)
                  ->orWhere('ip_address', 'like', $keyword)
                  ->orWhereHas('user', function ($uq) use ($keyword) {
                      $uq->where('name', 'like', $keyword)
                        ->orWhere('email', 'like', $keyword);
                  });
            });
        }

        $logs = $query->paginate(20)->withQueryString();

        return view('admin.audit-log', compact('logs'));
    }
}
