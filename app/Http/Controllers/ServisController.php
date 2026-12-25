<?php

namespace App\Http\Controllers;

use App\Models\AksesKendaraan;
use App\Models\JadwalServis;
use App\Models\Kendaraan;
use App\Models\LogAktivitas;
use App\Models\RiwayatServis;
use App\Services\OdometerReminderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ServisController extends Controller
{
    public function index(Kendaraan $kendaraan): View
    {
        $akses = $this->getAkses($kendaraan);
        if (! $akses || ! in_array($akses->role, ['Owner', 'Editor', 'Viewer'])) {
            abort(403, 'Anda tidak memiliki akses ke kendaraan ini.');
        }

        session(['kendaraan_aktif_id' => $kendaraan->id]);

        $jadwalList = JadwalServis::where('kendaraan_id', $kendaraan->id)
            ->orderBy('jenis_komponen')
            ->get();

        $riwayatList = RiwayatServis::where('kendaraan_id', $kendaraan->id)
            ->orderBy('tanggal', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        $komponenDefaults = ['Oli Mesin', 'Aki', 'Ban', 'Filter Udara', 'Busi', 'Rem', 'Oli Transmisi', 'Radiator / Coolant'];

        return view('servis.index', compact('kendaraan', 'akses', 'jadwalList', 'riwayatList', 'komponenDefaults'));
    }

    public function create(Kendaraan $kendaraan): View
    {
        $akses = $this->getAkses($kendaraan);
        if (! $akses || ! in_array($akses->role, ['Owner', 'Editor'])) {
            abort(403, 'Anda tidak memiliki hak untuk menambah riwayat servis.');
        }

        session(['kendaraan_aktif_id' => $kendaraan->id]);

        $komponenDefaults = ['Oli Mesin', 'Aki', 'Ban', 'Filter Udara', 'Busi', 'Rem', 'Oli Transmisi', 'Radiator / Coolant', 'Lainnya'];
        $jadwalKomponen = JadwalServis::where('kendaraan_id', $kendaraan->id)->pluck('jenis_komponen')->toArray();
        $komponenList = array_unique(array_merge($komponenDefaults, $jadwalKomponen));

        return view('servis.create', compact('kendaraan', 'akses', 'komponenList'));
    }

    public function store(Request $request, Kendaraan $kendaraan): RedirectResponse
    {
        $akses = $this->getAkses($kendaraan);
        if (! $akses || ! in_array($akses->role, ['Owner', 'Editor'])) {
            abort(403);
        }

        $request->validate([
            'jenis_servis' => ['required', 'string', 'max:255'],
            'tanggal'      => ['required', 'date'],
            'odometer'     => ['required', 'integer', 'min:0'],
            'biaya'        => ['required', 'numeric', 'min:0'],
            'bengkel'      => ['nullable', 'string', 'max:255'],
            'catatan'      => ['nullable', 'string'],
        ]);

        $servis = RiwayatServis::create([
            'kendaraan_id' => $kendaraan->id,
            'jenis_servis' => $request->jenis_servis,
            'tanggal'      => $request->tanggal,
            'odometer'     => $request->odometer,
            'biaya'        => $request->biaya,
            'bengkel'      => $request->bengkel,
            'catatan'      => $request->catatan,
        ]);

        // Auto-update odometer kendaraan jika lebih tinggi
        $odometerLama = (int) $kendaraan->odometer_terakhir;
        $odometerBaru = (int) $request->odometer;
        if ($odometerBaru > $odometerLama) {
            $kendaraan->update(['odometer_terakhir' => $odometerBaru]);
        }

        // Sinkronkan jadwal_servis terlebih dahulu agar komponen yang baru diservis tidak memicu warning palsu
        $this->syncJadwalServis($kendaraan->id, $request->jenis_servis);

        // Evaluasi jadwal servis komponen lain & lonjakan odometer setelah sync
        $warnings = $odometerBaru > $odometerLama
            ? OdometerReminderService::cekSetelahUpdate($kendaraan, $odometerLama, $odometerBaru)
            : [];

        // Catat audit log aktivitas
        LogAktivitas::catat(
            $kendaraan->id,
            'Servis',
            'tambah',
            "Menambahkan riwayat servis '{$servis->jenis_servis}' (Rp " . number_format($servis->biaya, 0, ',', '.') . ")",
            $servis->id
        );

        $redirect = redirect()->route('kendaraan.servis.index', $kendaraan)
            ->with('success', 'Riwayat servis berhasil ditambahkan.');

        if (! empty($warnings)) {
            $redirect->with('warnings', $warnings);
        }

        return $redirect;
    }

    public function edit(Kendaraan $kendaraan, RiwayatServis $servis): View
    {
        $akses = $this->getAkses($kendaraan);
        if (! $akses || ! in_array($akses->role, ['Owner', 'Editor'])) {
            abort(403);
        }

        if ($servis->kendaraan_id !== $kendaraan->id) {
            abort(404);
        }

        session(['kendaraan_aktif_id' => $kendaraan->id]);

        $komponenDefaults = ['Oli Mesin', 'Aki', 'Ban', 'Filter Udara', 'Busi', 'Rem', 'Oli Transmisi', 'Radiator / Coolant', 'Lainnya'];
        $jadwalKomponen = JadwalServis::where('kendaraan_id', $kendaraan->id)->pluck('jenis_komponen')->toArray();
        $komponenList = array_unique(array_merge($komponenDefaults, $jadwalKomponen));

        return view('servis.edit', compact('kendaraan', 'servis', 'akses', 'komponenList'));
    }

    public function update(Request $request, Kendaraan $kendaraan, RiwayatServis $servis): RedirectResponse
    {
        $akses = $this->getAkses($kendaraan);
        if (! $akses || ! in_array($akses->role, ['Owner', 'Editor'])) {
            abort(403);
        }

        if ($servis->kendaraan_id !== $kendaraan->id) {
            abort(404);
        }

        $request->validate([
            'jenis_servis' => ['required', 'string', 'max:255'],
            'tanggal'      => ['required', 'date'],
            'odometer'     => ['required', 'integer', 'min:0'],
            'biaya'        => ['required', 'numeric', 'min:0'],
            'bengkel'      => ['nullable', 'string', 'max:255'],
            'catatan'      => ['nullable', 'string'],
        ]);

        $oldJenisServis = $servis->jenis_servis;

        $servis->update([
            'jenis_servis' => $request->jenis_servis,
            'tanggal'      => $request->tanggal,
            'odometer'     => $request->odometer,
            'biaya'        => $request->biaya,
            'bengkel'      => $request->bengkel,
            'catatan'      => $request->catatan,
        ]);

        // Recalculate max odometer untuk kendaraan jika perlu
        $odometerLama = (int) $kendaraan->odometer_terakhir;
        $maxOdometer  = (int) RiwayatServis::where('kendaraan_id', $kendaraan->id)->max('odometer');
        if ($maxOdometer > $odometerLama) {
            $kendaraan->update(['odometer_terakhir' => $maxOdometer]);
        }

        // Recalculate jadwal servis lama & baru sebelum evaluasi warning
        $this->syncJadwalServis($kendaraan->id, $oldJenisServis);
        if ($oldJenisServis !== $request->jenis_servis) {
            $this->syncJadwalServis($kendaraan->id, $request->jenis_servis);
        }

        // Evaluasi jadwal servis & lonjakan odometer jika odometer meningkat
        $warnings = $maxOdometer > $odometerLama
            ? OdometerReminderService::cekSetelahUpdate($kendaraan, $odometerLama, $maxOdometer)
            : [];

        // Catat audit log aktivitas
        LogAktivitas::catat(
            $kendaraan->id,
            'Servis',
            'edit',
            "Mengubah data riwayat servis '{$servis->jenis_servis}'",
            $servis->id
        );

        $redirect = redirect()->route('kendaraan.servis.index', $kendaraan)
            ->with('success', 'Riwayat servis berhasil diperbarui.');

        if (! empty($warnings)) {
            $redirect->with('warnings', $warnings);
        }

        return $redirect;
    }

    public function destroy(Kendaraan $kendaraan, RiwayatServis $servis): RedirectResponse
    {
        $akses = $this->getAkses($kendaraan);
        if (! $akses || ! in_array($akses->role, ['Owner', 'Editor'])) {
            abort(403);
        }

        if ($servis->kendaraan_id !== $kendaraan->id) {
            abort(404);
        }

        $jenisServis = $servis->jenis_servis;
        $servisId    = $servis->id;
        $servis->delete();

        // Sync jadwal servis setelah penghapusan
        $this->syncJadwalServis($kendaraan->id, $jenisServis);

        // Catat audit log aktivitas
        LogAktivitas::catat(
            $kendaraan->id,
            'Servis',
            'hapus',
            "Menghapus riwayat servis '{$jenisServis}'",
            $servisId
        );

        return redirect()->route('kendaraan.servis.index', $kendaraan)
            ->with('success', 'Riwayat servis berhasil dihapus.');
    }

    /**
     * Update servis_terakhir & odometer_servis_terakhir pada jadwal_servis berbasis riwayat servis terbaru
     */
    private function syncJadwalServis(string $kendaraanId, string $jenisKomponen): void
    {
        $jadwal = JadwalServis::where('kendaraan_id', $kendaraanId)
            ->where('jenis_komponen', $jenisKomponen)
            ->first();

        if (! $jadwal) {
            return;
        }

        $latestServis = RiwayatServis::where('kendaraan_id', $kendaraanId)
            ->where('jenis_servis', $jenisKomponen)
            ->orderBy('tanggal', 'desc')
            ->orderBy('odometer', 'desc')
            ->first();

        if ($latestServis) {
            $jadwal->update([
                'servis_terakhir'          => $latestServis->tanggal,
                'odometer_servis_terakhir' => $latestServis->odometer,
            ]);
        } else {
            $jadwal->update([
                'servis_terakhir'          => null,
                'odometer_servis_terakhir' => null,
            ]);
        }
    }

    private function getAkses(Kendaraan $kendaraan): ?AksesKendaraan
    {
        return AksesKendaraan::where('kendaraan_id', $kendaraan->id)
            ->where('user_id', Auth::id())
            ->first();
    }
}
