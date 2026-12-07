<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lokasi extends Model
{
    use HasFactory;

    protected $fillable = ['kode', 'nama_gudang', 'rak', 'kapasitas', 'keterangan'];

    public function barangs(): HasMany
    {
        return $this->hasMany(Barang::class);
    }

    public function stockOpnames(): HasMany
    {
        return $this->hasMany(StockOpname::class);
    }

    public function getTerpakaiAttribute(): int
    {
        return (int) ($this->barangs_sum_stok ?? $this->barangs()->sum('stok'));
    }

    public function getPersentaseTerpakaiAttribute(): float
    {
        if ($this->kapasitas <= 0) {
            return 0;
        }

        return min(100, round(($this->terpakai / $this->kapasitas) * 100, 1));
    }
}
