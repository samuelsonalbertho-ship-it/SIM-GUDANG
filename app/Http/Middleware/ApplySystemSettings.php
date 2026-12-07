<?php

namespace App\Http\Middleware;

use App\Models\Pengaturan;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Response;

class ApplySystemSettings
{
    public function handle(Request $request, Closure $next): Response
    {
        try {
            if (Schema::hasTable('pengaturans')) {
                $timezone = Pengaturan::getValue('zona_waktu', 'Asia/Jakarta');
                if ($timezone && in_array($timezone, timezone_identifiers_list(), true)) {
                    config(['app.timezone' => $timezone]);
                    date_default_timezone_set($timezone);
                }

                $timeout = (int) Pengaturan::getValue('session_timeout', 120);
                if ($timeout >= 5) {
                    config(['session.lifetime' => $timeout]);
                }
            }
        } catch (\Throwable) {
            // Abaikan jika database belum dimigrasi
        }

        return $next($request);
    }
}
