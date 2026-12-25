<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Kendaraan extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $table = 'kendaraan';

    protected $fillable = [
        'owner_id',
        'nama_kendaraan',
        'merk',
        'model',
        'tahun',
        'plat_nomor',
        'odometer_terakhir',
        'foto',
    ];

    protected $casts = [
        'tahun'             => 'integer',
        'odometer_terakhir' => 'integer',
    ];

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function aksesKendaraan()
    {
        return $this->hasMany(AksesKendaraan::class);
    }

    public function riwayatServis()
    {
        return $this->hasMany(RiwayatServis::class, 'kendaraan_id');
    }

    public function jadwalServis()
    {
        return $this->hasMany(JadwalServis::class, 'kendaraan_id');
    }

    /**
     * Relasi ke transaksi pengisian BBM kendaraan ini
     */
    public function pengisianBbm()
    {
        return $this->hasMany(PengisianBbm::class, 'kendaraan_id');
    }

    /**
     * Relasi ke data kewajiban pajak kendaraan ini (Tahunan & 5 Tahunan)
     */
    public function dataPajak()
    {
        return $this->hasMany(DataPajak::class, 'kendaraan_id');
    }

    /**
     * Relasi ke catatan jurnal kondisi kendaraan ini
     */
    public function jurnalKendaraan()
    {
        return $this->hasMany(JurnalKendaraan::class, 'kendaraan_id');
    }

    /**
     * Relasi ke log aktivitas kendaraan ini
     */
    public function logAktivitas()
    {
        return $this->hasMany(LogAktivitas::class, 'kendaraan_id');
    }

    public function getFotoUrlAttribute(): string
    {
        return $this->foto
            ? asset('storage/' . $this->foto)
            : 'https://placehold.co/400x200/e2e8f0/94a3b8?text=No+Photo';

    }
}
