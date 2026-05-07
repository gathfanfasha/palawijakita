<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@palawija.com',
            'password' => Hash::make('password'),
            'role' => 'super_admin',
        ]);

        User::create([
            'name' => 'Admin Gudang',
            'email' => 'admin@palawija.com',
            'password' => Hash::make('password'),
            'role' => 'admin_gudang',
        ]);

        $petani = User::create([
            'name' => 'Petani Contoh',
            'email' => 'petani@palawija.com',
            'password' => Hash::make('password'),
            'role' => 'petani',
        ]);

        \App\Models\Petani::create([
            'user_id' => $petani->id,
            'nama_petani' => 'Petani Contoh',
            'no_wa' => '6281234567892',
            'alamat' => 'Alamat Contoh Petani',
        ]);
    }
}
