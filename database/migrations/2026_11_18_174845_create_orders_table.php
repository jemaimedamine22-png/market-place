
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            // Primary key
            $table->id();

            // Buyer who created the order
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Unique order reference
            $table->string('order_number', 30)->unique();

            // Main order status
            $table->string('status', 30)->default('pending');

            // Payment information
            $table->string('payment_method', 20)->default('cod');
            $table->string('payment_status', 20)->default('unpaid');

            // Financial information
            $table->decimal('subtotal', 12, 2);
            $table->decimal('shipping_cost', 12, 2);
            $table->decimal('total', 12, 2);

            // Shipping information snapshot
            $table->string('shipping_name', 255);
            $table->string('shipping_phone', 30);
            $table->text('shipping_address');
            $table->string('shipping_city', 100);
            $table->string('shipping_postal_code', 20)->nullable();

            // Optional buyer notes
            $table->text('notes')->nullable();

            // Important timestamps
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();

            // Laravel timestamps
            $table->timestamps();

            // Indexes for common queries
            $table->index(['user_id', 'created_at']);
            $table->index('status');
        });

        // Financial integrity constraints (PostgreSQL)
        DB::statement("
            ALTER TABLE orders
            ADD CONSTRAINT orders_amounts_non_negative
            CHECK (
                subtotal >= 0
                AND shipping_cost >= 0
                AND total >= 0
            )
        ");

        DB::statement("
            ALTER TABLE orders
            ADD CONSTRAINT orders_total_matches_amounts
            CHECK (total = subtotal + shipping_cost)
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};

