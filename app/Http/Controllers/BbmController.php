<?php

namespace App\Http\Controllers;

use App\Models\AksesKendaraan;
use App\Models\HargaBbm;
use App\Models\Kendaraan;
use App\Models\LogAktivitas;
use App\Models\PengisianBbm;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * BbmController - Mengelola transaksi pengisian bahan bakar, statistik pengeluaran, dan efisiensi konsumsi BBM.
 */
class BbmController extends Controller
{
    /**
     * Menampilkan daftar riwayat pengisian BBM dan ringkasan metrik efisiensi kendaraan.
     */
    public function index(Kendaraan $kendaraan): View
    {
        // 1. Cek hak akses user terhadap kendaraan ini
        $akses = $this->getAkses($kendaraan);
        if (! $akses || ! in_array($akses->role, ['Owner', 'Editor', 'Viewer'])) {
            abort(403, 'Anda tidak memiliki akses ke kendaraan ini.');
        }

        // 2. Set konteks kendaraan aktif pada session
        session(['kendaraan_aktif_id' => $kendaraan->id]);

        // 3. Ambil daftar transaksi pengisian BBM (terbaru di atas)
        $riwayatBbm = PengisianBbm::with('hargaBbm')
            ->where('kendaraan_id', $kendaraan->id)
            ->orderBy('tanggal', 'desc')
            ->orderBy('odometer', 'desc')
            ->paginate(15);

        // 4. Kalkulasi Statistik Pengeluaran & Efisiensi BBM
        $now = Carbon::now();
        $startOfMonth = $now->copy()->startOfMonth();
        $endOfMonth   = $now->copy()->endOfMonth();

        $lastMonthStart = $now->copy()->subMonth()->startOfMonth();
        $lastMonthEnd   = $now->copy()->subMonth()->endOfMonth();

        // Total biaya BBM bulan ini & tahun ini
        $biayaBulanIni = PengisianBbm::where('kendaraan_id', $kendaraan->id)
            ->whereBetween('tanggal', [$startOfMonth, $endOfMonth])
            ->sum('total_harga');

        $biayaTahunIni = PengisianBbm::where('kendaraan_id', $kendaraan->id)
            ->whereYear('tanggal', $now->year)
            ->sum('total_harga');

        // Total liter BBM bulan ini
        $literBulanIni = PengisianBbm::where('kendaraan_id', $kendaraan->id)
            ->whereBetween('tanggal', [$startOfMonth, $endOfMonth])
            ->sum('liter');

        // Rata-rata km/liter bulan ini vs bulan lalu
        $avgKmLiterBulanIni = PengisianBbm::where('kendaraan_id', $kendaraan->id)
            ->whereBetween('tanggal', [$startOfMonth, $endOfMonth])
            ->whereNotNull('km_per_liter')
            ->avg('km_per_liter');

        $avgKmLiterBulanLalu = PengisianBbm::where('kendaraan_id', $kendaraan->id)
            ->whereBetween('tanggal', [$lastMonthStart, $lastMonthEnd])
            ->whereNotNull('km_per_liter')
            ->avg('km_per_liter');

        // Komparasi Efisiensi BBM (Bulan ini vs Bulan Lalu)
        $statusEfisiensi = $this->determineStatusEfisiensi($avgKmLiterBulanIni, $avgKmLiterBulanLalu);

        // 5. Ambil data master harga BBM aktif sebagai referensi harga
        $hargaBbmAktif = HargaBbm::orderBy('tanggal_berlaku', 'desc')
            ->get()
            ->unique('jenis_bbm');

        return view('bbm.index', compact(
            'kendaraan',
            'akses',
            'riwayatBbm',
            'biayaBulanIni',
            'biayaTahunIni',
            'literBulanIni',
            'avgKmLiterBulanIni',
            'avgKmLiterBulanLalu',
            'statusEfisiensi',
            'hargaBbmAktif'
        ));
    }

    /**
     * Menampilkan form tambah transaksi pengisian BBM baru.
     */
    public function create(Kendaraan $kendaraan): View
    {
        // Cek otorisasi role
        $akses = $this->getAkses($kendaraan);
        if (! $akses || ! in_array($akses->role, ['Owner', 'Editor'])) {
            abort(403, 'Anda tidak memiliki hak untuk menambah pengisian BBM.');
        }

        session(['kendaraan_aktif_id' => $kendaraan->id]);

        // Ambil daftar harga BBM terbaru per jenis BBM
        $listHargaBbm = HargaBbm::orderBy('tanggal_berlaku', 'desc')
            ->get()
            ->unique('jenis_bbm');

        return view('bbm.create', compact('kendaraan', 'akses', 'listHargaBbm'));
    }

