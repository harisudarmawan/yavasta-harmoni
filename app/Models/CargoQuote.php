<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CargoQuote extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_name',
        'contact_name',
        'phone',
        'email',
        'origin',
        'destination',
        'cargo_type',
        'cargo_weight',
        'cargo_volume',
        'shipment_date',
        'notes',
        'status',
    ];
}
