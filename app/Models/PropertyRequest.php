<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class PropertyRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference_number',
        'seller_name',
        'seller_email',
        'seller_phone',
        'seller_whatsapp',
        'property_title',
        'category',
        'purpose',
        'price',
        'description',
        'additional_features',
        'province_id',
        'district_id',
        'city',
        'address',
        'google_maps_location',
        'land_size',
        'building_size',
        'bedrooms',
        'bathrooms',
        'status',
        'admin_notes',
        'property_id',
    ];

    protected $casts = [
        'price' => 'integer',
        'land_size' => 'decimal:2',
        'building_size' => 'decimal:2',
        'bedrooms' => 'integer',
        'bathrooms' => 'integer',
    ];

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
        return $this->hasMany(PropertyRequestImage::class)->orderBy('sort_order', 'asc');
    }

    public function mainImage(): HasMany
    {
        return $this->hasMany(PropertyRequestImage::class)->where('is_main', true);
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    public function getPriceFormattedAttribute(): string
    {
        return 'LKR ' . number_format($this->price);
    }
}
