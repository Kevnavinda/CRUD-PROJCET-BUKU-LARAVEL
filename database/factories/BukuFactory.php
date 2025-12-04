<?php

namespace Database\Factories;

use App\Models\penerbit;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Buku>
 */
class BukuFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama_buku' => fake()->randomElement([
                'Retorika',
                'Sang Alkemis',
                'Stokisme',
            ]),
            'tanggal_terbit' => fake()->date(),
            'kode_buku' => fake()->randomNumber(),
            'penerbit_id' => penerbit::inRandomOrder()->first()->id
        ];
    }
}
