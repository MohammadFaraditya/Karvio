<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

/**
 * Listener PreventBannedLogin - Mencegah pengguna yang sedang di-ban agar tidak dapat melanjutkan sesi login.
 */
class PreventBannedLogin
{
    /**
     * Memutus autentikasi dan menampilkan pesan error validasi jika akun user berstatus banned.
     */
    public function handle(Login $event): void
    {
        if ($event->user->isBanned()) {
            Auth::logout();
            request()->session()->invalidate();
            request()->session()->regenerateToken();

            throw ValidationException::withMessages([
                'email' => 'Akun Anda telah dinonaktifkan oleh administrator.',
            ]);
        }
    }
}
