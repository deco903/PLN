<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Booking;
use App\Models\Device;

class BookingDeviceFactory extends Factory
{
    public function definition(): array
    {
        return [
            'booking_id' => Booking::inRandomOrder()->first()->id ?? 1,
            'device_id' => Device::inRandomOrder()->first()->id ?? 1,
            'jumlah' => $this->faker->numberBetween(1, 3),
        ];
    }
}
