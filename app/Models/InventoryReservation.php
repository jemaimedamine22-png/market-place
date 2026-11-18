<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InventoryReservation extends Model
{
    protected $fillable = [
        'order_item_id',
        'product_id',
        'quantity',
        'status',
        'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'expires_at' => 'datetime',
        ];
    }

    /**
     * سطر المنتج المرتبط بهذا الحجز.
     */
    public function orderItem(): BelongsTo
    {
        return $this->belongsTo(OrderItem::class);
    }

    /**
     * المنتج الذي حُجزت كميته.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * هل الحجز ما زال صالحاً زمنياً؟
     */
    public function isExpired(): bool
    {
        return $this->status === 'reserved'
            && $this->expires_at->isPast();
    }
}
