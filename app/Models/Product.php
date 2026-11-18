<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
     use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'price',
        'quantity',
        'status',
        'rejection_reason',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'quantity' => 'integer',
        ];
    }

    // Product belongs to one Vendor Profile
    public function vendorProfile(): BelongsTo
    {
        return $this->belongsTo(
            VendorProfile::class
        );
    }

    // Product belongs to one Category
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    // Product has many Images
    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class);
    }

    // Get primary product image
    public function primaryImage()
    {
        return $this->hasOne(ProductImage::class)
            ->where('is_primary', true);
    }

    // Check if product is available
    public function isAvailable(): bool
    {
        return $this->status === 'approved'
            && $this->quantity > 0;
    }
}
