<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class DeviceFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->randomElement(['Proyektor', 'Mic Wireless', 'Speaker', 'Kamera', 'Laser Pointer']),
            'keterangan' => $this->faker->sentence(3),
            'stok' => $this->faker->numberBetween(1, 10),
        ];
    }
}
