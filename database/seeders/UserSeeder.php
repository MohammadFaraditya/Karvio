<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $userId      = Str::uuid()->toString();
        $kendaraanId = Str::uuid()->toString();

        // Insert user contoh
        DB::table('users')->insert([
            'id'         => $userId,
            'nama'       => 'Admin Karvio',
            'email'      => 'admin@karvio.test',
            'no_hp'      => '08123456789',
            'password'   => Hash::make('password'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Insert kendaraan contoh
        DB::table('kendaraan')->insert([
            'id'                => $kendaraanId,
            'owner_id'          => $userId,
            'nama_kendaraan'    => 'Motor Harian',
            'merk'              => 'Honda',
            'model'             => 'Beat',
            'tahun'             => 2021,
            'plat_nomor'        => 'B 1234 ABC',
            'odometer_terakhir' => 15000,
            'created_at'        => now(),
            'updated_at'        => now(),
        ]);

        // Insert akses kendaraan (owner)
        DB::table('akses_kendaraan')->insert([
            'id'           => Str::uuid()->toString(),
            'user_id'      => $userId,
            'kendaraan_id' => $kendaraanId,
            'role'         => 'Owner',
            'invited_at'   => now(),
        ]);
    }
}
