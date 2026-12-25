<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kendaraan;
use Illuminate\Http\Request;

class AdminKendaraanController extends Controller
{
    public function index(Request $request)
    {
        $query = Kendaraan::query()->with('owner');

        if ($request->filled('cari')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama_kendaraan', 'like', '%' . $request->cari . '%')
                    ->orWhere('plat_nomor', 'like', '%' . $request->cari . '%');
            });
        }

        $kendaraan = $query->orderBy('created_at', 'desc')->paginate(15)->withQueryString();

        return view('admin.kendaraan.index', compact('kendaraan'));
    }

    public function show(Kendaraan $kendaraan)
    {
        $kendaraan->load(['owner', 'aksesKendaraan.user', 'riwayatServis', 'pengisianBbm']);

        return view('admin.kendaraan.show', compact('kendaraan'));
    }

    public function destroy(Kendaraan $kendaraan)
    {
        $kendaraan->delete();

        return back()->with('success', "Kendaraan {$kendaraan->nama_kendaraan} berhasil dihapus.");
    }
}
