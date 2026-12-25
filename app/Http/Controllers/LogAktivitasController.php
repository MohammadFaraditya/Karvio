<?php

namespace App\Http\Controllers;

use App\Models\AksesKendaraan;
use App\Models\Kendaraan;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * LogAktivitasController - Mengelola penyajian riwayat audit log aktivitas kendaraan.
 */
class LogAktivitasController extends Controller
{
    /**
     * Menampilkan daftar riwayat log aktivitas kendaraan (khusus role Owner & Editor).
     */
    public function index(Request $request, Kendaraan $kendaraan): View
    {
        // 1. Otorisasi role user (minimal Editor / Owner)
        $akses = $this->getAkses($kendaraan);
        if (! $akses || ! in_array($akses->role, ['Owner', 'Editor'])) {
            abort(403, 'Hanya Owner dan Editor yang dapat mengakses riwayat log aktivitas kendaraan.');
        }

        // 2. Set konteks kendaraan aktif pada session
        session(['kendaraan_aktif_id' => $kendaraan->id]);

        // 3. Ambil parameter filter
        $subjekType = $request->query('subjek_type');
        $startDate  = $request->query('start_date');
        $endDate    = $request->query('end_date');

        // 4. Query data log aktivitas
        $query = LogAktivitas::with('user')->where('kendaraan_id', $kendaraan->id);

        if ($subjekType) {
            $query->where('subjek_type', $subjekType);
        }

        if ($startDate) {
            $query->whereDate('created_at', '>=', $startDate);
        }

        if ($endDate) {
            $query->whereDate('created_at', '<=', $endDate);
        }

        $logs = $query->orderBy('created_at', 'desc')->paginate(20);

        return view('log-aktivitas.index', compact(
            'kendaraan',
            'akses',
            'logs',
            'subjekType',
            'startDate',
            'endDate'
        ));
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
