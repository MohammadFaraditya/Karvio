<?php

namespace Tests\Feature;

use App\Models\AksesKendaraan;
use App\Models\DataPajak;
use App\Models\Kendaraan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Class PajakTest - Feature test untuk modul pajak kendaraan dan otorisasi role.
 */
class PajakTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test owner dapat menambah jadwal pajak kendaraan
     */
    public function test_owner_can_add_pajak_record(): void
    {
        $owner = User::factory()->create();

        $kendaraan = Kendaraan::create([
            'owner_id'          => $owner->id,
            'nama_kendaraan'    => 'Mitsubishi Xpander',
            'merk'              => 'Mitsubishi',
            'model'             => 'Xpander',
            'tahun'             => 2022,
            'plat_nomor'        => 'B 4444 STU',
            'odometer_terakhir' => 12000,
        ]);

        AksesKendaraan::create([
            'user_id'      => $owner->id,
            'kendaraan_id' => $kendaraan->id,
            'role'         => 'Owner',
        ]);

        $response = $this->actingAs($owner)->post(route('kendaraan.pajak.store', $kendaraan), [
            'jenis_pajak'         => 'Tahunan',
            'tanggal_jatuh_tempo' => '2026-12-31',
            'biaya'               => 2500000,
        ]);

        $response->assertRedirect(route('kendaraan.pajak.index', $kendaraan));

        $this->assertDatabaseHas('data_pajak', [
            'kendaraan_id' => $kendaraan->id,
            'jenis_pajak'  => 'Tahunan',
            'biaya'        => 2500000,
        ]);
    }

    /**
     * Test Viewer ditolak (403 Forbidden) saat mencoba mutasi pajak
     */
    public function test_viewer_cannot_mutate_pajak(): void
    {
        $owner  = User::factory()->create();
        $viewer = User::factory()->create();

        $kendaraan = Kendaraan::create([
            'owner_id'          => $owner->id,
            'nama_kendaraan'    => 'Honda Jazz',
            'merk'              => 'Honda',
            'model'             => 'Jazz',
            'tahun'             => 2019,
            'plat_nomor'        => 'B 2222 VWX',
            'odometer_terakhir' => 30000,
        ]);

        AksesKendaraan::create([
            'user_id'      => $viewer->id,
            'kendaraan_id' => $kendaraan->id,
            'role'         => 'Viewer',
        ]);

        $pajak = DataPajak::create([
            'kendaraan_id'        => $kendaraan->id,
            'jenis_pajak'         => '5 Tahunan',
            'tanggal_jatuh_tempo' => '2026-10-10',
            'biaya'               => 3000000,
        ]);

        $this->actingAs($viewer)->delete(route('kendaraan.pajak.destroy', [$kendaraan, $pajak]))
            ->assertStatus(403);
    }
}
