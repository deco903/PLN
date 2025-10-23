<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

     protected $fillable = [
        'room_id', 'nama_pemesan', 'email_pemesan', 'instansi',
        'tanggal', 'waktu_mulai', 'waktu_selesai',
        'keperluan', 'keterangan', 'status'
    ];

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function devices()
    {
        return $this->belongsToMany(Device::class, 'booking_devices')
                    ->withPivot('jumlah')
                    ->withTimestamps();
    }
}
