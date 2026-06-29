<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Buat role
        Role::firstOrCreate(['name' => 'admin']);
        Role::firstOrCreate(['name' => 'petugas']);
        Role::firstOrCreate(['name' => 'masyarakat']);

        // Buat akun admin default
        $admin = User::firstOrCreate(
            ['email' => 'admin@bantuanpangan.com'],
            [
                'name'     => 'Administrator',
                'username' => 'admin',
                'password' => Hash::make('password'),
                'role'     => 'admin',
                'status'   => 'aktif',
            ]
        );
        $admin->assignRole('admin');

        // Buat akun petugas default
        $petugas = User::firstOrCreate(
            ['email' => 'petugas@bantuanpangan.com'],
            [
                'name'     => 'Petugas Lapangan',
                'username' => 'petugas',
                'password' => Hash::make('password'),
                'role'     => 'petugas',
                'status'   => 'aktif',
            ]
        );
        $petugas->assignRole('petugas');
    }
}
