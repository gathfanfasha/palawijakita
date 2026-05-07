<?php

namespace Database\Factories;

use App\Models\Petani;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PetaniFactory extends Factory
{
    protected $model = Petani::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'nama_petani' => $this->faker->name(),
            'no_wa' => $this->faker->phoneNumber(),
            'kontak' => $this->faker->phoneNumber(),
            'alamat' => $this->faker->address(),
        ];
    }
}
