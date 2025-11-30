<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;



class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'long_title',
        'slug',
        'description',
        'excerpt',
        'icon',
        'image',
        'is_active',
    ];


    // Automatically generate slug if not set
    protected static function booted()
    {
        static::creating(function ($testimonial) {
            if (empty($testimonial->slug)) {
                $testimonial->slug = Str::slug($testimonial->title);
            }
        });

        static::updating(function ($testimonial) {
            if (empty($testimonial->slug)) {
                $testimonial->slug = Str::slug($testimonial->title);
            }
        });
    }

}