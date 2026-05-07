<?php

namespace Database\Factories;

use App\Models\Barang;
use App\Models\Petani;
use App\Models\StokMasuk;
use Illuminate\Database\Eloquent\Factories\Factory;

class StokMasukFactory extends Factory
{
    protected $model = StokMasuk::class;

    public function definition(): array
    {
        $qty = $this->faker->numberBetween(100, 1000);
        return [
            'barang_id' => Barang::factory(),
            'petani_id' => Petani::factory(),
            'no_label' => 'LBL-' . $this->faker->unique()->numberBetween(1000, 9999),
            'qty_awal' => $qty,
            'qty_sisa' => $qty,
            'bobot_tersisa' => $qty,
            'tgl_masuk' => now()->format('Y-m-d'),
            'tanggal_kadaluarsa' => now()->addDays(90)->format('Y-m-d'),
            'status_bayar' => $this->faker->randomElement(['lunas', 'hutang']),
        ];
    }
}
