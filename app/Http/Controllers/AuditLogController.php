<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuditLogController extends Controller
{
    public function index(Request $request): View
    {
        $query = AuditLog::query();

        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('user_name', 'like', "%{$search}%")
                    ->orWhere('modul', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%")
                    ->orWhere('ip_address', 'like', "%{$search}%");
            });
        }

        if ($aksi = $request->input('aksi')) {
            $query->where('aksi', $aksi);
        }

        if ($modul = $request->input('modul')) {
            $query->where('modul', $modul);
        }

        $allowedSorts = ['created_at', 'user_name', 'aksi', 'modul'];
        $sort = in_array($request->input('sort'), $allowedSorts, true) ? $request->input('sort') : 'created_at';
        $dir = $request->input('dir') === 'asc' ? 'asc' : 'desc';

        $logs = $query->orderBy($sort, $dir)->orderByDesc('id')->paginate(15)->withQueryString();
        $aksiList = AuditLog::select('aksi')->distinct()->orderBy('aksi')->pluck('aksi');
        $modulList = AuditLog::select('modul')->distinct()->orderBy('modul')->pluck('modul');

        return view('audit-log.index', compact('logs', 'aksiList', 'modulList'));
    }
}
