<?php
namespace App\Notifications;

use App\Models\Kendaraan;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class UndanganKendaraan extends Notification
{
    use Queueable;

    public function __construct(
        public Kendaraan $kendaraan,
        public string $role,
        public ?string $emailBelumDaftar = null
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $url = $this->emailBelumDaftar
            ? route('register')
            : route('kendaraan.show', $this->kendaraan);

        $pesan = $this->emailBelumDaftar
            ? 'Anda diundang untuk memantau kendaraan. Silakan daftar terlebih dahulu.'
            : 'Anda mendapatkan akses ke kendaraan berikut.';

        return (new MailMessage)
            ->subject("Undangan Akses Kendaraan — {$this->kendaraan->nama_kendaraan}")
            ->greeting('Halo!')
            ->line($pesan)
            ->line("Kendaraan: **{$this->kendaraan->nama_kendaraan}** ({$this->kendaraan->plat_nomor})")
            ->line("Role Anda: **{$this->role}**")
            ->action('Buka Kendaraan', $url)
            ->line('Terima kasih telah menggunakan Karvio.');
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'kendaraan_id'   => $this->kendaraan->id,
            'kendaraan_nama' => $this->kendaraan->nama_kendaraan,
            'plat_nomor'     => $this->kendaraan->plat_nomor,
            'role'           => $this->role,
            'pesan'          => "Anda mendapat akses sebagai {$this->role} untuk kendaraan {$this->kendaraan->nama_kendaraan}.",
        ];
    }

    public function toArray(object $notifiable): array
    {
        return $this->toDatabase($notifiable);
    }
}
