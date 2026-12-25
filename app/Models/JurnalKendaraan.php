<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model JurnalKendaraan - Menyimpan buku catatan harian, keluhan fisik, dan riwayat kondisi kendaraan.
 */
class JurnalKendaraan extends Model
{
    use HasFactory, HasUuids;

    /**
     * Nama tabel database
     *
     * @var string
     */
    protected $table = 'jurnal_kendaraan';

    /**
     * Kolom yang dapat diisi secara massal
     *
     * @var array<string>
     */
    protected $fillable = [
        'kendaraan_id',
        'tanggal',
        'odometer',
        'catatan',
    ];

    /**
     * Tipe data kolom yang di-cast otomatis
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal'  => 'date',
            'odometer' => 'integer',
        ];
    }

    /**
     * Relasi balik ke model Kendaraan
     * Many-to-One: Setiap catatan jurnal dimiliki oleh satu kendaraan
     */
    public function kendaraan(): BelongsTo
    {
        return $this->belongsTo(Kendaraan::class, 'kendaraan_id');
    }
}
