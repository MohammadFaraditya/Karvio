<?php

namespace App\Http\Controllers;

use App\Models\AksesKendaraan;
use App\Models\Kendaraan;
use App\Models\PengisianBbm;
use App\Models\RiwayatServis;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Rap2hpoutre\FastExcel\FastExcel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * ExportController - Mengelola generasi dan pengunduhan laporan PDF (DomPDF) dan Excel (FastExcel).
 */
class ExportController extends Controller
{
    /**
     * Export laporan Riwayat Servis kendaraan ke format PDF (DomPDF)
     */
    public function exportServisPdf(Request $request, Kendaraan $kendaraan)
    {
        // 1. Cek otorisasi role user terhadap kendaraan ini
        $akses = $this->getAkses($kendaraan);
        if (! $akses || ! in_array($akses->role, ['Owner', 'Editor', 'Viewer'])) {
            abort(403, 'Anda tidak memiliki akses ke kendaraan ini.');
        }

        // 2. Ambil parameter filter tanggal
        $startDate = $request->query('start_date');
        $endDate   = $request->query('end_date');

        // 3. Query data riwayat servis sesuai filter
        $query = RiwayatServis::where('kendaraan_id', $kendaraan->id);
        if ($startDate) {
            $query->where('tanggal', '>=', $startDate);
        }
        if ($endDate) {
            $query->where('tanggal', '<=', $endDate);
        }

        $riwayatList = $query->orderBy('tanggal', 'asc')->get();
        $totalBiaya  = $riwayatList->sum('biaya');

        // 4. Generate PDF via DomPDF
        $pdf = Pdf::loadView('exports.servis-pdf', compact(
            'kendaraan',
            'riwayatList',
            'startDate',
            'endDate',
            'totalBiaya'
        ));

        $namaFile = 'Laporan_Servis_' . preg_replace('/[^A-Za-z0-9\-]/', '_', $kendaraan->plat_nomor) . '.pdf';

        return $pdf->download($namaFile);
    }

    /**
     * Export laporan Riwayat Servis kendaraan ke format Excel (FastExcel)
     */
    public function exportServisExcel(Request $request, Kendaraan $kendaraan)
    {
        // 1. Cek otorisasi role user
        $akses = $this->getAkses($kendaraan);
        if (! $akses || ! in_array($akses->role, ['Owner', 'Editor', 'Viewer'])) {
            abort(403);
        }

        // 2. Filter data
        $startDate = $request->query('start_date');
        $endDate   = $request->query('end_date');

        $query = RiwayatServis::where('kendaraan_id', $kendaraan->id);
        if ($startDate) {
            $query->where('tanggal', '>=', $startDate);
        }
        if ($endDate) {
            $query->where('tanggal', '<=', $endDate);
        }

        $riwayatList = $query->orderBy('tanggal', 'asc')->get();

        $namaFile = 'Laporan_Servis_' . preg_replace('/[^A-Za-z0-9\-]/', '_', $kendaraan->plat_nomor) . '.xlsx';

        // 3. Export Excel via FastExcel
        return (new FastExcel($riwayatList))->download($namaFile, function ($servis) {
            return [
                'Tanggal'        => $servis->tanggal->format('d/m/Y'),
                'Jenis Servis'   => $servis->jenis_servis,
                'Odometer (km)'  => $servis->odometer,
                'Biaya (Rp)'     => (float) $servis->biaya,
                'Bengkel'        => $servis->bengkel ?? '-',
                'Catatan'        => $servis->catatan ?? '-',
            ];
        });
    }

    /**
     * Export laporan Riwayat BBM kendaraan ke format PDF (DomPDF)
     */
    public function exportBbmPdf(Request $request, Kendaraan $kendaraan)
    {
        // 1. Cek otorisasi role user
        $akses = $this->getAkses($kendaraan);
        if (! $akses || ! in_array($akses->role, ['Owner', 'Editor', 'Viewer'])) {
            abort(403);
        }

        // 2. Filter data
        $startDate = $request->query('start_date');
        $endDate   = $request->query('end_date');

        $query = PengisianBbm::with('hargaBbm')->where('kendaraan_id', $kendaraan->id);
        if ($startDate) {
            $query->where('tanggal', '>=', $startDate);
        }
        if ($endDate) {
            $query->where('tanggal', '<=', $endDate);
        }

        $bbmList    = $query->orderBy('tanggal', 'asc')->orderBy('odometer', 'asc')->get();
        $totalBiaya = $bbmList->sum('total_harga');
        $totalLiter = $bbmList->sum('liter');

        // 3. Generate PDF via DomPDF
        $pdf = Pdf::loadView('exports.bbm-pdf', compact(
            'kendaraan',
            'bbmList',
            'startDate',
            'endDate',
            'totalBiaya',
            'totalLiter'
        ));

        $namaFile = 'Laporan_BBM_' . preg_replace('/[^A-Za-z0-9\-]/', '_', $kendaraan->plat_nomor) . '.pdf';

        return $pdf->download($namaFile);
    }

    /**
     * Export laporan Riwayat BBM kendaraan ke format Excel (FastExcel)
     */
    public function exportBbmExcel(Request $request, Kendaraan $kendaraan)
    {
        // 1. Cek otorisasi role user
        $akses = $this->getAkses($kendaraan);
        if (! $akses || ! in_array($akses->role, ['Owner', 'Editor', 'Viewer'])) {
            abort(403);
        }

        // 2. Filter data
        $startDate = $request->query('start_date');
        $endDate   = $request->query('end_date');

        $query = PengisianBbm::with('hargaBbm')->where('kendaraan_id', $kendaraan->id);
        if ($startDate) {
            $query->where('tanggal', '>=', $startDate);
        }
        if ($endDate) {
            $query->where('tanggal', '<=', $endDate);
        }

        $bbmList = $query->orderBy('tanggal', 'asc')->orderBy('odometer', 'asc')->get();

        $namaFile = 'Laporan_BBM_' . preg_replace('/[^A-Za-z0-9\-]/', '_', $kendaraan->plat_nomor) . '.xlsx';

        // 3. Export Excel via FastExcel
        return (new FastExcel($bbmList))->download($namaFile, function ($bbm) {
            return [
                'Tanggal'        => $bbm->tanggal->format('d/m/Y'),
                'Jenis BBM'      => $bbm->hargaBbm->jenis_bbm ?? '-',
                'Harga/Liter'    => (float) ($bbm->hargaBbm->harga_per_liter ?? 0),
                'Liter'          => (float) $bbm->liter,
                'Total Biaya (Rp)' => (float) $bbm->total_harga,
                'Odometer (km)'  => $bbm->odometer,
                'Efisiensi'      => $bbm->km_per_liter ? $bbm->km_per_liter . ' km/l' : '-',
            ];
        });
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
