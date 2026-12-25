<?php

namespace App\Http\Controllers;

use App\Models\AksesKendaraan;
use App\Models\JadwalServis;
use App\Models\Kendaraan;
use App\Models\RiwayatServis;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JadwalServisController extends Controller
{
    public function store(Request $request, Kendaraan $kendaraan): RedirectResponse
    {
        $akses = $this->getAkses($kendaraan);
        if (! $akses || ! in_array($akses->role, ['Owner', 'Editor'])) {
            abort(403, 'Anda tidak memiliki hak untuk mengatur jadwal servis.');
        }

        $request->validate([
            'jenis_komponen' => ['required', 'string', 'max:255'],
            'interval_km'    => ['nullable', 'integer', 'min:1'],
            'interval_bulan' => ['nullable', 'integer', 'min:1'],
        ]);

        if (! $request->filled('interval_km') && ! $request->filled('interval_bulan')) {
            return back()->withErrors(['interval_km' => 'Minimal salah satu interval (KM atau Bulan) harus diisi.'])->withInput();
        }

        $latestServis = RiwayatServis::where('kendaraan_id', $kendaraan->id)
            ->where('jenis_servis', $request->jenis_komponen)
            ->orderBy('tanggal', 'desc')
            ->orderBy('odometer', 'desc')
            ->first();

        JadwalServis::updateOrCreate(
            [
                'kendaraan_id'   => $kendaraan->id,
                'jenis_komponen' => $request->jenis_komponen,
            ],
            [
                'interval_km'              => $request->interval_km,
                'interval_bulan'           => $request->interval_bulan,
                'servis_terakhir'          => $latestServis?->tanggal,
                'odometer_servis_terakhir' => $latestServis?->odometer,
            ]
        );

        return redirect()->route('kendaraan.servis.index', $kendaraan)
            ->with('success', 'Jadwal servis komponen ' . $request->jenis_komponen . ' berhasil diperbarui.');
    }

    public function destroy(Kendaraan $kendaraan, JadwalServis $jadwal): RedirectResponse
    {
        $akses = $this->getAkses($kendaraan);
        if (! $akses || ! in_array($akses->role, ['Owner', 'Editor'])) {
            abort(403, 'Anda tidak memiliki hak untuk menghapus jadwal servis.');
        }

        if ($jadwal->kendaraan_id !== $kendaraan->id) {
            abort(404);
        }

        $namaKomponen = $jadwal->jenis_komponen;
        $jadwal->delete();

        return redirect()->route('kendaraan.servis.index', $kendaraan)
            ->with('success', 'Jadwal servis komponen ' . $namaKomponen . ' berhasil dihapus.');
    }

    private function getAkses(Kendaraan $kendaraan): ?AksesKendaraan
    {
        return AksesKendaraan::where('kendaraan_id', $kendaraan->id)
            ->where('user_id', Auth::id())
            ->first();
    }
}
