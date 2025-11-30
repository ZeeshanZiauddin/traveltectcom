<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UmrahPackage extends Model
{
    protected $fillable = [
        'slug',
        'short_title',
        'long_title',
        'city_id',
        'departure_airport',
        'price',
        'duration',
        'description',
        'itinerary',
        'includes',
        'hotels',
        'status',
    ];

    protected $casts = [
        'includes' => 'array', // JSON to array
        'hotels' => 'array',   // JSON to array
    ];

    /**
     * Relationship: Each Umrah Package belongs to a City.
     */
    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }
}