<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;

class Property extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'reference_number',
        'title',
        'slug',
        'category',
        'purpose',
        'price',
        'description',
        'province_id',
        'district_id',
        'city',
        'address',
        'google_maps_location',
        'land_size',
        'building_size',
        'bedrooms',
        'bathrooms',
        'features',
        'is_published',
        'is_featured',
        'status',
        'admin_notes',
    ];

    protected $casts = [
        'price' => 'integer',
        'land_size' => 'decimal:2',
        'building_size' => 'decimal:2',
        'bedrooms' => 'integer',
        'bathrooms' => 'integer',
        'features' => 'array',
        'is_published' => 'boolean',
        'is_featured' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function province(): BelongsTo
    {
        return $this->belongsTo(Province::class);
    }

    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(PropertyImage::class)->orderBy('sort_order', 'asc');
    }

    public function mainImage(): HasMany
    {
        return $this->hasMany(PropertyImage::class)->where('is_main', true);
    }

    public function featuresList(): BelongsToMany
    {
        return $this->belongsToMany(PropertyFeature::class, 'property_property_feature');
    }

    public function inquiries(): HasMany
    {
        return $this->hasMany(Inquiry::class);
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true)->where('status', 'published');
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function getMainImageAttribute(): ?string
    {
        return $this->mainImage()->first()?->image_path;
    }

    public function getPriceFormattedAttribute(): string
    {
        return 'LKR ' . number_format($this->price);
    }
}
