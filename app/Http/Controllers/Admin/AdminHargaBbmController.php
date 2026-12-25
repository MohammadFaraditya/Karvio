<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HargaBbm;
use Illuminate\Http\Request;

/**
 * AdminHargaBbmController - Mengelola master data harga BBM global oleh Super Admin.
 */
class AdminHargaBbmController extends Controller
{
    /**
     * Menampilkan daftar riwayat harga BBM global yang diurutkan dari tanggal berlaku terbaru.
     */
    public function index()
    {
        $hargaBbm = HargaBbm::withCount(['pengisianBbm as transaksi_count' => function ($query) {
            $query->withTrashed();
        }])->orderBy('tanggal_berlaku', 'desc')->paginate(15);

        return view('admin.harga-bbm.index', compact('hargaBbm'));
    }

    /**
     * Menambahkan data master harga BBM baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'jenis_bbm'       => 'required|string|max:50',
            'harga_per_liter' => 'required|numeric|min:1',
            'tanggal_berlaku' => 'required|date',
        ]);

        HargaBbm::create($validated);

        return back()->with('success', 'Harga BBM berhasil ditambahkan.');
    }

    /**
     * Menghapus master harga BBM jika belum dipakai oleh transaksi pengisian BBM mana pun.
     */
    public function destroy(HargaBbm $hargaBbm)
    {
        // Cegah error foreign key constraint jika harga BBM masih direferensikan transaksi (termasuk soft deleted)
        if ($hargaBbm->pengisianBbm()->withTrashed()->exists()) {
            return back()->with('error', 'Harga BBM tidak dapat dihapus karena sudah digunakan pada riwayat pengisian BBM.');
        }

        $hargaBbm->delete();

        return back()->with('success', 'Data harga BBM berhasil dihapus.');
    }
}
