<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class AdminUserController extends Controller
{
    public function index(Request $request)
    {
        // Gunakan relasi kendaraan() sesuai definisi model User
        $query = User::query()->withCount('kendaraan');

        if ($request->filled('cari')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->cari . '%')
                    ->orWhere('email', 'like', '%' . $request->cari . '%');
            });
        }

        $users = $query->orderBy('created_at', 'desc')->paginate(15)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function toggleBan(User $user)
    {
        if ($user->hasRole('superadmin')) {
            abort(403, 'Tidak bisa mem-ban akun Super Admin.');
        }

        $user->is_banned = ! $user->is_banned;
        $user->banned_at = $user->is_banned ? now() : null;
        $user->save();

        return back()->with('success', $user->is_banned
                ? "User {$user->nama} berhasil di-ban."
                : "User {$user->nama} berhasil di-unban.");
    }

    public function destroy(User $user)
    {
        if ($user->hasRole('superadmin')) {
            abort(403, 'Tidak bisa menghapus akun Super Admin.');
        }

        $user->delete();

        return back()->with('success', "User {$user->nama} berhasil dihapus.");
    }
}
