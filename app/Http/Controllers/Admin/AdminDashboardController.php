<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kendaraan;
use App\Models\PengisianBbm;
use App\Models\RiwayatServis;
use App\Models\User;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_user'          => User::count(),
            'total_kendaraan'     => Kendaraan::count(),
            'total_servis'        => RiwayatServis::count(),
            'total_pengisian_bbm' => PengisianBbm::count(),
            'user_baru_bulan_ini' => User::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)->count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
