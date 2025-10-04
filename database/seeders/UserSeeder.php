<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Role;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // ambil role berdasarkan nama
        $adminRole = Role::where('nama_role', 'Admin')->first();
        $userRole = Role::where('nama_role', 'User')->first();
        $manajemenRole = Role::where('nama_role', 'Manajemen')->first();

        // admin
        User::create([
            'name' => 'admin',
            'email' => 'admin@kampus.com',
            'password' => Hash::make('password'),
            'role_id' => $adminRole->id,
        ]);

        // user
        User::create([
            'name' => 'user',
            'email' => 'user@kampus.com',
            'password' => Hash::make('password'),
            'role_id' => $userRole->id,
        ]);

        // manajemen
        User::create([
            'name' => 'manajemen kampus',
            'email' => 'manajemen@kampus.com',
            'password' => Hash::make('password'),
            'role_id' => $manajemenRole->id,
        ]);
    }
}
