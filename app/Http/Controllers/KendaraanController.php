<?php
namespace App\Http\Controllers;

use App\Models\AksesKendaraan;
use App\Models\Kendaraan;
use App\Models\LogAktivitas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class KendaraanController extends Controller
{
    public function index(): View
    {
        $userId = Auth::id();

        $kendaraanIds = AksesKendaraan::where('user_id', $userId)
            ->pluck('kendaraan_id');

        $kendaraan = Kendaraan::whereIn('id', $kendaraanIds)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('kendaraan.index', compact('kendaraan'));
    }

    public function create(): View
    {
        return view('kendaraan.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'nama_kendaraan'    => ['required', 'string', 'max:255'],
            'merk'              => ['required', 'string', 'max:100'],
            'model'             => ['required', 'string', 'max:100'],
            'tahun'             => ['nullable', 'integer', 'min:1900', 'max:' . (date('Y') + 1)],
            'plat_nomor'        => ['required', 'string', 'max:20', 'unique:kendaraan,plat_nomor'],
            'odometer_terakhir' => ['nullable', 'integer', 'min:0'],
            'foto'              => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('kendaraan', 'public');
        }

        $kendaraan = Kendaraan::create([
            'owner_id'          => Auth::id(),
            'nama_kendaraan'    => $request->nama_kendaraan,
            'merk'              => $request->merk,
            'model'             => $request->model,
            'tahun'             => $request->tahun,
            'plat_nomor'        => strtoupper($request->plat_nomor),
            'odometer_terakhir' => $request->odometer_terakhir ?? 0,
            'foto'              => $fotoPath,
        ]);

        AksesKendaraan::create([
            'user_id'      => Auth::id(),
            'kendaraan_id' => $kendaraan->id,
            'role'         => 'Owner',
            'invited_at'   => now(),
        ]);

        session(['kendaraan_aktif_id' => $kendaraan->id]);

        // Catat audit log aktivitas
        LogAktivitas::catat(
            $kendaraan->id,
            'Kendaraan',
            'tambah',
            "Mendaftarkan kendaraan baru {$kendaraan->nama_kendaraan} ({$kendaraan->plat_nomor})",
            $kendaraan->id
        );

        return redirect()->route('kendaraan.show', $kendaraan)
            ->with('success', 'Kendaraan berhasil ditambahkan.');
    }

    public function show(Kendaraan $kendaraan): View
    {
        $akses = $this->getAkses($kendaraan);

        if (! $akses || ! in_array($akses->role, ['Owner', 'Editor', 'Viewer'])) {
            abort(403, 'Anda tidak memiliki akses ke kendaraan ini.');
        }

        return view('kendaraan.show', compact('kendaraan', 'akses'));
    }

    public function edit(Kendaraan $kendaraan): View
    {
        $akses = $this->getAkses($kendaraan);

        if (! $akses || ! in_array($akses->role, ['Owner', 'Editor'])) {
            abort(403);
        }

        return view('kendaraan.edit', compact('kendaraan'));
    }

    public function update(Request $request, Kendaraan $kendaraan): RedirectResponse
    {
        $akses = $this->getAkses($kendaraan);

        if (! $akses || ! in_array($akses->role, ['Owner', 'Editor'])) {
            abort(403);
        }

        $request->validate([
            'nama_kendaraan' => ['required', 'string', 'max:255'],
            'merk'           => ['required', 'string', 'max:100'],
            'model'          => ['required', 'string', 'max:100'],
            'tahun'          => ['nullable', 'integer', 'min:1900', 'max:' . (date('Y') + 1)],
            'plat_nomor'     => ['required', 'string', 'max:20', 'unique:kendaraan,plat_nomor,' . $kendaraan->id],
            'foto'           => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('foto')) {
            if ($kendaraan->foto) {
                Storage::disk('public')->delete($kendaraan->foto);
            }
            $kendaraan->foto = $request->file('foto')->store('kendaraan', 'public');
        }

        $kendaraan->update([
            'nama_kendaraan' => $request->nama_kendaraan,
            'merk'           => $request->merk,
            'model'          => $request->model,
            'tahun'          => $request->tahun,
            'plat_nomor'     => strtoupper($request->plat_nomor),
            'foto'           => $kendaraan->foto,
        ]);

        // Catat audit log aktivitas
        LogAktivitas::catat(
            $kendaraan->id,
            'Kendaraan',
            'edit',
            "Memperbarui data informasi kendaraan {$kendaraan->nama_kendaraan}",
            $kendaraan->id
        );

        return redirect()->route('kendaraan.show', $kendaraan)
            ->with('success', 'Kendaraan berhasil diperbarui.');
    }

    public function updateOdometer(Request $request, Kendaraan $kendaraan): RedirectResponse
    {
        $akses = $this->getAkses($kendaraan);

        if (! $akses || ! in_array($akses->role, ['Owner', 'Editor'])) {
            abort(403);
        }

        $request->validate([
            'odometer_terakhir' => ['required', 'integer', 'min:' . $kendaraan->odometer_terakhir],
        ], [
            'odometer_terakhir.min' => 'Odometer baru tidak boleh lebih kecil dari odometer saat ini (' . number_format($kendaraan->odometer_terakhir) . ' km).',
        ]);

        $kendaraan->update([
            'odometer_terakhir' => $request->odometer_terakhir,
        ]);

        return redirect()->route('kendaraan.show', $kendaraan)
            ->with('success', 'Odometer berhasil diperbarui.');
    }

    public function destroy(Kendaraan $kendaraan): RedirectResponse
    {
        $akses = $this->getAkses($kendaraan);

        if (! $akses || $akses->role !== 'Owner') {
            abort(403);
        }

        if ($kendaraan->foto) {
            Storage::disk('public')->delete($kendaraan->foto);
        }

        $kendaraan->delete();

        if (session('kendaraan_aktif_id') === $kendaraan->id) {
            session()->forget('kendaraan_aktif_id');
        }

        return redirect()->route('kendaraan.index')
            ->with('success', 'Kendaraan berhasil dihapus.');
    }

    /**
     * Helper: ambil akses user ke kendaraan
     */
    private function getAkses(Kendaraan $kendaraan): ?AksesKendaraan
    {
        return AksesKendaraan::where('kendaraan_id', $kendaraan->id)
            ->where('user_id', Auth::id())
            ->first();
    }
}
