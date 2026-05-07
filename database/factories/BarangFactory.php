<?php

namespace Database\Factories;

use App\Models\Barang;
use Illuminate\Database\Eloquent\Factories\Factory;

class BarangFactory extends Factory
{
    protected $model = Barang::class;

    public function definition(): array
    {
        return [
            'nama_barang' => $this->faker->word(),
            'masa_simpan_hari' => $this->faker->numberBetween(30, 365),
        ];
    }
}
