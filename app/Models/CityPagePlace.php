<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class CityPagePlace extends Model
{
    protected $fillable = [
        'city_page_id',
        'title',
        'image',
        'thumbnail',
        'details',
        'position'
    ];

    public function page(): BelongsTo
    {
        return $this->belongsTo(CityPage::class, 'city_page_id');
    }

    // Automatically generate thumbnail on saving
    protected static function booted()
    {
        static::saving(function ($place) {
            if ($place->isDirty('image') && $place->image) {
                $place->generateThumbnail();
            }
        });
    }

    /**
     * Generate a 1:1 thumbnail of the image.
     */
    public function generateThumbnail()
    {
        $imagePath = Storage::disk('public')->path($this->image);
        $thumbnailPath = 'city/places/thumbs/' . basename($this->image);

        // Create the thumbnail
        $img = \Intervention\Image\Laravel\Facades\Image::make($imagePath)
            ->fit(500, 500, function ($constraint) {
                $constraint->upsize(); // Prevent image upscaling
            })
            ->encode('jpg', 80); // Compress to 80% quality

        // Store the thumbnail
        Storage::disk('public')->put($thumbnailPath, (string) $img);

        // Save thumbnail path
        $this->thumbnail = $thumbnailPath;
    }
}