    /**
     * Menyimpan transaksi pengisian BBM baru dan menghitung otomatis liter & km/liter.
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
            'harga_bbm_id' => ['required', 'exists:harga_bbm,id'],
            'tanggal'      => ['required', 'date'],
            'total_harga'  => ['required', 'numeric', 'min:1'],
            'odometer'     => ['required', 'integer', 'min:0'],
        ]);

        // Ambil data harga BBM pilihan untuk kalkulasi jumlah liter
        $hargaBbm = HargaBbm::findOrFail($request->harga_bbm_id);
        $liter    = round($request->total_harga / $hargaBbm->harga_per_liter, 2);

        // Simpan catatan pengisian BBM
        $bbm = PengisianBbm::create([
            'kendaraan_id' => $kendaraan->id,
            'harga_bbm_id' => $hargaBbm->id,
            'tanggal'      => $request->tanggal,
            'total_harga'  => $request->total_harga,
            'liter'        => $liter,
            'odometer'     => $request->odometer,
            'km_per_liter' => null, // akan dihitung ulang via recalculateKmPerLiter
        ]);

        // Update odometer kendaraan jika odometer pengisian lebih tinggi
        if ($request->odometer > $kendaraan->odometer_terakhir) {
            $kendaraan->update(['odometer_terakhir' => $request->odometer]);
        }

        // Hitung ulang kolom km_per_liter untuk seluruh transaksi kendaraan ini
        $this->recalculateKmPerLiter($kendaraan->id);

        // Catat audit log aktivitas
        LogAktivitas::catat(
            $kendaraan->id,
            'BBM',
            'tambah',
            "Menambahkan pengisian BBM " . number_format($liter, 2, ',', '.') . " L (Rp " . number_format($request->total_harga, 0, ',', '.') . ")",
            $bbm->id
        );

        return redirect()->route('kendaraan.bbm.index', $kendaraan)
            ->with('success', 'Catatan pengisian BBM berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit catatan pengisian BBM.
     */
    public function edit(Kendaraan $kendaraan, PengisianBbm $bbm): View
    {
        // Cek otorisasi role
        $akses = $this->getAkses($kendaraan);
        if (! $akses || ! in_array($akses->role, ['Owner', 'Editor'])) {
            abort(403);
        }

        if ($bbm->kendaraan_id !== $kendaraan->id) {
            abort(404);
        }

        session(['kendaraan_aktif_id' => $kendaraan->id]);

        // Ambil daftar harga BBM terbaru
        $listHargaBbm = HargaBbm::orderBy('tanggal_berlaku', 'desc')
            ->get()
            ->unique('jenis_bbm');

        return view('bbm.edit', compact('kendaraan', 'bbm', 'akses', 'listHargaBbm'));
    }

    /**
     * Memperbarui data pengisian BBM dan meng-update kalkulasi liter serta km/liter.
     */
    public function update(Request $request, Kendaraan $kendaraan, PengisianBbm $bbm): RedirectResponse
    {
        // Cek otorisasi role
        $akses = $this->getAkses($kendaraan);
        if (! $akses || ! in_array($akses->role, ['Owner', 'Editor'])) {
            abort(403);
        }

        if ($bbm->kendaraan_id !== $kendaraan->id) {
            abort(404);
        }

        // Validasi input
        $request->validate([
            'harga_bbm_id' => ['required', 'exists:harga_bbm,id'],
            'tanggal'      => ['required', 'date'],
            'total_harga'  => ['required', 'numeric', 'min:1'],
            'odometer'     => ['required', 'integer', 'min:0'],
        ]);

        // Hitung ulang liter berbasis harga per liter yang dipilih
        $hargaBbm = HargaBbm::findOrFail($request->harga_bbm_id);
        $liter    = round($request->total_harga / $hargaBbm->harga_per_liter, 2);

        $bbm->update([
            'harga_bbm_id' => $hargaBbm->id,
            'tanggal'      => $request->tanggal,
            'total_harga'  => $request->total_harga,
            'liter'        => $liter,
            'odometer'     => $request->odometer,
        ]);

        // Update odometer kendaraan jika ada yang lebih tinggi
        $maxOdometer = PengisianBbm::where('kendaraan_id', $kendaraan->id)->max('odometer');
        if ($maxOdometer && $maxOdometer > $kendaraan->odometer_terakhir) {
            $kendaraan->update(['odometer_terakhir' => $maxOdometer]);
        }

        // Hitung ulang km_per_liter untuk seluruh catatan pengisian
        $this->recalculateKmPerLiter($kendaraan->id);

        // Catat audit log aktivitas
        LogAktivitas::catat(
            $kendaraan->id,
            'BBM',
            'edit',
            "Mengubah catatan pengisian BBM tanggal " . $bbm->tanggal->format('d/m/Y'),
            $bbm->id
        );

        return redirect()->route('kendaraan.bbm.index', $kendaraan)
            ->with('success', 'Catatan pengisian BBM berhasil diperbarui.');
    }

