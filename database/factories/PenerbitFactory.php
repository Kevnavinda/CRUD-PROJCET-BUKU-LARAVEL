<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Penerbit;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Penerbit>
 */
class PenerbitFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama_penerbit' => $this->faker->name(),
            'kota' => $this->faker->randomElement([
                'Medan', 
                'Jakarta',
                'Pontianak',
            ]),
        ];
    }
}

