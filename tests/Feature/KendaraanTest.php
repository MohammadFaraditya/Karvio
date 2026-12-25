<?php

namespace Tests\Feature;

use App\Models\AksesKendaraan;
use App\Models\Kendaraan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Class KendaraanTest - Feature test untuk registrasi dan otorisasi kendaraan.
 */
class KendaraanTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test user dapat membuat kendaraan baru dan otomatis mendapatkan role Owner
     */
    public function test_user_can_create_kendaraan(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('kendaraan.store'), [
            'nama_kendaraan'    => 'Honda Vario 160',
            'merk'              => 'Honda',
            'model'             => 'Vario 160',
            'tahun'             => 2023,
            'plat_nomor'        => 'B 1234 ABC',
            'odometer_terakhir' => 12000,
        ]);

        $kendaraan = Kendaraan::where('plat_nomor', 'B 1234 ABC')->first();
        $this->assertNotNull($kendaraan);

        $response->assertRedirect(route('kendaraan.show', $kendaraan));

        // Pastikan akses owner terdaftar pada tabel akses_kendaraan
        $this->assertDatabaseHas('akses_kendaraan', [
            'user_id'      => $user->id,
            'kendaraan_id' => $kendaraan->id,
            'role'         => 'Owner',
        ]);
    }

    /**
     * Test user tidak dapat mengakses kendaraan yang tidak memiliki otorisasi akses (returns 403)
     */
    public function test_user_cannot_access_unauthorized_kendaraan(): void
    {
        $owner = User::factory()->create();
        $unauthorizedUser = User::factory()->create();

        $kendaraan = Kendaraan::create([
            'owner_id'          => $owner->id,
            'nama_kendaraan'    => 'Yamaha NMAX',
            'merk'              => 'Yamaha',
            'model'             => 'NMAX',
            'tahun'             => 2022,
            'plat_nomor'        => 'B 9999 XYZ',
            'odometer_terakhir' => 5000,
        ]);

        $response = $this->actingAs($unauthorizedUser)->get(route('kendaraan.show', $kendaraan));
        $response->assertStatus(403);
    }
}
