<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderStatusHistory extends Model
{
    // هذا الجدول لا يحتوي على updated_at
    public const UPDATED_AT = null;

    protected $fillable = [
        'order_id',
        'vendor_order_id',
        'changed_by',
        'old_status',
        'new_status',
        'note',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }

    /**
     * الطلب الرئيسي المرتبط بهذا السجل.
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * الطلب الفرعي، إن كان التغيير يخص متجراً معيناً.
     */
    public function vendorOrder(): BelongsTo
    {
        return $this->belongsTo(VendorOrder::class);
    }

    /**
     * المستخدم الذي قام بتغيير الحالة.
     */
    public function changedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}
