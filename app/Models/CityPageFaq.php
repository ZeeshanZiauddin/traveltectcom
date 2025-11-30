<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
class CityPageFaq extends Model
{
    protected $fillable = [
        'city_page_id',
        'question',
        'answer',
        'position'
    ];

    public function page()
    {
        return $this->belongsTo(CityPage::class, 'city_page_id');
    }
}