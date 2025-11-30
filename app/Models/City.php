<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class City extends Model
{
    protected $fillable = [
        'name',
        'country_id',
    ];

    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id');
    }

    public function airports()
    {
        return $this->hasMany(Airport::class, 'city_id');
    }

    public function flightPackages()
    {
        return $this->hasMany(FlightPackage::class, 'city_id');
    }
    public function umrahPackages()
    {
        return $this->hasMany(UmrahPackage::class, 'city_id');
    }
    public function page()
    {
        return $this->hasOne(CityPage::class);
    }

}