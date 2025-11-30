<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CityDetail extends Model
{
    protected $fillable = [
        'city_id',
        'seo_title',
        'seo_description',
        'seo_keywords',
        'content',
        'carousel_images',
        'min_price',
        'max_price',
    ];

    protected $casts = [
        'carousel_images' => 'array', // Automatically handle JSON as array
    ];

    public function city()
    {
        return $this->belongsTo(City::class);
    }
}