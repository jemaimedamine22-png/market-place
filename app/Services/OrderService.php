<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderService
{
    public function create(User $user, array $data): Order
    {
        return DB::transaction(function () use ($user, $data) {

            $items = collect($data['items'])->keyBy('product_id');

            $products = $this->lockProducts($items);

            $groupedProducts = $this->groupProductsByVendor(
                $products,
                $items
            );

            $totals = $this->calculateTotals(
                $groupedProducts,
                $items
            );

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

            $this->createVendorOrders(
                $order,
                $groupedProducts,
                $items
            );

            $order->statusHistories()->create([
                'changed_by' => $user->id,
                'old_status' => null,
                'new_status' => 'pending',
                'note' => 'Order created successfully.',
            ]);

            return $order->load('vendorOrders.items.inventoryReservation');
        });
    }

    private function lockProducts(Collection $items): Collection
    {
        $productIds = $items->keys()->sort()->values();

        $products = Product::query()
            ->with(['vendorProfile', 'primaryImage'])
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

        foreach ($products as $product) {
            if (
                !$product->vendorProfile ||
                $product->vendorProfile->status !== 'approved'
            ) {
                throw ValidationException::withMessages([
                    'items' => "The store for {$product->name} is unavailable.",
                ]);
            }
        }

        return $products;
    }

    private function groupProductsByVendor(
        Collection $products,
        Collection $items
    ): Collection {
        foreach ($products as $product) {
            $requestedQuantity = (int) $items->get($product->id)['quantity'];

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
        }

        return $products->groupBy('vendor_profile_id');
    }

    private function calculateTotals(
        Collection $groupedProducts,
        Collection $items
    ): array {
        $subtotalCents = 0;

        foreach ($groupedProducts as $products) {
            foreach ($products as $product) {
                $quantity = (int) $items->get($product->id)['quantity'];

                $priceCents = (int) round(
                    (float) $product->price * 100
                );

                $subtotalCents += $priceCents * $quantity;
            }
        }

        $shippingCost = (float) config('marketplace.shipping_cost', 8.00);

        $shippingCostCents = (int) round($shippingCost * 100);

        return [
            'subtotal' => number_format($subtotalCents / 100, 2, '.', ''),
            'shipping_cost' => number_format($shippingCostCents / 100, 2, '.', ''),
            'total' => number_format(
                ($subtotalCents + $shippingCostCents) / 100,
                2,
                '.',
                ''
            ),
        ];
    }

    private function createVendorOrders(
        Order $order,
        Collection $groupedProducts,
        Collection $items
    ): void {
        foreach ($groupedProducts as $vendorProfileId => $products) {

            $vendorProfile = $products->first()->vendorProfile;

            $vendorSubtotalCents = 0;

            foreach ($products as $product) {
                $quantity = (int) $items->get($product->id)['quantity'];

                $priceCents = (int) round(
                    (float) $product->price * 100
                );

                $vendorSubtotalCents += $priceCents * $quantity;
            }

            $vendorOrder = $order->vendorOrders()->create([
                'vendor_profile_id' => $vendorProfileId,
                'store_name' => $vendorProfile->store_name,
                'status' => 'pending',
                'subtotal' => number_format(
                    $vendorSubtotalCents / 100,
                    2,
                    '.',
                    ''
                ),
            ]);

            foreach ($products as $product) {
                $quantity = (int) $items->get($product->id)['quantity'];

                $priceCents = (int) round(
                    (float) $product->price * 100
                );

                $lineSubtotalCents = $priceCents * $quantity;

                $item = $vendorOrder->items()->create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'product_price' => $product->price,
                    'product_image_path' => $product->primaryImage?->image_path,
                    'quantity' => $quantity,
                    'subtotal' => number_format(
                        $lineSubtotalCents / 100,
                        2,
                        '.',
                        ''
                    ),
                ]);

                $item->inventoryReservation()->create([
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'status' => 'reserved',
                    'expires_at' => now()->addMinutes(30),
                ]);
            }

            $order->statusHistories()->create([
                'vendor_order_id' => $vendorOrder->id,
                'changed_by' => null,
                'old_status' => null,
                'new_status' => 'pending',
                'note' => 'Vendor order created.',
            ]);
        }
    }

    private function generateOrderNumber(): string
    {
        do {
            $number = 'ORD-' . strtoupper(Str::random(12));
        } while (Order::where('order_number', $number)->exists());

        return $number;
    }
}
