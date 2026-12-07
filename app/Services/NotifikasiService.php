<?php

namespace App\Services;

use App\Models\Barang;
use App\Models\Notifikasi;
use App\Models\Pengaturan;
use App\Models\User;

class NotifikasiService
{
    public static function isEnabled(): bool
    {
        return Pengaturan::getValue('notifikasi_aktif', '1') === '1';
    }

    public static function notifyRoles(array $roles, string $judul, string $pesan, string $tipe = 'info', ?string $url = null): void
    {
        if (! self::isEnabled()) {
            return;
        }

        $users = User::whereIn('role', $roles)->where('status', 'Aktif')->get(['id']);
        foreach ($users as $user) {
            Notifikasi::create([
                'user_id' => $user->id,
                'judul' => $judul,
                'pesan' => $pesan,
                'tipe' => $tipe,
                'url' => $url,
            ]);
        }
    }

    public static function notifyUser(int $userId, string $judul, string $pesan, string $tipe = 'info', ?string $url = null): void
    {
        if (! self::isEnabled()) {
            return;
        }

        Notifikasi::create([
            'user_id' => $userId,
            'judul' => $judul,
            'pesan' => $pesan,
            'tipe' => $tipe,
            'url' => $url,
        ]);
    }

    public static function checkStokMenipis(Barang $barang): void
    {
        if (! self::isEnabled()) {
            return;
        }

        if ($barang->stok <= $barang->stok_minimum) {
            self::notifyRoles(
                ['Admin', 'Staf', 'Manager'],
                'Peringatan Stok Menipis',
                "Stok barang {$barang->nama} ({$barang->kode}) tersisa {$barang->stok} (minimum: {$barang->stok_minimum}).",
                'warning',
                route('stok.index', ['status' => 'menipis'])
            );
        }
    }
}
