<?php

namespace App\Http\Controllers;

use App\Models\AksesKendaraan;
use App\Models\DataPajak;
use App\Models\JadwalServis;
use App\Models\Kendaraan;
use App\Models\PengisianBbm;
use App\Models\RiwayatServis;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * DashboardController - Menyajikan metrik ringkasan telemetry, grafik konsumsi BBM, dan analisis pengeluaran kendaraan.
 */
class DashboardController extends Controller
{
    /**
     * Menampilkan dashboard utama aplikasi Karvio.
     */
    public function index(Request $request): View
    {
        $userId = Auth::id();

        // 1. Ambil seluruh ID kendaraan yang dapat diakses oleh user ini
        $aksesKendaraan = AksesKendaraan::where('user_id', $userId)->pluck('kendaraan_id');

        if ($aksesKendaraan->isEmpty()) {
            return view('dashboard', [
                'hasKendaraan' => false,
            ]);
        }

        // 2. Tentukan kendaraan yang sedang aktif
        $kendaraanAktifId = session('kendaraan_aktif_id');
        $kendaraan = Kendaraan::whereIn('id', $aksesKendaraan)
            ->where('id', $kendaraanAktifId)
            ->first();

        if (! $kendaraan) {
            $kendaraan = Kendaraan::whereIn('id', $aksesKendaraan)->first();
            session(['kendaraan_aktif_id' => $kendaraan->id]);
        }

        // 3. Ambil baris akses user terhadap kendaraan ini
        $akses = AksesKendaraan::where('user_id', $userId)
            ->where('kendaraan_id', $kendaraan->id)
            ->first();

        // 4. METRIK RINGKASAN BIAYA & PENGELUARAN
        $now = Carbon::now();
        $startOfMonth = $now->copy()->startOfMonth();
        $endOfMonth   = $now->copy()->endOfMonth();

        // Biaya BBM Bulan Ini & Tahun Ini
        $biayaBbmBulanIni = PengisianBbm::where('kendaraan_id', $kendaraan->id)
            ->whereBetween('tanggal', [$startOfMonth, $endOfMonth])
            ->sum('total_harga');

        $biayaBbmTahunIni = PengisianBbm::where('kendaraan_id', $kendaraan->id)
            ->whereYear('tanggal', $now->year)
            ->sum('total_harga');

        $avgKmLiterBulanIni = PengisianBbm::where('kendaraan_id', $kendaraan->id)
            ->whereBetween('tanggal', [$startOfMonth, $endOfMonth])
            ->whereNotNull('km_per_liter')
            ->avg('km_per_liter');

        // Biaya Servis Bulan Ini & Tahun Ini
        $biayaServisBulanIni = RiwayatServis::where('kendaraan_id', $kendaraan->id)
            ->whereBetween('tanggal', [$startOfMonth, $endOfMonth])
            ->sum('biaya');

        $biayaServisTahunIni = RiwayatServis::where('kendaraan_id', $kendaraan->id)
            ->whereYear('tanggal', $now->year)
            ->sum('biaya');

        // Total Pengeluaran Gabungan (Servis + BBM)
        $biayaTotalBulanIni = $biayaBbmBulanIni + $biayaServisBulanIni;
        $biayaTotalTahunIni = $biayaBbmTahunIni + $biayaServisTahunIni;

        // 5. STATUS JADWAL SERVIS KOMPONEN
        $jadwalList = JadwalServis::where('kendaraan_id', $kendaraan->id)->get();
        $countServisDanger = 0;
        $countServisWarning = 0;
        $countServisAman = 0;

        foreach ($jadwalList as $j) {
            $st = $j->getStatusIndikator($kendaraan->odometer_terakhir);
            if ($st['code'] === 'danger') {
                $countServisDanger++;
            } elseif ($st['code'] === 'warning') {
                $countServisWarning++;
            } elseif ($st['code'] === 'aman') {
                $countServisAman++;
            }
        }

        // 6. STATUS PAJAK AKTIF
        $pajakTahunan = DataPajak::where('kendaraan_id', $kendaraan->id)
            ->where('jenis_pajak', 'Tahunan')
            ->orderBy('tanggal_jatuh_tempo', 'desc')
            ->first();

        $pajak5Tahunan = DataPajak::where('kendaraan_id', $kendaraan->id)
            ->where('jenis_pajak', '5 Tahunan')
            ->orderBy('tanggal_jatuh_tempo', 'desc')
            ->first();

        // 7. DATASET GRAFIK CHART.JS (1): TREN KONSUMSI BBM (10 TRANSAKSI TERAKHIR)
        $bbmHistory = PengisianBbm::where('kendaraan_id', $kendaraan->id)
            ->orderBy('tanggal', 'desc')
            ->orderBy('odometer', 'desc')
            ->take(10)
            ->get()
            ->reverse()
            ->values();

        $chartBbmLabels = [];
        $chartBbmData   = [];

        foreach ($bbmHistory as $b) {
            $chartBbmLabels[] = $b->tanggal->format('d M Y');
            $chartBbmData[]   = $b->km_per_liter ? (float) $b->km_per_liter : 0;
        }

        // 8. DATASET GRAFIK CHART.JS (2): PENGELUARAN BULANAN (6 BULAN TERAKHIR)
        $chartMonthLabels  = [];
        $chartServisBiaya  = [];
        $chartBbmBiaya     = [];

        for ($i = 5; $i >= 0; $i--) {
            $mStart = $now->copy()->subMonths($i)->startOfMonth();
            $mEnd   = $now->copy()->subMonths($i)->endOfMonth();

            $chartMonthLabels[] = $mStart->translatedFormat('M Y');

            $servisBiaya = RiwayatServis::where('kendaraan_id', $kendaraan->id)
                ->whereBetween('tanggal', [$mStart, $mEnd])
                ->sum('biaya');

            $bbmBiaya = PengisianBbm::where('kendaraan_id', $kendaraan->id)
                ->whereBetween('tanggal', [$mStart, $mEnd])
                ->sum('total_harga');

            $chartServisBiaya[] = (float) $servisBiaya;
            $chartBbmBiaya[]    = (float) $bbmBiaya;
        }

        // 9. SUSUN ITEM GAUGE RING (SESUAI DESIGN.MD) — PRIORITASKAN YANG PALING URGENT
        $gaugeItems = [];
        $priorityOrder = ['danger' => 0, 'warning' => 1, 'aman' => 2, 'belum_diatur' => 3];

        $sortedJadwal = $jadwalList->map(function ($j) use ($kendaraan, $priorityOrder) {
            $st = $j->getStatusIndikator($kendaraan->odometer_terakhir);
            $pct = 100;
            $centerText = 'OK';

            if ($j->interval_km && $j->odometer_servis_terakhir !== null) {
                $sisaKm = ($j->odometer_servis_terakhir + $j->interval_km) - $kendaraan->odometer_terakhir;
                $pct = max(0, min(100, (int) round(($sisaKm / $j->interval_km) * 100)));
                $centerText = $sisaKm <= 0 ? '0%' : $pct . '%';
            } elseif ($j->interval_bulan && $j->servis_terakhir) {
                $totalHari = max(1, $j->interval_bulan * 30);
                $sisaHari = (int) floor($now->copy()->startOfDay()->diffInDays($j->estimasi_tanggal_berikutnya, false));
                $pct = max(0, min(100, (int) round(($sisaHari / $totalHari) * 100)));
                $centerText = $sisaHari <= 0 ? '0%' : $pct . '%';
            } elseif ($st['code'] === 'belum_diatur') {
                $pct = 0;
                $centerText = '-';
            }

            $colorKey = match ($st['color']) {
                'green'  => 'green',
                'yellow' => 'amber',
                'red'    => 'red',
                default  => 'gray',
            };

            return [
                'label'       => $j->jenis_komponen,
                'badge'       => $st['label'],
                'detail'      => $st['detail'],
                'color'       => $colorKey,
                'percent'     => $pct,
                'center_text' => $centerText,
                'priority'    => $priorityOrder[$st['code']] ?? 4,
            ];
        })->sortBy('priority')->values();

        if ($sortedJadwal->isNotEmpty()) {
            $gaugeItems[] = $sortedJadwal->first();
        }

        if ($pajakTahunan) {
            $stP = $pajakTahunan->status_indikator;
            $sisaHariP = $stP['sisa_hari'];
            $pctP = max(0, min(100, (int) round(($sisaHariP / 365) * 100)));
            $gaugeItems[] = [
                'label'       => 'Pajak Tahunan',
                'badge'       => $stP['label'] === 'Mendekati Jatuh Tempo' ? 'Mendekati' : $stP['label'],
                'detail'      => $stP['detail'],
                'color'       => $stP['color'],
                'percent'     => $sisaHariP <= 0 ? 0 : $pctP,
                'center_text' => $sisaHariP <= 0 ? '0h' : $sisaHariP . 'h',
                'priority'    => $stP['code'] === 'danger' ? 0 : ($stP['code'] === 'warning' ? 1 : 2),
            ];
        }

        if ($sortedJadwal->count() > 1) {
            $gaugeItems[] = $sortedJadwal->get(1);
        }

        // 10. AKTIVITAS TERBARU (GABUNGAN SERVIS & BBM)
        $recentServis = RiwayatServis::where('kendaraan_id', $kendaraan->id)
            ->orderBy('tanggal', 'desc')
            ->take(3)
            ->get()
            ->map(function ($s) {
                return [
                    'type'     => 'servis',
                    'icon'     => '🔧',
                    'title'    => 'Servis: ' . $s->jenis_servis,
                    'sub'      => number_format($s->odometer) . ' km • ' . ($s->bengkel ?? 'Bengkel umum'),
                    'amount'   => $s->biaya,
                    'tanggal'  => $s->tanggal,
                ];
            });

        $recentBbm = PengisianBbm::with('hargaBbm')
            ->where('kendaraan_id', $kendaraan->id)
            ->orderBy('tanggal', 'desc')
            ->take(3)
            ->get()
            ->map(function ($b) {
                return [
                    'type'     => 'bbm',
                    'icon'     => '⛽',
                    'title'    => 'Isi BBM: ' . ($b->hargaBbm->jenis_bbm ?? 'BBM'),
                    'sub'      => number_format($b->liter, 2) . ' L • ' . number_format($b->odometer) . ' km',
                    'amount'   => $b->total_harga,
                    'tanggal'  => $b->tanggal,
                ];
            });

        $recentActivities = $recentServis->concat($recentBbm)
            ->sortByDesc('tanggal')
            ->take(5);

        return view('dashboard', [
            'hasKendaraan'        => true,
            'kendaraan'           => $kendaraan,
            'akses'               => $akses,
            'biayaTotalBulanIni'  => $biayaTotalBulanIni,
            'biayaTotalTahunIni'  => $biayaTotalTahunIni,
            'biayaServisBulanIni' => $biayaServisBulanIni,
            'biayaBbmBulanIni'    => $biayaBbmBulanIni,
            'avgKmLiterBulanIni'  => $avgKmLiterBulanIni,
            'countServisDanger'   => $countServisDanger,
            'countServisWarning'  => $countServisWarning,
            'countServisAman'     => $countServisAman,
            'pajakTahunan'        => $pajakTahunan,
            'pajak5Tahunan'       => $pajak5Tahunan,
            'chartBbmLabels'      => json_encode($chartBbmLabels),
            'chartBbmData'        => json_encode($chartBbmData),
            'chartMonthLabels'    => json_encode($chartMonthLabels),
            'chartServisBiaya'    => json_encode($chartServisBiaya),
            'chartBbmBiaya'       => json_encode($chartBbmBiaya),
            'recentActivities'    => $recentActivities,
            'jadwalList'          => $jadwalList,
            'gaugeItems'          => $gaugeItems,
        ]);
    }
}
