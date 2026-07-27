<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;

class ProdukFactory extends Factory
{
    public function definition(): array
    {
        $hargaBeli = $this->faker->numberBetween(10000, 500000);

        return [

            'user_id' => User::where('role_id', 1)
                             ->inRandomOrder()
                             ->value('id'),

            'nama' => $this->faker->words(3, true),

            'harga_beli' => $hargaBeli,

            'harga_jual' => $hargaBeli + $this->faker->numberBetween(5000, 100000),

            'stok' => $this->faker->numberBetween(1, 100),
        ];
    }
}