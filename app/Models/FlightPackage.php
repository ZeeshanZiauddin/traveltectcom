<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FlightPackage extends Model
{
    protected $fillable = [
        'slug',
        'title',
        'short_description',
        'long_description',
        'origin_airport_id',
        'destination_airport_id',
        'city_id',
        'airline_id',
        'price',
        'duration',
        'baggage',
        'ticket_type',
        'validity',
        'status'
    ];

    protected $casts = [
        'validity' => 'date',
    ];

    public function originAirport(): BelongsTo
    {
        return $this->belongsTo(Airport::class, 'origin_airport_id');
    }

    public function destinationAirport(): BelongsTo
    {
        return $this->belongsTo(Airport::class, 'destination_airport_id');
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class, 'city_id');
    }
    public function airline(): BelongsTo
    {
        return $this->belongsTo(Airline::class, 'airline_id');
    }


}