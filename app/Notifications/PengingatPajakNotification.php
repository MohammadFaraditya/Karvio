<?php

namespace App\Notifications;

use App\Models\DataPajak;
use App\Models\Kendaraan;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Class PengingatPajakNotification - Mengirimkan notifikasi pengingat jatuh tempo pajak kendaraan (via Email & In-App Database).
 */
class PengingatPajakNotification extends Notification
{
    use Queueable;

    /**
     * Instance model Kendaraan
     *
     * @var Kendaraan
     */
    public Kendaraan $kendaraan;

    /**
     * Instance model DataPajak
     *
     * @var DataPajak
     */
    public DataPajak $dataPajak;

    /**
     * Detail status pengingat pajak (label, sisa hari, dll)
     *
     * @var array
     */
    public array $detailPengingat;

    /**
     * Membuat instance notification baru
     *
     * @param Kendaraan $kendaraan
     * @param DataPajak $dataPajak
     * @param array $detailPengingat
     */
    public function __construct(Kendaraan $kendaraan, DataPajak $dataPajak, array $detailPengingat)
    {
        $this->kendaraan       = $kendaraan;
        $this->dataPajak       = $dataPajak;
        $this->detailPengingat = $detailPengingat;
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
        $jenisPajak    = $this->dataPajak->jenis_pajak;
        $jatuhTempo    = $this->dataPajak->tanggal_jatuh_tempo->format('d M Y');
        $detail        = $this->detailPengingat['detail'] ?? '';

        return (new MailMessage)
            ->subject("📋 Pengingat Pajak: {$namaKendaraan} ({$platNomor}) - {$jenisPajak}")
            ->greeting("Halo {$notifiable->nama},")
            ->line("Kewajiban **Pajak {$jenisPajak}** untuk kendaraan **{$namaKendaraan}** ({$platNomor}) akan/telah jatuh tempo pada **{$jatuhTempo}**.")
            ->line("Status kewajiban: **{$this->detailPengingat['label']}** ({$detail}).")
            ->action('Lihat Detail Pajak', route('kendaraan.pajak.index', $this->kendaraan->id))
            ->line('Bayar pajak tepat waktu untuk mengindari denda administratif.');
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
            'tipe'           => 'pajak',
            'kendaraan_id'   => $this->kendaraan->id,
            'nama_kendaraan' => $this->kendaraan->nama_kendaraan,
            'plat_nomor'     => $this->kendaraan->plat_nomor,
            'jenis_pajak'    => $this->dataPajak->jenis_pajak,
            'pesan'          => "Pajak {$this->dataPajak->jenis_pajak} untuk {$this->kendaraan->nama_kendaraan} ({$this->kendaraan->plat_nomor}): {$this->detailPengingat['detail']} (Jatuh tempo {$this->dataPajak->tanggal_jatuh_tempo->format('d M Y')}).",
            'url'            => route('kendaraan.pajak.index', $this->kendaraan->id),
        ];
    }
}
