<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class OrderItem extends Model
{
    protected $fillable = [
        'vendor_order_id',
        'product_id',
        'product_name',
        'product_price',
        'product_image_path',
        'quantity',
        'subtotal',
    ];

    protected function casts(): array
    {
        return [
            'product_price' => 'decimal:2',
            'quantity' => 'integer',
            'subtotal' => 'decimal:2',
        ];
    }

    /**
     * الطلب الفرعي الذي يحتوي على هذا المنتج.
     */
    public function vendorOrder(): BelongsTo
    {
        return $this->belongsTo(VendorOrder::class);
    }

    /**
     * المنتج الأصلي في المتجر.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * حجز المخزون المرتبط بهذا المنتج داخل الطلب.
     */
    public function inventoryReservation(): HasOne
    {
        return $this->hasOne(InventoryReservation::class);
    }
}
