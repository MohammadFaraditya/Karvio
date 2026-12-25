<?php

namespace App\Services;

use App\Models\Kendaraan;
use App\Notifications\PengingatServisNotification;
use Illuminate\Support\Facades\DB;

/**
 * Service OdometerReminderService - Mengevaluasi jadwal servis dan lonjakan odometer setiap kali odometer kendaraan meningkat.
 */
class OdometerReminderService
{
    /**
     * Batas selisih lonjakan odometer dalam sekali input yang memicu peringatan pemeriksaan servis / salah ketik.
     */
    public const BATAS_LONJAKAN_KM = 3000;

    /**
     * Evaluasi kondisi servis dan lonjakan odometer setelah odometer kendaraan bertambah.
     * Mengirim notifikasi in-app/email untuk komponen mendekati/lewat jadwal (dengan anti-spam 3 hari)
     * serta mengembalikan daftar pesan peringatan untuk ditampilkan sebagai banner di UI.
     *
     * @param  Kendaraan  $kendaraan     Model kendaraan yang odometernya baru diperbarui
     * @param  int        $odometerLama  Nilai odometer sebelum pembaruan
     * @param  int        $odometerBaru  Nilai odometer setelah pembaruan
     * @return array<int, string> Daftar pesan peringatan untuk pengguna
     */
    public static function cekSetelahUpdate(Kendaraan $kendaraan, int $odometerLama, int $odometerBaru): array
    {
        $warnings = [];
        $selisih  = $odometerBaru - $odometerLama;

        // Jika tidak ada kenaikan odometer, tidak perlu evaluasi ulang
        if ($selisih <= 0) {
            return $warnings;
        }

        // Ambil relasi jadwal servis dan anggota yang berhak menerima pengingat (Owner/Editor)
        $kendaraan->load(['jadwalServis', 'aksesKendaraan.user']);
        $anggotaAkses = $kendaraan->aksesKendaraan->whereIn('role', ['Owner', 'Editor']);

        $adaJadwalTerpicu = false;

        foreach ($kendaraan->jadwalServis as $jadwal) {
            $status = $jadwal->getStatusIndikator($odometerBaru);

            // Hanya tindak lanjuti komponen berstatus danger (Sudah Lewat) atau warning (Mendekati Jadwal)
            if (! in_array($status['code'], ['danger', 'warning'], true)) {
                continue;
            }

            $adaJadwalTerpicu = true;
            $warnings[] = "Servis {$jadwal->jenis_komponen}: {$status['label']} ({$status['detail']}).";

            // Anti-spam: jangan kirim notifikasi berulang untuk komponen yang sama dalam 3 hari terakhir
            $alreadyNotified = DB::table('notifications')
                ->where('data->kendaraan_id', $kendaraan->id)
                ->where('data->komponen', $jadwal->jenis_komponen)
                ->where('created_at', '>=', now()->subDays(3))
                ->exists();

            if (! $alreadyNotified) {
                foreach ($anggotaAkses as $akses) {
                    if ($akses->user) {
                        $akses->user->notify(new PengingatServisNotification($kendaraan, $jadwal, $status));
                    }
                }
            }
        }

        // Peringatan tambahan jika lonjakan odometer melebihi batas (> 3.000 km) dalam sekali input
        if ($selisih > self::BATAS_LONJAKAN_KM) {
            $selisihFmt = number_format($selisih, 0, ',', '.');
            if ($adaJadwalTerpicu) {
                $warnings[] = "Odometer melonjak +{$selisihFmt} km dari input sebelumnya. Pastikan angka yang dimasukkan sudah benar.";
            } else {
                $warnings[] = "Odometer melonjak +{$selisihFmt} km dari input sebelumnya (melebihi "
                    . number_format(self::BATAS_LONJAKAN_KM, 0, ',', '.')
                    . " km). Pastikan angka sudah benar dan pertimbangkan jadwal servis berkala.";
            }
        }

        return $warnings;
    }
}
