<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Barang extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode',
        'nama',
        'kategori_id',
        'satuan_id',
        'lokasi_id',
        'stok',
        'stok_minimum',
        'harga_satuan',
        'foto',
        'deskripsi',
    ];

    protected function casts(): array
    {
        return [
            'stok' => 'integer',
            'stok_minimum' => 'integer',
            'harga_satuan' => 'decimal:2',
        ];
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class);
    }

    public function satuan(): BelongsTo
    {
        return $this->belongsTo(Satuan::class);
    }

    public function lokasi(): BelongsTo
    {
        return $this->belongsTo(Lokasi::class);
    }

    public function barangMasuks(): HasMany
    {
        return $this->hasMany(BarangMasuk::class);
    }

    public function barangKeluars(): HasMany
    {
        return $this->hasMany(BarangKeluar::class);
    }

    public function kartuStoks(): HasMany
    {
        return $this->hasMany(KartuStok::class);
    }

    /**
     * Stok efektif = stok saat ini dikurangi barang keluar berstatus Menunggu.
     */
    public function getPendingKeluarAttribute(): int
    {
        if (array_key_exists('pending_keluar_sum', $this->attributes)) {
            return (int) ($this->attributes['pending_keluar_sum'] ?? 0);
        }

        return (int) $this->barangKeluars()->where('status', 'Menunggu')->sum('jumlah');
    }

    public function getSisaStokEfektifAttribute(): int
    {
        return max(0, $this->stok - $this->pending_keluar);
    }

    public function getIsMenipisAttribute(): bool
    {
        return $this->stok <= $this->stok_minimum;
    }

    public function getFotoUrlAttribute(): string
    {
        if ($this->foto && Storage::disk('public')->exists($this->foto)) {
            return asset('storage/' . $this->foto);
        }

        return asset('images/default-barang.svg');
    }
}
