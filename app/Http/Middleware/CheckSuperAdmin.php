<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware CheckSuperAdmin - Membatasi akses route panel admin hanya untuk user dengan role superadmin.
 */
class CheckSuperAdmin
{
    /**
     * Memeriksa apakah pengguna yang sedang login memiliki role superadmin.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user() || ! $request->user()->hasRole('superadmin')) {
            abort(403, 'Akses ditolak. Halaman ini hanya untuk Super Admin.');
        }

        return $next($request);
    }
}
