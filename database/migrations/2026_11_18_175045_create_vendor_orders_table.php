
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vendor_orders', function (Blueprint $table) {
            $table->id();

            // الطلب الرئيسي الذي ينتمي إليه هذا الطلب الفرعي
            $table->foreignId('order_id')
                ->constrained('orders')
                ->cascadeOnDelete();

            // المتجر المسؤول عن تنفيذ الطلب
            $table->foreignId('vendor_profile_id')
                ->nullable()
                ->constrained('vendor_profiles')
                ->nullOnDelete();

            // نسخة من اسم المتجر وقت الشراء
            $table->string('store_name');

            // حالة الطلب الفرعي
            $table->string('status', 30)->default('pending');

            // مجموع أسعار منتجات هذا المتجر
            $table->decimal('subtotal', 12, 2);

            // تواريخ مراحل تنفيذ الطلب
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamp('shipped_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();

            // سبب الإلغاء
            $table->text('cancellation_reason')->nullable();

            $table->timestamps();

            // منع إنشاء طلبين فرعيين لنفس المتجر داخل الطلب نفسه
            $table->unique(
                ['order_id', 'vendor_profile_id'],
                'vendor_orders_order_vendor_unique'
            );

            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vendor_orders');
    }
};

