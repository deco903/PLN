<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookingDevice extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id', 'device_id', 'jumlah'
    ];
}
