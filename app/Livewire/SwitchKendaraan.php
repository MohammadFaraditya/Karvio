<?php
namespace App\Livewire;

use App\Models\AksesKendaraan;
use App\Models\Kendaraan;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class SwitchKendaraan extends Component
{
    public string $aktifId       = '';
    public array $kendaraanList  = [];
    public array $aktifKendaraan = [];

    public function mount(): void
    {
        $this->loadKendaraan();

        $this->aktifId = session('kendaraan_aktif_id', '');

        // Auto-set jika belum ada di session tapi punya kendaraan
        if (! $this->aktifId && count($this->kendaraanList) > 0) {
            $this->aktifId = $this->kendaraanList[0]['id'];
            session(['kendaraan_aktif_id' => $this->aktifId]);
        }

        $this->setAktifKendaraan();
    }

    public function loadKendaraan(): void
    {
        $ids = AksesKendaraan::where('user_id', Auth::id())->pluck('kendaraan_id');

        $this->kendaraanList = Kendaraan::whereIn('id', $ids)
            ->get(['id', 'nama_kendaraan', 'plat_nomor', 'merk', 'model'])
            ->toArray();
    }

    public function setAktifKendaraan(): void
    {
        $this->aktifKendaraan = collect($this->kendaraanList)
            ->firstWhere('id', $this->aktifId) ?? [];
    }

    public function switch(string $id): void
    {
            $akses = AksesKendaraan::where('user_id', Auth::id())
                ->where('kendaraan_id', $id)
                ->exists();

            if (! $akses) {
                return;
            }

            $this->aktifId = $id;
            session(['kendaraan_aktif_id' => $id]);
            $this->setAktifKendaraan();

            $this->dispatch('kendaraan-switched', id: $id);
    }

    public function render()
    {
        return view('livewire.switch-kendaraan');
    }
}
