<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ListingImage extends Model
{
    protected $fillable = [
        'listing_id',
        'image_path',
        'webp_path',
        'thumbnail_path',
        'is_cover',
        'sort_order',
    ];

    protected $casts = [
        'is_cover' => 'boolean',
    ];

    protected $appends = ['url', 'webp_url', 'thumbnail_url'];

    public function listing(): BelongsTo
    {
        return $this->belongsTo(Listing::class);
    }

    public function getUrlAttribute(): string
    {
        // Check if it's already a full URL (external image)
        if (str_starts_with($this->image_path, 'http://') || str_starts_with($this->image_path, 'https://')) {
            return $this->image_path;
        }
        return asset('storage/' . $this->image_path);
    }

    public function getWebpUrlAttribute(): string
    {
        if (!$this->webp_path) {
            return $this->url;
        }
        // Check if it's already a full URL
        if (str_starts_with($this->webp_path, 'http://') || str_starts_with($this->webp_path, 'https://')) {
            return $this->webp_path;
        }
        return asset('storage/' . $this->webp_path);
    }

    public function getThumbnailUrlAttribute(): string
    {
        if (!$this->thumbnail_path) {
            return $this->webp_url;
        }
        // Check if it's already a full URL
        if (str_starts_with($this->thumbnail_path, 'http://') || str_starts_with($this->thumbnail_path, 'https://')) {
            return $this->thumbnail_path;
        }
        return asset('storage/' . $this->thumbnail_path);
    }
}
