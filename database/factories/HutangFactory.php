<?php

namespace Database\Factories;

use App\Models\Hutang;
use App\Models\StokMasuk;
use Illuminate\Database\Eloquent\Factories\Factory;

class HutangFactory extends Factory
{
    protected $model = Hutang::class;

    public function definition(): array
    {
        return [
            'stok_masuk_id' => StokMasuk::factory(),
            'total_tagihan' => $this->faker->numberBetween(100000, 1000000),
            'sisa_tagihan' => function (array $attributes) {
                return $attributes['total_tagihan'];
            },
            'status' => 'belum_lunas',
        ];
    }
}
