<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class RoomFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->randomElement(['Ruang Borobudur', 'Ruang Prambanan', 'Ruang Merapi', 'Ruang Bromo', 'Ruang Krakatau']) . ' ' . $this->faker->unique()->numberBetween(1, 10),
            'location' => 'Lantai ' . $this->faker->numberBetween(1, 5),
            'capacity' => $this->faker->numberBetween(10, 100),
            'fasilitas' => $this->faker->sentence(5),
            'status' => $this->faker->randomElement(['available', 'unavailable']),
        ];
    }
}
