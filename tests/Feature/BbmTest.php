<?php

namespace Tests\Feature;

use App\Models\AksesKendaraan;
use App\Models\HargaBbm;
use App\Models\Kendaraan;
use App\Models\PengisianBbm;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Class BbmTest - Feature test untuk modul pengisian bahan bakar dan otorisasi role Viewer.
 */
class BbmTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test owner dapat mencatat pengisian BBM dan mengkalkulasi volume liter
     */
    public function test_owner_can_add_bbm_entry(): void
    {
        $owner = User::factory()->create();

        $kendaraan = Kendaraan::create([
            'owner_id'          => $owner->id,
            'nama_kendaraan'    => 'Honda Brio',
            'merk'              => 'Honda',
            'model'             => 'Brio',
            'tahun'             => 2022,
            'plat_nomor'        => 'B 7777 MNO',
            'odometer_terakhir' => 10000,
        ]);

        AksesKendaraan::create([
            'user_id'      => $owner->id,
            'kendaraan_id' => $kendaraan->id,
            'role'         => 'Owner',
        ]);

        $hargaBbm = HargaBbm::create([
            'jenis_bbm'       => 'Pertalite',
            'harga_per_liter' => 10000,
            'tanggal_berlaku' => '2026-01-01',
        ]);

        $response = $this->actingAs($owner)->post(route('kendaraan.bbm.store', $kendaraan), [
            'harga_bbm_id' => $hargaBbm->id,
            'tanggal'      => '2026-08-01',
            'total_harga'  => 100000,
            'odometer'     => 10250,
        ]);

        $response->assertRedirect(route('kendaraan.bbm.index', $kendaraan));

        // Liter terhitung: 100.000 / 10.000 = 10.00 Liter
        $this->assertDatabaseHas('pengisian_bbm', [
            'kendaraan_id' => $kendaraan->id,
            'total_harga'  => 100000,
            'liter'        => 10.00,
            'odometer'     => 10250,
        ]);
    }

    /**
     * Test Viewer ditolak (403 Forbidden) saat mencoba mutasi pengisian BBM
     */
    public function test_viewer_cannot_mutate_bbm(): void
    {
        $owner  = User::factory()->create();
        $viewer = User::factory()->create();

        $kendaraan = Kendaraan::create([
            'owner_id'          => $owner->id,
            'nama_kendaraan'    => 'Suzuki Ertiga',
            'merk'              => 'Suzuki',
            'model'             => 'Ertiga',
            'tahun'             => 2021,
            'plat_nomor'        => 'B 3333 PQR',
            'odometer_terakhir' => 18000,
        ]);

        AksesKendaraan::create([
            'user_id'      => $viewer->id,
            'kendaraan_id' => $kendaraan->id,
            'role'         => 'Viewer',
        ]);

        $hargaBbm = HargaBbm::create([
            'jenis_bbm'       => 'Pertamax',
            'harga_per_liter' => 13500,
            'tanggal_berlaku' => '2026-01-01',
        ]);

        $bbm = PengisianBbm::create([
            'kendaraan_id' => $kendaraan->id,
            'harga_bbm_id' => $hargaBbm->id,
            'tanggal'      => '2026-07-15',
            'total_harga'  => 135000,
            'liter'        => 10,
            'odometer'     => 18000,
        ]);

        // Viewer POST store -> 403
        $this->actingAs($viewer)->post(route('kendaraan.bbm.store', $kendaraan), [
            'harga_bbm_id' => $hargaBbm->id,
            'tanggal'      => '2026-08-01',
            'total_harga'  => 200000,
            'odometer'     => 18300,
        ])->assertStatus(403);

        // Viewer DELETE -> 403
        $this->actingAs($viewer)->delete(route('kendaraan.bbm.destroy', [$kendaraan, $bbm]))->assertStatus(403);
    }
}
