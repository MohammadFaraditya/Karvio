<?php

namespace App\Http\Controllers;

use App\Models\AksesKendaraan;
use App\Models\DataPajak;
use App\Models\Kendaraan;
use App\Models\LogAktivitas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * PajakController - Mengelola jadwal jatuh tempo, status, dan pencatatan biaya pajak kendaraan (Tahunan & 5 Tahunan).
 */
class PajakController extends Controller
{
    /**
     * Menampilkan daftar data pajak kendaraan dan ringkasan status pajak aktif.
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

        // 3. Ambil daftar kewajiban pajak terdaftar (diurutkan dari tanggal jatuh tempo terdekat)
        $dataPajakList = DataPajak::where('kendaraan_id', $kendaraan->id)
            ->orderBy('tanggal_jatuh_tempo', 'asc')
            ->paginate(15);

        // 4. Ambil data pajak aktif terbaru per jenis pajak (Tahunan & 5 Tahunan)
        $pajakTahunan = DataPajak::where('kendaraan_id', $kendaraan->id)
            ->where('jenis_pajak', 'Tahunan')
            ->orderBy('tanggal_jatuh_tempo', 'desc')
            ->first();

        $pajak5Tahunan = DataPajak::where('kendaraan_id', $kendaraan->id)
            ->where('jenis_pajak', '5 Tahunan')
            ->orderBy('tanggal_jatuh_tempo', 'desc')
            ->first();

        return view('pajak.index', compact(
            'kendaraan',
            'akses',
            'dataPajakList',
            'pajakTahunan',
            'pajak5Tahunan'
        ));
    }

    /**
     * Menampilkan form tambah data pajak baru.
     */
    public function create(Kendaraan $kendaraan): View
    {
        // Cek otorisasi role
        $akses = $this->getAkses($kendaraan);
        if (! $akses || ! in_array($akses->role, ['Owner', 'Editor'])) {
            abort(403, 'Anda tidak memiliki hak untuk menambah data pajak.');
        }

        session(['kendaraan_aktif_id' => $kendaraan->id]);

        return view('pajak.create', compact('kendaraan', 'akses'));
    }

    /**
     * Menyimpan data pajak kendaraan baru.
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
            'jenis_pajak'         => ['required', 'in:Tahunan,5 Tahunan'],
            'tanggal_jatuh_tempo' => ['required', 'date'],
            'biaya'               => ['nullable', 'numeric', 'min:0'],
        ]);

        // Simpan data pajak
        $pajak = DataPajak::create([
            'kendaraan_id'        => $kendaraan->id,
            'jenis_pajak'         => $request->jenis_pajak,
            'tanggal_jatuh_tempo' => $request->tanggal_jatuh_tempo,
            'biaya'               => $request->biaya,
        ]);

        // Catat audit log aktivitas
        LogAktivitas::catat(
            $kendaraan->id,
            'Pajak',
            'tambah',
            "Menambahkan data pajak {$pajak->jenis_pajak} (Jatuh tempo " . date('d/m/Y', strtotime($request->tanggal_jatuh_tempo)) . ")",
            $pajak->id
        );

        return redirect()->route('kendaraan.pajak.index', $kendaraan)
            ->with('success', 'Data pajak kendaraan berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit data pajak.
     */
    public function edit(Kendaraan $kendaraan, DataPajak $pajak): View
    {
        // Cek otorisasi role
        $akses = $this->getAkses($kendaraan);
        if (! $akses || ! in_array($akses->role, ['Owner', 'Editor'])) {
            abort(403);
        }

        if ($pajak->kendaraan_id !== $kendaraan->id) {
            abort(404);
        }

        session(['kendaraan_aktif_id' => $kendaraan->id]);

        return view('pajak.edit', compact('kendaraan', 'pajak', 'akses'));
    }

    /**
     * Memperbarui data pajak kendaraan.
     */
    public function update(Request $request, Kendaraan $kendaraan, DataPajak $pajak): RedirectResponse
    {
        // Cek otorisasi role
        $akses = $this->getAkses($kendaraan);
        if (! $akses || ! in_array($akses->role, ['Owner', 'Editor'])) {
            abort(403);
        }

        if ($pajak->kendaraan_id !== $kendaraan->id) {
            abort(404);
        }

        // Validasi input
        $request->validate([
            'jenis_pajak'         => ['required', 'in:Tahunan,5 Tahunan'],
            'tanggal_jatuh_tempo' => ['required', 'date'],
            'biaya'               => ['nullable', 'numeric', 'min:0'],
        ]);

        $pajak->update([
            'jenis_pajak'         => $request->jenis_pajak,
            'tanggal_jatuh_tempo' => $request->tanggal_jatuh_tempo,
            'biaya'               => $request->biaya,
        ]);

        // Catat audit log aktivitas
        LogAktivitas::catat(
            $kendaraan->id,
            'Pajak',
            'edit',
            "Mengubah data pajak {$pajak->jenis_pajak}",
            $pajak->id
        );

        return redirect()->route('kendaraan.pajak.index', $kendaraan)
            ->with('success', 'Data pajak kendaraan berhasil diperbarui.');
    }

    /**
     * Menghapus data pajak kendaraan (Soft Delete).
     */
    public function destroy(Kendaraan $kendaraan, DataPajak $pajak): RedirectResponse
    {
        // Cek otorisasi role
        $akses = $this->getAkses($kendaraan);
        if (! $akses || ! in_array($akses->role, ['Owner', 'Editor'])) {
            abort(403);
        }

        if ($pajak->kendaraan_id !== $kendaraan->id) {
            abort(404);
        }

        $pajakId    = $pajak->id;
        $jenisPajak = $pajak->jenis_pajak;
        $pajak->delete();

        // Catat audit log aktivitas
        LogAktivitas::catat(
            $kendaraan->id,
            'Pajak',
            'hapus',
            "Menghapus data pajak {$jenisPajak}",
            $pajakId
        );

        return redirect()->route('kendaraan.pajak.index', $kendaraan)
            ->with('success', 'Data pajak kendaraan berhasil dihapus.');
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
