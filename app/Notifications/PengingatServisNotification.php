<?php

namespace App\Notifications;

use App\Models\JadwalServis;
use App\Models\Kendaraan;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Class PengingatServisNotification - Mengirimkan notifikasi pengingat jadwal servis berkala kendaraan (via Email & In-App Database).
 */
class PengingatServisNotification extends Notification
{
    use Queueable;

    /**
     * Instance model Kendaraan
     *
     * @var Kendaraan
     */
    public Kendaraan $kendaraan;

    /**
     * Instance model JadwalServis
     *
     * @var JadwalServis
     */
    public JadwalServis $jadwalServis;

    /**
     * Detail pesan pengingat (status, sisa km, sisa hari)
     *
     * @var array
     */
    public array $detailPengingat;

    /**
     * Membuat instance notification baru
     *
     * @param Kendaraan $kendaraan
     * @param JadwalServis $jadwalServis
     * @param array $detailPengingat
     */
    public function __construct(Kendaraan $kendaraan, JadwalServis $jadwalServis, array $detailPengingat)
    {
        $this->kendaraan        = $kendaraan;
        $this->jadwalServis     = $jadwalServis;
        $this->detailPengingat  = $detailPengingat;
    }

    /**
     * Menentukan channel pengiriman notifikasi (mail dan/atau database)
     *
     * @param mixed $notifiable
     * @return array<int, string>
     */
    public function via(mixed $notifiable): array
    {
        $channels = ['database'];

        // Kirim email jika preferensi notif_email pada user bernilai true
        if (isset($notifiable->notif_email) && $notifiable->notif_email) {
            $channels[] = 'mail';
        }

        return $channels;
    }

    /**
     * Format notifikasi pesan Email
     *
     * @param mixed $notifiable
     * @return MailMessage
     */
    public function toMail(mixed $notifiable): MailMessage
    {
        $namaKendaraan = $this->kendaraan->nama_kendaraan;
        $platNomor     = $this->kendaraan->plat_nomor;
        $komponen      = $this->jadwalServis->jenis_komponen;
        $detail        = $this->detailPengingat['detail'] ?? '';

        return (new MailMessage)
            ->subject("🔧 Pengingat Servis: {$namaKendaraan} ({$platNomor}) - {$komponen}")
            ->greeting("Halo {$notifiable->nama},")
            ->line("Kendaraan Anda **{$namaKendaraan}** ({$platNomor}) memerlukan perawatan pada komponen **{$komponen}**.")
            ->line("Status indikator: **{$this->detailPengingat['label']}** ({$detail}).")
            ->action('Lihat Detail Servis', route('kendaraan.servis.index', $this->kendaraan->id))
            ->line('Lakukan servis secara berkala untuk menjaga kondisi kendaraan Anda tetap prima.');
    }

    /**
     * Format payload yang disimpan ke tabel notifications (In-App Database)
     *
     * @param mixed $notifiable
     * @return array<string, mixed>
     */
    public function toArray(mixed $notifiable): array
    {
        return [
            'tipe'           => 'servis',
            'kendaraan_id'   => $this->kendaraan->id,
            'nama_kendaraan' => $this->kendaraan->nama_kendaraan,
            'plat_nomor'     => $this->kendaraan->plat_nomor,
            'komponen'       => $this->jadwalServis->jenis_komponen,
            'pesan'          => "Servis {$this->jadwalServis->jenis_komponen} untuk {$this->kendaraan->nama_kendaraan} ({$this->kendaraan->plat_nomor}): {$this->detailPengingat['detail']}.",
            'url'            => route('kendaraan.servis.index', $this->kendaraan->id),
        ];
    }
}
