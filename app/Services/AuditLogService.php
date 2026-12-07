<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;

class AuditLogService
{
    public static function log(
        string $aksi,
        string $modul,
        string $deskripsi,
        mixed $recordId = null,
        ?array $dataLama = null,
        ?array $dataBaru = null
    ): void {
        $user = Auth::user();
        $request = request();

        AuditLog::create([
            'user_id' => $user?->id,
            'user_name' => $user?->name ?? 'Sistem',
            'aksi' => $aksi,
            'modul' => $modul,
            'record_id' => $recordId !== null ? (string) $recordId : null,
            'deskripsi' => $deskripsi,
            'data_lama' => $dataLama,
            'data_baru' => $dataBaru,
            'ip_address' => $request?->ip(),
            'user_agent' => $request?->userAgent(),
        ]);
    }
}
