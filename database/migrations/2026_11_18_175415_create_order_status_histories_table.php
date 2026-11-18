
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_status_histories', function (Blueprint $table) {
            $table->id();

            // الطلب الرئيسي
            $table->foreignId('order_id')
                ->constrained('orders')
                ->cascadeOnDelete();

            // الطلب الفرعي، ويمكن أن يكون NULL
            // إذا كان التغيير يخص الطلب الرئيسي
            $table->foreignId('vendor_order_id')
                ->nullable()
                ->constrained('vendor_orders')
                ->nullOnDelete();

            // المستخدم الذي قام بالتغيير
            $table->foreignId('changed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // الحالة قبل التغيير
            $table->string('old_status', 30)->nullable();

            // الحالة الجديدة
            $table->string('new_status', 30);

            // ملاحظات إضافية
            $table->text('note')->nullable();

            // سجل تاريخي: نحتاج created_at فقط
            $table->timestamp('created_at')->useCurrent();

            // فهارس لتسريع استرجاع تاريخ الطلب
            $table->index(
                ['order_id', 'created_at'],
                'order_status_histories_order_created_index'
            );

            $table->index('vendor_order_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_status_histories');
    }
};
