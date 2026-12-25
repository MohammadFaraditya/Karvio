<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JadwalServis extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'jadwal_servis';

    protected $fillable = [
        'kendaraan_id',
        'jenis_komponen',
        'interval_km',
        'interval_bulan',
        'servis_terakhir',
        'odometer_servis_terakhir',
    ];

    protected function casts(): array
    {
        return [
            'interval_km'              => 'integer',
            'interval_bulan'           => 'integer',
            'servis_terakhir'          => 'date',
            'odometer_servis_terakhir' => 'integer',
        ];
    }

    public function kendaraan(): BelongsTo
    {
        return $this->belongsTo(Kendaraan::class, 'kendaraan_id');
    }

    /**
     * Hitung estimasi tanggal servis berikutnya
     */
    public function getEstimasiTanggalBerikutnyaAttribute(): ?Carbon
    {
        if ($this->servis_terakhir && $this->interval_bulan) {
            return $this->servis_terakhir->copy()->addMonths($this->interval_bulan);
        }

        return null;
    }

    /**
     * Hitung estimasi odometer servis berikutnya
     */
    public function getEstimasiOdometerBerikutnyaAttribute(): ?int
    {
        if ($this->odometer_servis_terakhir !== null && $this->interval_km !== null) {
            return $this->odometer_servis_terakhir + $this->interval_km;
        }

        return null;
    }

    /**
     * Dapatkan status indikator komponen berdasarkan odometer kendaraan saat ini & tanggal hari ini
     */
    public function getStatusIndikator(?int $odometerKendaraan = 0): array
    {
        if ($this->interval_km === null && $this->interval_bulan === null) {
            return [
                'code'   => 'belum_diatur',
                'label'  => 'Belum Diatur',
                'color'  => 'gray',
                'detail' => 'Interval belum diset',
            ];
        }

        $sisaKm = null;
        if ($this->estimasi_odometer_berikutnya !== null) {
            $sisaKm = $this->estimasi_odometer_berikutnya - ($odometerKendaraan ?? 0);
        }

        $sisaHari = null;
        if ($this->estimasi_tanggal_berikutnya !== null) {
            $sisaHari = (int) floor(Carbon::now()->startOfDay()->diffInDays($this->estimasi_tanggal_berikutnya, false));
        }

        // 1. Sudah lewat (Danger)
        if (($sisaKm !== null && $sisaKm <= 0) || ($sisaHari !== null && $sisaHari <= 0)) {
            $details = [];
            if ($sisaKm !== null && $sisaKm <= 0) {
                $details[] = 'Lewat ' . number_format(abs($sisaKm)) . ' km';
            }
            if ($sisaHari !== null && $sisaHari <= 0) {
                $details[] = 'Lewat ' . abs($sisaHari) . ' hari';
            }

            return [
                'code'   => 'danger',
                'label'  => 'Sudah Lewat',
                'color'  => 'red',
                'detail' => implode(', ', $details),
            ];
        }

        // 2. Mendekati jadwal (Warning: <= 500 km atau <= 14 hari)
        if (($sisaKm !== null && $sisaKm <= 500) || ($sisaHari !== null && $sisaHari <= 14)) {
            $details = [];
            if ($sisaKm !== null && $sisaKm <= 500) {
                $details[] = 'Sisa ' . number_format($sisaKm) . ' km';
            }
            if ($sisaHari !== null && $sisaHari <= 14) {
                $details[] = 'Sisa ' . $sisaHari . ' hari';
            }

            return [
                'code'   => 'warning',
                'label'  => 'Mendekati Jadwal',
                'color'  => 'yellow',
                'detail' => implode(', ', $details),
            ];
        }

        // 3. Aman (Green)
        $details = [];
        if ($sisaKm !== null) {
            $details[] = 'Sisa ' . number_format($sisaKm) . ' km';
        }
        if ($sisaHari !== null) {
            $details[] = 'Sisa ' . $sisaHari . ' hari';
        }

        return [
            'code'   => 'aman',
            'label'  => 'Aman',
            'color'  => 'green',
            'detail' => implode(', ', $details),
        ];
    }
}