    /**
     * Menghapus catatan pengisian BBM (Soft Delete) dan menghitung ulang efisiensi.
     */
    public function destroy(Kendaraan $kendaraan, PengisianBbm $bbm): RedirectResponse
    {
        // Cek otorisasi role
        $akses = $this->getAkses($kendaraan);
        if (! $akses || ! in_array($akses->role, ['Owner', 'Editor'])) {
            abort(403);
        }

        if ($bbm->kendaraan_id !== $kendaraan->id) {
            abort(404);
        }

        $bbmId   = $bbm->id;
        $tanggal = $bbm->tanggal ? $bbm->tanggal->format('d/m/Y') : '-';
        $bbm->delete();

        // Hitung ulang km_per_liter setelah baris dihapus
        $this->recalculateKmPerLiter($kendaraan->id);

        // Catat audit log aktivitas
        LogAktivitas::catat(
            $kendaraan->id,
            'BBM',
            'hapus',
            "Menghapus catatan pengisian BBM tanggal {$tanggal}",
            $bbmId
        );

        return redirect()->route('kendaraan.bbm.index', $kendaraan)
            ->with('success', 'Catatan pengisian BBM berhasil dihapus.');
    }

    /**
     * Recalculate km_per_liter untuk seluruh baris pengisian BBM pada suatu kendaraan.
     * Mengurutkan berdasarkan odometer ascending (kemudian tanggal ascending).
     */
    private function recalculateKmPerLiter(string $kendaraanId): void
    {
        $allPengisian = PengisianBbm::where('kendaraan_id', $kendaraanId)
            ->orderBy('odometer', 'asc')
            ->orderBy('tanggal', 'asc')
            ->orderBy('created_at', 'asc')
            ->get();

        $previousOdometer = null;

        foreach ($allPengisian as $index => $pengisian) {
            if ($index === 0 || $previousOdometer === null) {
                // Pengisian pertama: tidak ada pembanding odometer sebelumnya
                $pengisian->update(['km_per_liter' => null]);
            } else {
                $selisihKm = $pengisian->odometer - $previousOdometer;

                if ($selisihKm > 0 && $pengisian->liter > 0) {
                    $kmPerLiter = round($selisihKm / $pengisian->liter, 2);
                    $pengisian->update(['km_per_liter' => $kmPerLiter]);
                } else {
                    $pengisian->update(['km_per_liter' => null]);
                }
            }

            $previousOdometer = $pengisian->odometer;
        }
    }

    /**
     * Menentukan label, warna badge, dan kode komparasi efisiensi bulan ini vs bulan lalu.
     */
    private function determineStatusEfisiensi(?float $avgBulanIni, ?float $avgBulanLalu): array
    {
        if ($avgBulanIni === null || $avgBulanLalu === null) {
            return [
                'code'   => 'sama',
                'label'  => 'Belum Ada Data Pembanding',
                'color'  => 'gray',
                'detail' => 'Butuh data pengisian 2 bulan untuk komparasi',
            ];
        }

        $diff = round($avgBulanIni - $avgBulanLalu, 2);

        if ($diff > 0) {
            return [
                'code'   => 'efisien',
                'label'  => 'Lebih Efisien',
                'color'  => 'green',
                'detail' => '+' . number_format($diff, 2) . ' km/liter dibanding bulan lalu',
            ];
        }

        if ($diff < 0) {
            return [
                'code'   => 'boros',
                'label'  => 'Kurang Efisien',
                'color'  => 'red',
                'detail' => number_format($diff, 2) . ' km/liter dibanding bulan lalu',
            ];
        }

        return [
            'code'   => 'sama',
            'label'  => 'Sama',
            'color'  => 'navy',
            'detail' => 'Efisiensi sama dengan bulan lalu',
        ];
    }

    /**
     * Helper: Ambil baris akses user ke kendaraan ini dari tabel akses_kendaraan
     */
    private function getAkses(Kendaraan $kendaraan): ?AksesKendaraan
    {
        return AksesKendaraan::where('kendaraan_id', $kendaraan->id)
            ->where('user_id', Auth::id())
            ->first();
    }
}
