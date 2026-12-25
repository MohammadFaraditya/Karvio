<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

/**
 * Class LogAktivitas - Model untuk merekam log audit aktivitas perubahan data kendaraan.
 */
class LogAktivitas extends Model
{
    use HasUuids;

    /**
     * Nama tabel di database
     *
     * @var string
     */
    protected $table = 'log_aktivitas';

    /**
     * Kolom yang dapat diisi secara massal
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'kendaraan_id',
        'user_id',
        'subjek_type',
        'subjek_id',
        'aksi',
        'deskripsi',
        'causer_nama',
    ];

    /**
     * Relasi ke model Kendaraan
     *
     * @return BelongsTo
     */
    public function kendaraan(): BelongsTo
    {
        return $this->belongsTo(Kendaraan::class, 'kendaraan_id');
    }

    /**
     * Relasi ke model User pelaku aktivitas
     *
     * @return BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Helper static untuk mencatat log aktivitas baru secara cepat dari controller mana saja
     *
     * @param string $kendaraanId
     * @param string $subjekType ('Kendaraan', 'Servis', 'BBM', 'Pajak', 'Jurnal', 'Anggota')
     * @param string $aksi ('tambah', 'edit', 'hapus', 'ubah_role')
     * @param string $deskripsi
     * @param string|null $subjekId
     * @return self
     */
    public static function catat(
        string $kendaraanId,
        string $subjekType,
        string $aksi,
        string $deskripsi,
        ?string $subjekId = null
    ): self {
        $user = Auth::user();

        return self::create([
            'kendaraan_id' => $kendaraanId,
            'user_id'      => $user?->id,
            'subjek_type'  => $subjekType,
            'subjek_id'    => $subjekId,
            'aksi'         => $aksi,
            'deskripsi'    => $deskripsi,
            'causer_nama'  => $user?->nama ?? 'Sistem',
        ]);
    }
}
