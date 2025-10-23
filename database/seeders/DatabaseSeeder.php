<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Room;
use App\Models\Device;
use App\Models\Booking;
use App\Models\BookingDevice;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1️⃣ Buat data Room dan Device
        Room::factory(10)->create();     // 10 ruang meeting
        Device::factory(5)->create();    // 5 jenis perangkat

        // 2️⃣ Buat data Booking (pastikan room sudah ada)
        Booking::factory(25)->create();  // 25 booking acak

        // 3️⃣ Buat hubungan booking dan perangkat
        BookingDevice::factory(40)->create();  // 40 relasi acak
    }
}
