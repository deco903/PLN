<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Room;

class BookingFactory extends Factory
{
    public function definition(): array
    {
        return [
            'room_id' => Room::inRandomOrder()->first()->id ?? 1,
            'nama_pemesan' => $this->faker->name(),
            'email_pemesan' => $this->faker->safeEmail(),
            'instansi' => $this->faker->company(),
            'tanggal' => $this->faker->dateTimeBetween('now', '+1 month')->format('Y-m-d'),
            'waktu_mulai' => $this->faker->time('H:i'),
            'waktu_selesai' => $this->faker->time('H:i'),
            'keperluan' => $this->faker->sentence(3),
            'keterangan' => $this->faker->optional()->sentence(5),
            'status' => $this->faker->randomElement(['pending', 'approved', 'rejected']),
        ];
    }
}
