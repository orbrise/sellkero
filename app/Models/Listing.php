<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;

class Listing extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'price',
        'category_id',
        'user_id',
        'location_id',
        'address',
        'phone',
        'condition',
        'attributes',
        'is_featured',
        'is_urgent',
        'is_active',
        'status',
        'views_count',
        'featured_until',
        'expires_at',
        // Mobile specific
        'mobile_brand_id',
        'mobile_model_id',
        'pta_status',
        // Accessory specific
        'device_type',
        'accessory_type',
        // Smart Watch specific
        'smart_watch_brand_id',
        // Vehicle/Car specific
        'car_make_id',
        'car_model_id',
        'kms_driven',
        'year',
        'fuel_type',
        'transmission',
        'body_type',
        'color',
        'number_of_seats',
        'features',
        'number_of_owners',
        'registration_city',
        'car_documents',
        'assembly',
        // Installment specific
        'downpayment',
        'monthly_installment',
        'installment_plan',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'downpayment' => 'decimal:2',
        'monthly_installment' => 'decimal:2',
        'attributes' => 'array',
        'features' => 'array',
        'is_featured' => 'boolean',
        'is_urgent' => 'boolean',
        'is_active' => 'boolean',
        'featured_until' => 'datetime',
        'expires_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($listing) {
            if (empty($listing->slug)) {
                $listing->slug = Str::slug($listing->title) . '-' . Str::random(6);
            }
        });
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    public function mobileBrand(): BelongsTo
    {
        return $this->belongsTo(MobileBrand::class, 'mobile_brand_id');
    }

    public function mobileModel(): BelongsTo
    {
        return $this->belongsTo(MobileModel::class, 'mobile_model_id');
    }

    public function smartWatchBrand(): BelongsTo
    {
        return $this->belongsTo(SmartWatchBrand::class, 'smart_watch_brand_id');
    }

    public function carMake(): BelongsTo
    {
        return $this->belongsTo(CarMake::class, 'car_make_id');
    }

    public function carModel(): BelongsTo
    {
        return $this->belongsTo(CarModel::class, 'car_model_id');
    }
    

    public function images(): HasMany
    {
        return $this->hasMany(ListingImage::class)->orderBy('sort_order');
    }

    public function coverImage()
    {
        return $this->hasOne(ListingImage::class)->where('is_cover', true);
    }

    public function favorites(): HasMany
    {
        return $this->hasMany(Favorite::class);
    }

    public function favoritedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'favorites')->withTimestamps();
    }

    public function conversations(): HasMany
    {
        return $this->hasMany(Conversation::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true)->where('status', 'approved');
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true)->where('featured_until', '>', now());
    }

    public function scopeByCategory($query, $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }

    public function scopeByLocation($query, $locationId)
    {
        return $query->where('location_id', $locationId);
    }

    public function scopePriceRange($query, $min = null, $max = null)
    {
        if ($min) {
            $query->where('price', '>=', $min);
        }
        if ($max) {
            $query->where('price', '<=', $max);
        }
        return $query;
    }

    // Helpers
    public function getFormattedPriceAttribute(): string
    {
        if ($this->price >= 10000000) {
            return 'Rs ' . number_format($this->price / 10000000, 1) . ' crore';
        } elseif ($this->price >= 100000) {
            return 'Rs ' . number_format($this->price / 100000, 1) . ' lacs';
        }
        return 'Rs ' . number_format($this->price);
    }

    public function incrementViews(): void
    {
        $this->increment('views_count');
    }
}
