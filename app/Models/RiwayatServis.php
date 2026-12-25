<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class RiwayatServis extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $table = 'riwayat_servis';

    protected $fillable = [
        'kendaraan_id',
        'jenis_servis',
        'tanggal',
        'odometer',
        'biaya',
        'bengkel',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal'  => 'date',
            'odometer' => 'integer',
            'biaya'    => 'decimal:2',
        ];
    }

    public function kendaraan(): BelongsTo
    {
        return $this->belongsTo(Kendaraan::class, 'kendaraan_id');
    }
}
