<?php

namespace App\Console\Commands;

use App\Models\Kendaraan;
use App\Notifications\PengingatPajakNotification;
use App\Notifications\PengingatServisNotification;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Command CekPengingatKendaraan - Scheduled task harian untuk mengecek jadwal servis dan jatuh tempo pajak kendaraan.
 */
class CekPengingatKendaraan extends Command
{
    /**
     * Nama dan signature command di terminal
     *
     * @var string
     */
    protected $signature = 'karvi:cek-pengingat';

    /**
     * Deskripsi command
     *
     * @var string
     */
    protected $description = 'Memeriksa jadwal servis dan jatuh tempo pajak seluruh kendaraan, lalu mengirimkan notifikasi jika memenuhi threshold.';

    /**
     * Eksekusi logika command
     */
    public function handle(): int
    {
        $this->info('Memulai pemeriksaan jadwal servis & pajak kendaraan...');

        $kendaraanList = Kendaraan::with(['jadwalServis', 'dataPajak', 'aksesKendaraan.user'])->get();

        $jumlahNotifServis = 0;
        $jumlahNotifPajak  = 0;

        foreach ($kendaraanList as $kendaraan) {
            // Dapatkan seluruh user anggota yang memiliki role Owner atau Editor untuk kendaraan ini
            $anggotaAkses = $kendaraan->aksesKendaraan->whereIn('role', ['Owner', 'Editor']);

            if ($anggotaAkses->isEmpty()) {
                continue;
            }

            // 1. CEK JADWAL SERVIS KOMPONEN
            foreach ($kendaraan->jadwalServis as $jadwal) {
                $status = $jadwal->getStatusIndikator($kendaraan->odometer_terakhir);

                // Kirim notifikasi jika status 'danger' (sudah lewat) atau 'warning' (mendekati: <= 500 km / <= 14 hari)
                if (in_array($status['code'], ['danger', 'warning'])) {
                    // Cek pencegahan spam: pastikan notifikasi untuk komponen ini belum pernah dikirim dalam 3 hari terakhir
                    $alreadyNotified = DB::table('notifications')
                        ->where('data->kendaraan_id', $kendaraan->id)
                        ->where('data->komponen', $jadwal->jenis_komponen)
                        ->where('created_at', '>=', now()->subDays(3))
                        ->exists();

                    if (! $alreadyNotified) {
                        foreach ($anggotaAkses as $akses) {
                            if ($akses->user) {
                                $akses->user->notify(new PengingatServisNotification($kendaraan, $jadwal, $status));
                                $jumlahNotifServis++;
                            }
                        }
                    }
                }
            }

            // 2. CEK JATUH TEMPO PAJAK KENDARAAN
            foreach ($kendaraan->dataPajak as $pajak) {
                $statusPajak = $pajak->status_indikator;

                // Kirim notifikasi jika status 'danger' (sudah lewat) atau 'warning' (mendekati: <= 30 hari)
                if (in_array($statusPajak['code'], ['danger', 'warning'])) {
                    // Cek pencegahan spam: pastikan notifikasi untuk pajak ini belum pernah dikirim dalam 7 hari terakhir
                    $alreadyNotified = DB::table('notifications')
                        ->where('data->kendaraan_id', $kendaraan->id)
                        ->where('data->jenis_pajak', $pajak->jenis_pajak)
                        ->where('created_at', '>=', now()->subDays(7))
                        ->exists();

                    if (! $alreadyNotified) {
                        foreach ($anggotaAkses as $akses) {
                            if ($akses->user) {
                                $akses->user->notify(new PengingatPajakNotification($kendaraan, $pajak, $statusPajak));
                                $jumlahNotifPajak++;
                            }
                        }
                    }
                }
            }
        }

        $this->info("Pemeriksaan selesai. Berhasil mengirim {$jumlahNotifServis} notifikasi servis dan {$jumlahNotifPajak} notifikasi pajak.");

        return Command::SUCCESS;
    }
}
