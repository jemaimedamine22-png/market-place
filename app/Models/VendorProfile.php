<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VendorProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'store_name',
        'slug',
        'description',
        'phone',
        'status',
    ];

    // Vendor Profile belongs to one User
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Vendor Profile has many Products
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}
