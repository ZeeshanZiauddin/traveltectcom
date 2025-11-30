<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'profession',
        'rating',
        'review',
    ];

    // Generate avatar from initials
    public function getAvatarAttribute()
    {
        $initials = collect(explode(' ', $this->name))
            ->map(fn($part) => strtoupper(substr($part, 0, 1)))
            ->join('');

        return "https://ui-avatars.com/api/?name={$initials}&background=0D6EFD&color=fff&rounded=true&size=128";
    }
}