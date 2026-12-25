<?php

namespace App\Http\Controllers;

use App\Models\AksesKendaraan;
use App\Models\JurnalKendaraan;
use App\Models\Kendaraan;
use App\Models\LogAktivitas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * JurnalKendaraanController - Mengelola pencatatan jurnal harian, inspeksi fisik, dan keluhan kondisi kendaraan.
 */
class JurnalKendaraanController extends Controller
{
    /**
     * Menampilkan daftar timeline catatan jurnal kondisi kendaraan.
     */
    public function index(Kendaraan $kendaraan): View
    {
        // 1. Cek hak akses user terhadap kendaraan
        $akses = $this->getAkses($kendaraan);
        if (! $akses || ! in_array($akses->role, ['Owner', 'Editor', 'Viewer'])) {
            abort(403, 'Anda tidak memiliki akses ke kendaraan ini.');
        }

        // 2. Set konteks kendaraan aktif pada session
        session(['kendaraan_aktif_id' => $kendaraan->id]);

        // 3. Ambil daftar catatan jurnal (terbaru di atas)
        $jurnalList = JurnalKendaraan::where('kendaraan_id', $kendaraan->id)
            ->orderBy('tanggal', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('jurnal.index', compact('kendaraan', 'akses', 'jurnalList'));
    }

    /**
     * Menampilkan form tambah catatan jurnal baru.
     */
    public function create(Kendaraan $kendaraan): View
    {
        // Cek otorisasi role
        $akses = $this->getAkses($kendaraan);
        if (! $akses || ! in_array($akses->role, ['Owner', 'Editor'])) {
            abort(403, 'Anda tidak memiliki hak untuk menambah catatan jurnal.');
        }

        session(['kendaraan_aktif_id' => $kendaraan->id]);

        return view('jurnal.create', compact('kendaraan', 'akses'));
    }

    /**
     * Menyimpan catatan jurnal kendaraan baru.
     */
    public function store(Request $request, Kendaraan $kendaraan): RedirectResponse
    {
        // Cek otorisasi role
        $akses = $this->getAkses($kendaraan);
        if (! $akses || ! in_array($akses->role, ['Owner', 'Editor'])) {
            abort(403);
        }

        // Validasi input
        $request->validate([
            'tanggal'  => ['required', 'date'],
            'odometer' => ['nullable', 'integer', 'min:0'],
            'catatan'  => ['required', 'string'],
        ]);

        // Simpan catatan jurnal
        $jurnal = JurnalKendaraan::create([
            'kendaraan_id' => $kendaraan->id,
            'tanggal'      => $request->tanggal,
            'odometer'     => $request->odometer,
            'catatan'      => $request->catatan,
        ]);

        // Update odometer kendaraan jika odometer yang diinput lebih tinggi
        if ($request->filled('odometer') && $request->odometer > $kendaraan->odometer_terakhir) {
            $kendaraan->update(['odometer_terakhir' => $request->odometer]);
        }

        // Catat audit log aktivitas
        LogAktivitas::catat(
            $kendaraan->id,
            'Jurnal',
            'tambah',
            "Menambahkan catatan jurnal kondisi kendaraan",
            $jurnal->id
        );

        return redirect()->route('kendaraan.jurnal.index', $kendaraan)
            ->with('success', 'Catatan jurnal kendaraan berhasil disimpan.');
    }

    /**
     * Menampilkan form edit catatan jurnal.
     */
    public function edit(Kendaraan $kendaraan, JurnalKendaraan $jurnal): View
    {
        // Cek otorisasi role
        $akses = $this->getAkses($kendaraan);
        if (! $akses || ! in_array($akses->role, ['Owner', 'Editor'])) {
            abort(403);
        }

        if ($jurnal->kendaraan_id !== $kendaraan->id) {
            abort(404);
        }

        session(['kendaraan_aktif_id' => $kendaraan->id]);

        return view('jurnal.edit', compact('kendaraan', 'jurnal', 'akses'));
    }

    /**
     * Memperbarui data catatan jurnal kendaraan.
     */
    public function update(Request $request, Kendaraan $kendaraan, JurnalKendaraan $jurnal): RedirectResponse
    {
        // Cek otorisasi role
        $akses = $this->getAkses($kendaraan);
        if (! $akses || ! in_array($akses->role, ['Owner', 'Editor'])) {
            abort(403);
        }

        if ($jurnal->kendaraan_id !== $kendaraan->id) {
            abort(404);
        }

        // Validasi input
        $request->validate([
            'tanggal'  => ['required', 'date'],
            'odometer' => ['nullable', 'integer', 'min:0'],
            'catatan'  => ['required', 'string'],
        ]);

        $jurnal->update([
            'tanggal'  => $request->tanggal,
            'odometer' => $request->odometer,
            'catatan'  => $request->catatan,
        ]);

        // Update odometer kendaraan jika odometer jurnal yang diubah lebih tinggi
        if ($request->filled('odometer') && $request->odometer > $kendaraan->odometer_terakhir) {
            $kendaraan->update(['odometer_terakhir' => $request->odometer]);
        }

        // Catat audit log aktivitas
        LogAktivitas::catat(
            $kendaraan->id,
            'Jurnal',
            'edit',
            "Mengubah catatan jurnal kondisi kendaraan",
            $jurnal->id
        );

        return redirect()->route('kendaraan.jurnal.index', $kendaraan)
            ->with('success', 'Catatan jurnal kendaraan berhasil diperbarui.');
    }

    /**
     * Menghapus catatan jurnal kendaraan.
     */
    public function destroy(Kendaraan $kendaraan, JurnalKendaraan $jurnal): RedirectResponse
    {
        // Cek otorisasi role
        $akses = $this->getAkses($kendaraan);
        if (! $akses || ! in_array($akses->role, ['Owner', 'Editor'])) {
            abort(403);
        }

        if ($jurnal->kendaraan_id !== $kendaraan->id) {
            abort(404);
        }

        $jurnalId = $jurnal->id;
        $jurnal->delete();

        // Catat audit log aktivitas
        LogAktivitas::catat(
            $kendaraan->id,
            'Jurnal',
            'hapus',
            "Menghapus catatan jurnal kondisi kendaraan",
            $jurnalId
        );

        return redirect()->route('kendaraan.jurnal.index', $kendaraan)
            ->with('success', 'Catatan jurnal kendaraan berhasil dihapus.');
    }

    /**
     * Helper: Ambil baris akses user ke kendaraan dari tabel akses_kendaraan
     */
    private function getAkses(Kendaraan $kendaraan): ?AksesKendaraan
    {
        return AksesKendaraan::where('kendaraan_id', $kendaraan->id)
            ->where('user_id', Auth::id())
            ->first();
    }
}
