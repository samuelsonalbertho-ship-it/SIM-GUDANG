<?php

namespace App\Http\Controllers;

use App\Models\Pengaturan;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PengaturanController extends Controller
{
    public function index(Request $request): View
    {
        $tab = $request->input('tab', 'umum');
        if (! in_array($tab, ['umum', 'stok', 'keamanan', 'backup'], true)) {
            $tab = 'umum';
        }

        $settings = [
            'nama_perusahaan' => Pengaturan::getValue('nama_perusahaan', 'PT Nusantara Logistik Gudang'),
            'alamat_perusahaan' => Pengaturan::getValue('alamat_perusahaan', ''),
            'telepon_perusahaan' => Pengaturan::getValue('telepon_perusahaan', ''),
            'zona_waktu' => Pengaturan::getValue('zona_waktu', 'Asia/Jakarta'),
            'format_tanggal' => Pengaturan::getValue('format_tanggal', 'd/m/Y'),
            'stok_minimum_default' => Pengaturan::getValue('stok_minimum_default', '10'),
            'notifikasi_aktif' => Pengaturan::getValue('notifikasi_aktif', '1'),
            'session_timeout' => Pengaturan::getValue('session_timeout', '120'),
        ];

        return view('pengaturan.index', compact('tab', 'settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $tab = $request->input('tab', 'umum');

        if ($tab === 'umum') {
            $validated = $request->validate([
                'nama_perusahaan' => ['required', 'string', 'max:255'],
                'alamat_perusahaan' => ['nullable', 'string', 'max:1000'],
                'telepon_perusahaan' => ['nullable', 'string', 'max:50'],
                'zona_waktu' => ['required', 'timezone'],
                'format_tanggal' => ['required', 'in:d/m/Y,Y-m-d,d-m-Y'],
            ]);

            foreach ($validated as $key => $val) {
                Pengaturan::setValue($key, $val, 'umum');
            }
        } elseif ($tab === 'stok') {
            $validated = $request->validate([
                'stok_minimum_default' => ['required', 'integer', 'min:0'],
            ]);

            Pengaturan::setValue('stok_minimum_default', (string) $validated['stok_minimum_default'], 'stok');
            Pengaturan::setValue('notifikasi_aktif', $request->boolean('notifikasi_aktif') ? '1' : '0', 'stok');
        } elseif ($tab === 'keamanan') {
            $validated = $request->validate([
                'session_timeout' => ['required', 'integer', 'min:5', 'max:1440'],
            ]);

            Pengaturan::setValue('session_timeout', (string) $validated['session_timeout'], 'keamanan');
        }

        AuditLogService::log('Setting', 'Pengaturan Sistem', "Memperbarui pengaturan sistem tab {$tab}.");

        return redirect()->route('pengaturan.index', ['tab' => $tab])
            ->with('success', 'Pengaturan sistem berhasil disimpan.');
    }

    public function backup(): StreamedResponse
    {
        AuditLogService::log('Setting', 'Pengaturan Sistem', 'Mengunduh backup database SIM Gudang.');

        $filename = 'backup-sim-gudang-' . date('Ymd-His') . '.json';

        return response()->streamDownload(function () {
            $tables = [
                'users',
                'kategoris',
                'satuans',
                'suppliers',
                'lokasis',
                'barangs',
                'barang_masuks',
                'barang_keluars',
                'stock_opnames',
                'stock_opname_details',
                'kartu_stoks',
                'notifikasis',
                'pengaturans',
            ];

            $payload = [
                'generated_at' => now()->toIso8601String(),
                'app' => 'SIM Gudang',
                'database_driver' => DB::getDriverName(),
                'tables' => [],
            ];

            foreach ($tables as $table) {
                $payload['tables'][$table] = DB::table($table)->get();
            }

            echo json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        }, $filename, [
            'Content-Type' => 'application/json',
        ]);
    }
}
