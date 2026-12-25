<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles, HasUuids;

    protected $fillable = [
        'nama',
        'email',
        'no_hp',
        'password',
        'avatar',
        'notif_email',
        'is_banned',  // Diizinkan agar factory test dapat menyetel nilai default
        'banned_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'notif_email'       => 'boolean',
            'is_banned'         => 'boolean', // Cast agar isBanned() tidak mengembalikan null
            'banned_at'         => 'datetime',
        ];
    }

    public function kendaraan()
    {
        return $this->hasMany(Kendaraan::class, 'owner_id');
    }

    public function aksesKendaraan()
    {
        return $this->hasMany(AksesKendaraan::class);
    }

    public function getAvatarUrlAttribute(): string
    {
        return $this->avatar
            ? asset('storage/' . $this->avatar)
            : asset('images/default-avatar.png');
    }

    /**
     * Cek apakah user sedang di-ban. Menggunakan (bool) cast untuk aman menghadapi nilai null pada env testing SQLite.
     */
    public function isBanned(): bool
    {
        return (bool) $this->is_banned;
    }
}
