<?php
namespace App\Http\Controllers;

use App\Models\AksesKendaraan;
use App\Models\Kendaraan;
use App\Models\User;
use App\Notifications\UndanganKendaraan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;
use Illuminate\View\View;

class AksesKendaraanController extends Controller
{
    /**
     * Cek apakah user login adalah Owner kendaraan ini
     */
    private function assertOwner(Kendaraan $kendaraan): void
    {
        $akses = AksesKendaraan::where('kendaraan_id', $kendaraan->id)
            ->where('user_id', Auth::id())
            ->first();

        if (! $akses || $akses->role !== 'Owner') {
            abort(403, 'Hanya Owner yang dapat mengelola anggota.');
        }
    }

    public function index(Kendaraan $kendaraan): View
    {
        $this->assertOwner($kendaraan);

        $anggota = AksesKendaraan::with('user')
            ->where('kendaraan_id', $kendaraan->id)
            ->get();

        return view('kendaraan.anggota', compact('kendaraan', 'anggota'));
    }

    public function store(Request $request, Kendaraan $kendaraan): RedirectResponse
    {
        $this->assertOwner($kendaraan);

        $request->validate([
            'email' => ['required', 'email'],
            'role'  => ['required', 'in:Editor,Viewer'],
        ]);

        $user = User::where('email', $request->email)->first();

        if ($user) {
            $sudahAda = AksesKendaraan::where('user_id', $user->id)
                ->where('kendaraan_id', $kendaraan->id)
                ->exists();

            if ($sudahAda) {
                return back()->with('error', 'Pengguna ini sudah memiliki akses ke kendaraan.');
            }

            AksesKendaraan::create([
                'user_id'      => $user->id,
                'kendaraan_id' => $kendaraan->id,
                'role'         => $request->role,
                'invited_at'   => now(),
            ]);

            $user->notify(new UndanganKendaraan($kendaraan, $request->role));

            return back()->with('success', "Akses berhasil diberikan ke {$user->nama}.");
        } else {
            Notification::route('mail', $request->email)
                ->notify(new UndanganKendaraan($kendaraan, $request->role, $request->email));

            return back()->with('success', "Email undangan telah dikirim ke {$request->email}.");
        }
    }

    public function update(Request $request, Kendaraan $kendaraan, AksesKendaraan $akses): RedirectResponse
    {
        $this->assertOwner($kendaraan);

        // Pastikan baris akses benar-benar milik kendaraan yang diminta (cegah IDOR lintas kendaraan)
        if ($akses->kendaraan_id !== $kendaraan->id) {
            abort(404);
        }

        $request->validate([
            'role' => ['required', 'in:Editor,Viewer'],
        ]);

        if ($akses->role === 'Owner') {
            return back()->with('error', 'Role Owner tidak dapat diubah.');
        }

        $akses->update(['role' => $request->role]);

        return back()->with('success', 'Role anggota berhasil diperbarui.');
    }

    public function destroy(Kendaraan $kendaraan, AksesKendaraan $akses): RedirectResponse
    {
        $this->assertOwner($kendaraan);

        // Pastikan baris akses benar-benar milik kendaraan yang diminta (cegah IDOR lintas kendaraan)
        if ($akses->kendaraan_id !== $kendaraan->id) {
            abort(404);
        }

        if ($akses->role === 'Owner') {
            return back()->with('error', 'Akses Owner tidak dapat dicabut.');
        }

        $akses->delete();

        return back()->with('success', 'Akses anggota berhasil dicabut.');
    }
}
