<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Device extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'keterangan', 'stok'
    ];

    public function bookings()
    {
        return $this->belongsToMany(Booking::class, 'booking_devices')
                    ->withPivot('jumlah')
                    ->withTimestamps();
    }
}
