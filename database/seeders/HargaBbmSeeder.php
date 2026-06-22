<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class HargaBbmSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'id'              => Str::uuid(),
                'jenis_bbm'       => 'Pertalite',
                'harga_per_liter' => 10000.00,
                'tanggal_berlaku' => '2026-06-21',
                'created_at'      => now(),
                'updated_at'      => now(),
            ],
            [
                'id'              => Str::uuid(),
                'jenis_bbm'       => 'Pertamax',
                'harga_per_liter' => 16250.00,
                'tanggal_berlaku' => '2026-06-21',
                'created_at'      => now(),
                'updated_at'      => now(),
            ],
            [
                'id'              => Str::uuid(),
                'jenis_bbm'       => 'Solar',
                'harga_per_liter' => 6800.00,
                'tanggal_berlaku' => '2026-06-21',
                'created_at'      => now(),
                'updated_at'      => now(),
            ],
        ];

        DB::table('harga_bbm')->insert($data);
    }
}
