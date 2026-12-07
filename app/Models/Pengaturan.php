<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Pengaturan extends Model
{
    protected $fillable = ['key', 'value', 'group'];

    public static function getValue(string $key, mixed $default = null): mixed
    {
        return Cache::remember("pengaturan_{$key}", 300, function () use ($key, $default) {
            $item = static::where('key', $key)->first();

            return $item ? $item->value : $default;
        });
    }

    public static function setValue(string $key, mixed $value, string $group = 'umum'): void
    {
        static::updateOrCreate(
            ['key' => $key],
            ['value' => $value, 'group' => $group]
        );
        Cache::forget("pengaturan_{$key}");
    }
}
