<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Model PengisianBbm - Menyimpan riwayat transaksi pengisian bahan bakar kendaraan.
 */
class PengisianBbm extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    /**
     * Nama tabel database
     *
     * @var string
     */
    protected $table = 'pengisian_bbm';

    /**
     * Kolom yang dapat diisi secara massal
     *
     * @var array<string>
     */
    protected $fillable = [
        'kendaraan_id',
        'harga_bbm_id',
        'tanggal',
        'total_harga',
        'liter',
        'odometer',
        'km_per_liter',
    ];

    /**
     * Tipe data kolom yang di-cast otomatis
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal'      => 'date',
            'total_harga'  => 'decimal:2',
            'liter'        => 'decimal:2',
            'km_per_liter' => 'decimal:2',
            'odometer'     => 'integer',
        ];
    }

    /**
     * Relasi balik ke model Kendaraan
     * Many-to-One: Setiap transaksi pengisian BBM dimiliki oleh satu kendaraan
     */
    public function kendaraan(): BelongsTo
    {
        return $this->belongsTo(Kendaraan::class, 'kendaraan_id');
    }

    /**
     * Relasi ke model HargaBbm
     * Many-to-One: Merujuk pada harga BBM per liter yang berlaku saat pengisian
     */
    public function hargaBbm(): BelongsTo
    {
        return $this->belongsTo(HargaBbm::class, 'harga_bbm_id');
    }
}
