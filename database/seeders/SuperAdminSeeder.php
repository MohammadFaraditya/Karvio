<?php
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        Role::firstOrCreate(['name' => 'superadmin', 'guard_name' => 'web']);

        $admin = User::firstOrCreate(
            ['email' => 'admin@monitorkendaraan.test'],
            [
                'nama'     => 'Super Admin',
                'no_hp'    => null,
                'password' => Hash::make('ChangeMe123!'),
            ]
        );

        if (! $admin->hasRole('superadmin')) {
            $admin->assignRole('superadmin');
        }
    }
}
