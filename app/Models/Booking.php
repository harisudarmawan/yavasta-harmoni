<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_code',
        'full_name',
        'phone',
        'email',
        'service_type',
        'passengers',
        'pickup_location',
        'destination',
        'departure_date',
        'return_date',
        'notes',
        'status',
    ];
}
