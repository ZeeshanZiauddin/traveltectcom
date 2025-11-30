<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'link',
        'departure_id',
        'departure_type',
        'departure_label',
        'destination_id',
        'destination_type',
        'destination_label',
        'departure_time',
        'name',
        'email',
        'phone',
        'passengers',
        'flight_class',
    ];

    protected $casts = [
        'departure_time' => 'datetime',
    ];
}