
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();

            // الطلب الفرعي الذي ينتمي إليه المنتج
            $table->foreignId('vendor_order_id')
                ->constrained('vendor_orders')
                ->cascadeOnDelete();

            // المنتج الأصلي، ويمكن أن يصبح NULL إذا حُذف المنتج
            $table->foreignId('product_id')
                ->nullable()
                ->constrained('products')
                ->nullOnDelete();

            // نسخة من بيانات المنتج وقت الشراء
            $table->string('product_name');
            $table->decimal('product_price', 12, 2);

            // صورة المنتج وقت الشراء (اختيارية)
            $table->string('product_image_path')->nullable();

            // الكمية والسعر الإجمالي لهذا السطر
            $table->unsignedInteger('quantity');
            $table->decimal('subtotal', 12, 2);

            $table->timestamps();

            $table->index('product_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};

