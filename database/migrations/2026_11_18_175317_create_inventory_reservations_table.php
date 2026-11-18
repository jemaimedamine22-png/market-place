
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventory_reservations', function (Blueprint $table) {
            $table->id();

            // كل حجز مرتبط بسطر منتج واحد داخل الطلب
            $table->foreignId('order_item_id')
                ->unique()
                ->constrained('order_items')
                ->cascadeOnDelete();

            // المنتج الذي حُجزت كميته
            $table->foreignId('product_id')
                ->constrained('products')
                ->restrictOnDelete();

            // الكمية المحجوزة
            $table->unsignedInteger('quantity');

            // reserved / consumed / released
            $table->string('status', 20)->default('reserved');

            // انتهاء الحجز بعد 30 دقيقة
            $table->timestamp('expires_at');

            $table->timestamps();

            // يساعد في البحث عن الحجوزات النشطة والمنتهية
            $table->index(
                ['status', 'expires_at'],
                'inventory_reservations_status_expires_index'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_reservations');
    }
};

