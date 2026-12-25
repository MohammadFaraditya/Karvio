<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Model HargaBbm - Menyimpan master data harga per liter BBM beserta tanggal berlakunya.
 */
class HargaBbm extends Model
{
    use HasFactory, HasUuids;

    /**
     * Nama tabel database
     *
     * @var string
     */
    protected $table = 'harga_bbm';

    /**
     * Kolom yang dapat diisi secara massal
     *
     * @var array<string>
     */
    protected $fillable = [
        'jenis_bbm',
        'harga_per_liter',
        'tanggal_berlaku',
    ];

    /**
     * Tipe data kolom yang di-cast otomatis
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'harga_per_liter' => 'decimal:2',
            'tanggal_berlaku' => 'date',
        ];
    }

    /**
     * Relasi ke transaksi pengisian BBM
     * One-to-Many: Satu master harga BBM dapat digunakan di banyak transaksi pengisian BBM
     */
    public function pengisianBbm(): HasMany
    {
        return $this->hasMany(PengisianBbm::class, 'harga_bbm_id');
    }
}
