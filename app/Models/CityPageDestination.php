<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CityPageDestination extends Model
{
    protected $fillable = [
        'city_page_id',
        'destination_city_id',
        'min_price',
        'max_price',
        'position'
    ];

    public function page()
    {
        return $this->belongsTo(CityPage::class, 'city_page_id');
    }

    public function destinationCity()
    {
        return $this->belongsTo(City::class, 'destination_city_id');
    }
}