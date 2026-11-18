<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\Product;
use App\Models\VendorOrder;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderService
{
    /**
     * Create a new marketplace order.
     */
    public function create(User $user, array $data): Order
    {
        return DB::transaction(function () use ($user, $data) {

            // 1. Lock and retrieve requested products.
            $products = $this->lockProducts($data['items']);

            // 2. Group products by their vendors.
            $groupedProducts = $this->groupProductsByVendor(
                $products,
                $data['items']
            );

            // 3. Calculate order totals.
            $totals = $this->calculateTotals($groupedProducts);

            // 4. Create the main order.
            $order = Order::create([
                'user_id' => $user->id,
                'order_number' => $this->generateOrderNumber(),
                'status' => 'pending',
                'payment_method' => 'cod',
                'payment_status' => 'unpaid',
                'subtotal' => $totals['subtotal'],
                'shipping_cost' => $totals['shipping_cost'],
                'total' => $totals['total'],
                'shipping_name' => $data['shipping_name'],
                'shipping_phone' => $data['shipping_phone'],
                'shipping_address' => $data['shipping_address'],
                'shipping_city' => $data['shipping_city'],
                'shipping_postal_code' => $data['shipping_postal_code'] ?? null,
                'notes' => $data['notes'] ?? null,
            ]);

            // 5. Create vendor orders and their items.
            $this->createVendorOrders($order, $groupedProducts);

            // 6. Record the initial order status.
            $order->statusHistories()->create([
                'changed_by' => $user->id,
                'old_status' => null,
                'new_status' => 'pending',
                'note' => 'Order created successfully.',
            ]);

            return $order->load('vendorOrders.items');
        });
    }

    /**
     * Retrieve products while locking their database rows.
     */
    private function lockProducts(array $items): Collection
    {
        $productIds = collect($items)
            ->pluck('product_id')
            ->sort()
            ->values();

        $products = Product::query()
            ->whereIn('id', $productIds)
            ->where('status', 'approved')
            ->orderBy('id')
            ->lockForUpdate()
            ->get();

        if ($products->count() !== $productIds->count()) {
            throw ValidationException::withMessages([
                'items' => 'One or more products are unavailable.',
            ]);
        }

        return $products;
    }

    /**
     * Group products by vendor profile.
     */
    private function groupProductsByVendor(
        Collection $products,
        array $items
    ): Collection {
        $quantities = collect($items)->keyBy('product_id');

        $products->each(function (Product $product) use ($quantities) {

            $requestedQuantity = (int) $quantities[$product->id]['quantity'];

            $reservedQuantity = DB::table('inventory_reservations')
                ->where('product_id', $product->id)
                ->where('status', 'reserved')
                ->where('expires_at', '>', now())
                ->sum('quantity');

            $availableQuantity = $product->quantity - $reservedQuantity;

            if ($requestedQuantity > $availableQuantity) {
                throw ValidationException::withMessages([
                    'items' => "Insufficient stock for product: {$product->name}",
                ]);
            }
        });

        return $products->groupBy('vendor_profile_id');
    }

    /**
     * Calculate order totals.
     */
    private function calculateTotals(Collection $groupedProducts): array
    {
        $subtotal = 0;

        foreach ($groupedProducts as $products) {
            foreach ($products as $product) {
                $subtotal += (float) $product->price
                    * (int) request()->input(
                        'items.' . $product->id . '.quantity',
                        0
                    );
            }
        }

        // One shipping fee for the whole main order.
        $shippingCost = 10.00;

        return [
            'subtotal' => $subtotal,
            'shipping_cost' => $shippingCost,
            'total' => $subtotal + $shippingCost,
        ];
    }

    /**
     * Create vendor orders and their items.
     */
    private function createVendorOrders(
        Order $order,
        Collection $groupedProducts
    ): void {
        foreach ($groupedProducts as $vendorProfileId => $products) {

            $vendorProfile = $products->first()->vendorProfile;

            $vendorSubtotal = 0;

            foreach ($products as $product) {
                $quantity = (int) request()->input(
                    'items.' . $product->id . '.quantity'
                );

                $lineSubtotal = (float) $product->price * $quantity;

                $vendorSubtotal += $lineSubtotal;
            }

            $vendorOrder = $order->vendorOrders()->create([
                'vendor_profile_id' => $vendorProfileId,
                'store_name' => $vendorProfile->store_name,
                'status' => 'pending',
                'subtotal' => $vendorSubtotal,
            ]);

            foreach ($products as $product) {

                $quantity = (int) request()->input(
                    'items.' . $product->id . '.quantity'
                );

                $lineSubtotal = (float) $product->price * $quantity;

                $item = $vendorOrder->items()->create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'product_price' => $product->price,
                    'product_image_path' => $product->primaryImage?->image_path,
                    'quantity' => $quantity,
                    'subtotal' => $lineSubtotal,
                ]);

                // Reserve stock for 30 minutes.
                $item->inventoryReservation()->create([
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'status' => 'reserved',
                    'expires_at' => now()->addMinutes(30),
                ]);
            }

            // Record the initial vendor order status.
            $order->statusHistories()->create([
                'vendor_order_id' => $vendorOrder->id,
                'changed_by' => null,
                'old_status' => null,
                'new_status' => 'pending',
                'note' => 'Vendor order created.',
            ]);
        }
    }

    /**
     * Generate a unique order number.
     */
    private function generateOrderNumber(): string
    {
        do {
            $number = 'ORD-' . strtoupper(Str::random(12));
        } while (Order::where('order_number', $number)->exists());

        return $number;
    }
}
