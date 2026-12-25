<?php

namespace Tests\Feature;

use App\Models\AksesKendaraan;
use App\Models\JurnalKendaraan;
use App\Models\Kendaraan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Class JurnalTest - Feature test untuk modul jurnal kondisi fisik kendaraan.
 */
class JurnalTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test editor dapat membuat catatan jurnal kondisi fisik kendaraan
     */
    public function test_editor_can_add_jurnal_entry(): void
    {
        $owner  = User::factory()->create();
        $editor = User::factory()->create();

        $kendaraan = Kendaraan::create([
            'owner_id'          => $owner->id,
            'nama_kendaraan'    => 'Yamaha Aerox',
            'merk'              => 'Yamaha',
            'model'             => 'Aerox',
            'tahun'             => 2021,
            'plat_nomor'        => 'B 6666 YZA',
            'odometer_terakhir' => 11000,
        ]);

        AksesKendaraan::create([
            'user_id'      => $editor->id,
            'kendaraan_id' => $kendaraan->id,
            'role'         => 'Editor',
        ]);

        $response = $this->actingAs($editor)->post(route('kendaraan.jurnal.store', $kendaraan), [
            'tanggal'  => '2026-08-02',
            'odometer' => 11500,
            'catatan'  => 'Ganti kampas rem depan di bengkel langganan.',
        ]);

        $response->assertRedirect(route('kendaraan.jurnal.index', $kendaraan));

        $this->assertDatabaseHas('jurnal_kendaraan', [
            'kendaraan_id' => $kendaraan->id,
            'odometer'     => 11500,
            'catatan'      => 'Ganti kampas rem depan di bengkel langganan.',
        ]);
    }
}
