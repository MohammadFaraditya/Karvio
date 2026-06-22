<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class AksesKendaraan extends Model
{
    use HasUuids;

    protected $table = 'akses_kendaraan';

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'kendaraan_id',
        'role',
        'invited_at',
    ];

    protected $casts = [
        'invited_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function kendaraan()
    {
        return $this->belongsTo(Kendaraan::class);
    }
}
