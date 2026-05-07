<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Barang;
use App\Models\Petani;
use App\Models\StokMasuk;
use App\Models\Hutang;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DummyPrdSeeder extends Seeder
{
    public function run()
    {
        // 1. Buat User Admin & Super Admin
        $admin = User::updateOrCreate(
            ['email' => 'admin@palawija.com'],
            [
                'name' => 'Admin Gudang',
                'password' => Hash::make('password'),
                'role' => 'admin_gudang',
                'no_wa' => '6281234567890'
            ]
        );

        User::updateOrCreate(
            ['email' => 'superadmin@palawija.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
                'role' => 'super_admin',
                'no_wa' => '6281234567891'
            ]
        );

        // 2. Buat Data Barang & Petani
        $barang = Barang::firstOrCreate(['nama_barang' => 'Jagung Pipil'], ['masa_simpan_hari' => 180]);
        
        $userPetani = User::firstOrCreate(
            ['email' => 'paktani@gmail.com'],
            ['name' => 'Pak Tani', 'password' => Hash::make('password'), 'role' => 'petani', 'no_wa' => '6285712345678']
        );

        $petani = Petani::firstOrCreate(
            ['user_id' => $userPetani->id],
            ['nama_petani' => 'Pak Tani', 'no_wa' => '6285712345678', 'alamat' => 'Desa Makmur']
        );

        // 3. Buat Stok Masuk (Dummy untuk dicoba Opname)
        $stok = StokMasuk::create([
            'barang_id' => $barang->id,
            'petani_id' => $petani->id,
            'no_label' => 'LBL-' . time(),
            'qty_awal' => 100, // 100 karung
            'qty_sisa' => 100,
            'bobot_tersisa' => 5000, // 5000 kg
            'tgl_masuk' => now(),
            'tanggal_kadaluarsa' => now()->addMonths(6),
            'foto_bukti' => 'dummy.jpg',
            'status_bayar' => 'hutang'
        ]);

        // 4. Buat Hutang (Untuk coba WA Link di Dashboard)
        Hutang::create([
            'stok_masuk_id' => $stok->id,
            'total_tagihan' => 15000000,
            'sisa_tagihan' => 15000000,
            'status' => 'disputed'
        ]);
    }
}
