<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany};

class CityPage extends Model
{
    protected $fillable = [
        'city_id',
        'slug',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'page_title',
        'content',
        'is_published',
        'published_at',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'published_at' => 'datetime',
        'meta_keywords' => 'array',
    ];

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function places(): HasMany
    {
        return $this->hasMany(CityPagePlace::class)->orderBy('position');
    }

    public function faqs(): HasMany
    {
        return $this->hasMany(CityPageFaq::class)->orderBy('position');
    }

    public function destinations(): HasMany
    {
        return $this->hasMany(CityPageDestination::class)->orderBy('position');
    }
}