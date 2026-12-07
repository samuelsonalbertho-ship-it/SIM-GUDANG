<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class CodeGeneratorService
{
    /**
     * Generate atomic unique code for master data (e.g. BRG-001, KTG-001).
     */
    public static function generateMasterCode(string $table, string $column, string $prefix, int $pad = 3): string
    {
        $generate = function () use ($table, $column, $prefix, $pad): string {
            $latest = DB::table($table)
                ->where($column, 'like', $prefix . '-%')
                ->orderByDesc('id')
                ->lockForUpdate()
                ->value($column);

            $nextNumber = 1;
            if ($latest) {
                $parts = explode('-', $latest);
                $lastNum = (int) end($parts);
                $nextNumber = $lastNum + 1;
            }

            do {
                $code = $prefix . '-' . str_pad((string) $nextNumber, $pad, '0', STR_PAD_LEFT);
                $exists = DB::table($table)->where($column, $code)->exists();
                if ($exists) {
                    $nextNumber++;
                }
            } while ($exists);

            return $code;
        };

        return DB::transactionLevel() > 0 ? $generate() : DB::transaction($generate);
    }

    /**
     * Generate atomic unique yearly transaction code (e.g. BM-2026-001, BK-2026-001, SO-2026-001).
     */
    public static function generateTransactionCode(string $table, string $column, string $prefix, ?int $year = null, int $pad = 3): string
    {
        $year = $year ?? (int) date('Y');
        $fullPrefix = "{$prefix}-{$year}";

        $generate = function () use ($table, $column, $fullPrefix, $pad): string {
            $latest = DB::table($table)
                ->where($column, 'like', $fullPrefix . '-%')
                ->orderByDesc('id')
                ->lockForUpdate()
                ->value($column);

            $nextNumber = 1;
            if ($latest) {
                $parts = explode('-', $latest);
                $lastNum = (int) end($parts);
                $nextNumber = $lastNum + 1;
            }

            do {
                $code = $fullPrefix . '-' . str_pad((string) $nextNumber, $pad, '0', STR_PAD_LEFT);
                $exists = DB::table($table)->where($column, $code)->exists();
                if ($exists) {
                    $nextNumber++;
                }
            } while ($exists);

            return $code;
        };

        return DB::transactionLevel() > 0 ? $generate() : DB::transaction($generate);
    }
}
