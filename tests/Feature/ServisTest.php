<?php

namespace Tests\Feature;

use App\Models\AksesKendaraan;
use App\Models\Kendaraan;
use App\Models\RiwayatServis;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Class ServisTest - Feature test untuk modul servis dan pengujian otorisasi role Viewer (403).
 */
class ServisTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test owner dapat menambah riwayat servis dan otomatis meng-update odometer kendaraan jika lebih tinggi
     */
    public function test_owner_can_add_servis_and_updates_odometer(): void
    {
        $owner = User::factory()->create();

        $kendaraan = Kendaraan::create([
            'owner_id'          => $owner->id,
            'nama_kendaraan'    => 'Honda HRV',
            'merk'              => 'Honda',
            'model'             => 'HRV',
            'tahun'             => 2021,
            'plat_nomor'        => 'B 5555 EFG',
            'odometer_terakhir' => 20000,
        ]);

        AksesKendaraan::create([
            'user_id'      => $owner->id,
            'kendaraan_id' => $kendaraan->id,
            'role'         => 'Owner',
        ]);

        $response = $this->actingAs($owner)->post(route('kendaraan.servis.store', $kendaraan), [
            'jenis_servis' => 'Oli Mesin',
            'tanggal'      => '2026-08-01',
            'odometer'     => 25000,
            'biaya'        => 350000,
            'bengkel'      => 'AHASS Official',
        ]);

        $response->assertRedirect(route('kendaraan.servis.index', $kendaraan));

        $this->assertDatabaseHas('riwayat_servis', [
            'kendaraan_id' => $kendaraan->id,
            'jenis_servis' => 'Oli Mesin',
            'odometer'     => 25000,
        ]);

        // Verifikasi odometer kendaraan otomatis ter-update ke 25000
        $this->assertEquals(25000, $kendaraan->fresh()->odometer_terakhir);
    }

    /**
     * Test user dengan role Viewer ditolak (403 Forbidden) saat mencoba menambah, mengedit, atau menghapus riwayat servis
     */
    public function test_viewer_cannot_mutate_servis(): void
    {
        $owner  = User::factory()->create();
        $viewer = User::factory()->create();

        $kendaraan = Kendaraan::create([
            'owner_id'          => $owner->id,
            'nama_kendaraan'    => 'Toyota Avanza',
            'merk'              => 'Toyota',
            'model'             => 'Avanza',
            'tahun'             => 2020,
            'plat_nomor'        => 'B 8888 JKL',
            'odometer_terakhir' => 15000,
        ]);

        // Assign role Viewer
        AksesKendaraan::create([
            'user_id'      => $viewer->id,
            'kendaraan_id' => $kendaraan->id,
            'role'         => 'Viewer',
        ]);

        $servis = RiwayatServis::create([
            'kendaraan_id' => $kendaraan->id,
            'jenis_servis' => 'Busi',
            'tanggal'      => '2026-07-01',
            'odometer'     => 15000,
            'biaya'        => 100000,
        ]);

        // 1. Viewer POST store -> 403
        $responsePost = $this->actingAs($viewer)->post(route('kendaraan.servis.store', $kendaraan), [
            'jenis_servis' => 'Oli Mesin',
            'tanggal'      => '2026-08-01',
            'odometer'     => 16000,
            'biaya'        => 300000,
        ]);
        $responsePost->assertStatus(403);

        // 2. Viewer PUT update -> 403
        $responsePut = $this->actingAs($viewer)->put(route('kendaraan.servis.update', [$kendaraan, $servis]), [
            'jenis_servis' => 'Busi Iridium',
            'tanggal'      => '2026-07-01',
            'odometer'     => 15000,
            'biaya'        => 150000,
        ]);
        $responsePut->assertStatus(403);

        // 3. Viewer DELETE destroy -> 403
        $responseDelete = $this->actingAs($viewer)->delete(route('kendaraan.servis.destroy', [$kendaraan, $servis]));
        $responseDelete->assertStatus(403);
    }
}
