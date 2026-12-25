<?php

namespace Tests\Feature;

use App\Models\AksesKendaraan;
use App\Models\Kendaraan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Class LogAktivitasTest - Feature test untuk otomatisasi pencatatan audit log aktivitas.
 */
class LogAktivitasTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test aktivitas pencatatan servis secara otomatis terekam pada tabel log_aktivitas
     */
    public function test_audit_log_recorded_automatically_on_servis_creation(): void
    {
        $owner = User::factory()->create();

        $kendaraan = Kendaraan::create([
            'owner_id'          => $owner->id,
            'nama_kendaraan'    => 'Kawasaki Ninja ZX25R',
            'merk'              => 'Kawasaki',
            'model'             => 'Ninja ZX25R',
            'tahun'             => 2023,
            'plat_nomor'        => 'B 1111 BCD',
            'odometer_terakhir' => 4000,
        ]);

        AksesKendaraan::create([
            'user_id'      => $owner->id,
            'kendaraan_id' => $kendaraan->id,
            'role'         => 'Owner',
        ]);

        $this->actingAs($owner)->post(route('kendaraan.servis.store', $kendaraan), [
            'jenis_servis' => 'Oli Mesin',
            'tanggal'      => '2026-08-02',
            'odometer'     => 4200,
            'biaya'        => 450000,
        ]);

        // Verifikasi bahwa audit log otomatis tercatat
        $this->assertDatabaseHas('log_aktivitas', [
            'kendaraan_id' => $kendaraan->id,
            'user_id'      => $owner->id,
            'subjek_type'  => 'Servis',
            'aksi'         => 'tambah',
            'causer_nama'  => $owner->nama,
        ]);
    }
}
