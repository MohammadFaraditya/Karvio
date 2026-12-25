<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Model DataPajak - Menyimpan data kewajiban pajak kendaraan (Tahunan & 5 Tahunan) beserta jatuh temponya.
 */
class DataPajak extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    /**
     * Nama tabel database
     *
     * @var string
     */
    protected $table = 'data_pajak';

    /**
     * Kolom yang dapat diisi secara massal
     *
     * @var array<string>
     */
    protected $fillable = [
        'kendaraan_id',
        'jenis_pajak',
        'tanggal_jatuh_tempo',
        'biaya',
    ];

    /**
     * Tipe data kolom yang di-cast otomatis
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_jatuh_tempo' => 'date',
            'biaya'               => 'decimal:2',
        ];
    }

    /**
     * Relasi balik ke model Kendaraan
     * Many-to-One: Setiap data pajak terhubung ke satu kendaraan
     */
    public function kendaraan(): BelongsTo
    {
        return $this->belongsTo(Kendaraan::class, 'kendaraan_id');
    }

    /**
     * Accessor: Menghitung indikator status pajak (Aktif, Mendekati Jatuh Tempo, atau Sudah Lewat)
     *
     * @return array{code: string, label: string, color: string, detail: string, sisa_hari: int}
     */
    public function getStatusIndikatorAttribute(): array
    {
        if (! $this->tanggal_jatuh_tempo) {
            return [
                'code'      => 'belum_diatur',
                'label'     => 'Belum Diatur',
                'color'     => 'gray',
                'detail'    => 'Tanggal belum ditentukan',
                'sisa_hari' => 0,
            ];
        }

        $today     = Carbon::now()->startOfDay();
        $dueDate   = $this->tanggal_jatuh_tempo->copy()->startOfDay();
        $sisaHari  = (int) floor($today->diffInDays($dueDate, false));

        // 1. Sudah Lewat (Danger / Merah)
        if ($sisaHari < 0) {
            return [
                'code'      => 'danger',
                'label'     => 'Sudah Lewat',
                'color'     => 'red',
                'detail'    => 'Lewat ' . abs($sisaHari) . ' hari',
                'sisa_hari' => $sisaHari,
            ];
        }

        // 2. Mendekati Jatuh Tempo (Warning / Amber - <= 30 hari)
        if ($sisaHari <= 30) {
            return [
                'code'      => 'warning',
                'label'     => 'Mendekati Jatuh Tempo',
                'color'     => 'amber',
                'detail'    => $sisaHari === 0 ? 'Jatuh tempo hari ini' : 'Sisa ' . $sisaHari . ' hari lagi',
                'sisa_hari' => $sisaHari,
            ];
        }

        // 3. Aktif / Aman (Success / Hijau - > 30 hari)
        return [
            'code'      => 'success',
            'label'     => 'Aktif',
            'color'     => 'green',
            'detail'    => 'Sisa ' . $sisaHari . ' hari lagi',
            'sisa_hari' => $sisaHari,
        ];
    }
}
