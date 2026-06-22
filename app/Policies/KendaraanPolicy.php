<?php
namespace App\Policies;

use App\Models\AksesKendaraan;
use App\Models\Kendaraan;
use App\Models\User;

class KendaraanPolicy
{
    /**
     * Ambil role user untuk kendaraan tertentu
     */
    private function getRole(User $user, Kendaraan $kendaraan): ?string
    {
        return AksesKendaraan::where('user_id', $user->id)
            ->where('kendaraan_id', $kendaraan->id)
            ->value('role');
    }

    /**
     * view → Owner, Editor, Viewer
     */
    public function view(User $user, Kendaraan $kendaraan): bool
    {
        return in_array($this->getRole($user, $kendaraan), ['Owner', 'Editor', 'Viewer']);
    }

    /**
     * create → semua user yang login bisa buat kendaraan baru
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * update → Owner, Editor
     */
    public function update(User $user, Kendaraan $kendaraan): bool
    {
        return in_array($this->getRole($user, $kendaraan), ['Owner', 'Editor']);
    }

    /**
     * delete → Owner saja
     */
    public function delete(User $user, Kendaraan $kendaraan): bool
    {
        return $this->getRole($user, $kendaraan) === 'Owner';
    }

    /**
     * manageMembers → Owner saja
     */
    public function manageMembers(User $user, Kendaraan $kendaraan): bool
    {
        return $this->getRole($user, $kendaraan) === 'Owner';
    }

    /**
     * updateOdometer → Owner, Editor
     */
    public function updateOdometer(User $user, Kendaraan $kendaraan): bool
    {
        return in_array($this->getRole($user, $kendaraan), ['Owner', 'Editor']);
    }
}
