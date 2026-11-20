<?php

namespace App\Services;

use App\Models\InventoryReservation;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\Product;
use App\Models\User;
use App\Models\VendorOrder;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class VendorOrderService
{
    /**
     * Confirm a vendor order and deduct reserved stock.
     */
    public function confirm(User $user, VendorOrder $vendorOrder): VendorOrder
    {
        return DB::transaction(function () use ($user, $vendorOrder) {

            $order = Order::query()
                ->whereKey($vendorOrder->order_id)
                ->lockForUpdate()
                ->firstOrFail();

            $vendorOrder = VendorOrder::query()
                ->whereKey($vendorOrder->id)
                ->lockForUpdate()
                ->firstOrFail();

            $this->ensureVendorOwnership($user, $vendorOrder, 'confirm');

            if ($order->status !== 'pending') {
                throw ValidationException::withMessages([
                    'vendor_order' => 'The main order cannot be confirmed.',
                ]);
            }

            if ($vendorOrder->status !== 'pending') {
                throw ValidationException::withMessages([
                    'vendor_order' => 'This order cannot be confirmed.',
                ]);
            }

            $items = $vendorOrder->items()
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            if ($items->isEmpty()) {
                throw ValidationException::withMessages([
                    'vendor_order' => 'This order has no items.',
                ]);
            }

            $reservations = [];

            foreach ($items as $item) {
                $reservation = InventoryReservation::query()
                    ->where('order_item_id', $item->id)
                    ->first();

                if (!$reservation) {
                    throw ValidationException::withMessages([
                        'vendor_order' => 'An inventory reservation is unavailable.',
                    ]);
                }

                $reservations[] = $reservation;
            }

            $productIds = collect($reservations)
                ->pluck('product_id')
                ->unique()
                ->sort()
                ->values();

            $products = Product::query()
                ->whereIn('id', $productIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $lockedReservations = InventoryReservation::query()
                ->whereIn('order_item_id', $items->pluck('id'))
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('order_item_id');

            $entries = [];

            foreach ($items as $item) {

                $reservation = $lockedReservations->get($item->id);

                if (
                    !$reservation ||
                    $reservation->status !== 'reserved'
                ) {
                    throw ValidationException::withMessages([
                        'vendor_order' => 'An inventory reservation is unavailable.',
                    ]);
                }

                if ($reservation->expires_at->isPast()) {
                    throw ValidationException::withMessages([
                        'vendor_order' => 'An inventory reservation has expired.',
                    ]);
                }

                $product = $products->get($reservation->product_id);

                if (!$product) {
                    throw ValidationException::withMessages([
                        'vendor_order' => 'A product in this order is no longer available.',
                    ]);
                }

                if (
                    ($item->product_id !== null &&
                        (int) $item->product_id !== (int) $product->id) ||
                    (int) $reservation->quantity !== (int) $item->quantity
                ) {
                    throw ValidationException::withMessages([
                        'vendor_order' => 'Inventory reservation data is inconsistent.',
                    ]);
                }

                if ($product->quantity < $reservation->quantity) {
                    throw ValidationException::withMessages([
                        'vendor_order' => "Insufficient stock for {$product->name}.",
                    ]);
                }

                $entries[] = [
                    'reservation' => $reservation,
                    'product' => $product,
                ];
            }

            foreach ($entries as $entry) {

                $entry['product']->decrement(
                    'quantity',
                    $entry['reservation']->quantity
                );

                $entry['reservation']->update([
                    'status' => 'confirmed',
                ]);
            }

            $oldStatus = $vendorOrder->status;

            $vendorOrder->update([
                'status' => 'confirmed',
                'confirmed_at' => now(),
            ]);

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'vendor_order_id' => $vendorOrder->id,
                'changed_by' => $user->id,
                'old_status' => $oldStatus,
                'new_status' => 'confirmed',
                'note' => 'Vendor confirmed the order.',
            ]);

            $this->syncMainOrderStatus(
                $order,
                $user,
                'Main order status updated after vendor confirmation.'
            );

            return $vendorOrder->load([
                'items.inventoryReservation',
                'vendorProfile',
                'order',
            ]);
        });
    }

    /**
     * Cancel a vendor order and restore stock when necessary.
     */
    public function cancel(
        User $user,
        VendorOrder $vendorOrder,
        string $reason
    ): VendorOrder {

        return DB::transaction(function () use (
            $user,
            $vendorOrder,
            $reason
        ) {

            $order = Order::query()
                ->whereKey($vendorOrder->order_id)
                ->lockForUpdate()
                ->firstOrFail();

            $vendorOrder = VendorOrder::query()
                ->whereKey($vendorOrder->id)
                ->lockForUpdate()
                ->firstOrFail();

            $this->ensureVendorOwnership($user, $vendorOrder, 'cancel');

            if (!in_array($vendorOrder->status, ['pending', 'confirmed'], true)) {
                throw ValidationException::withMessages([
                    'vendor_order' => 'This order can no longer be cancelled.',
                ]);
            }

            $reason = trim($reason);

            if ($reason === '' || mb_strlen($reason) > 1000) {
                throw ValidationException::withMessages([
                    'reason' => 'A cancellation reason is required (maximum 1000 characters).',
                ]);
            }

            $oldStatus = $vendorOrder->status;

            $items = $vendorOrder->items()
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            if ($items->isEmpty()) {
                throw ValidationException::withMessages([
                    'vendor_order' => 'This order has no items.',
                ]);
            }

            // Retrieve reservations before locking products.
            $reservationSnapshots = InventoryReservation::query()
                ->whereIn('order_item_id', $items->pluck('id'))
                ->get()
                ->keyBy('order_item_id');

            if ($reservationSnapshots->count() !== $items->count()) {
                throw ValidationException::withMessages([
                    'vendor_order' => 'An inventory reservation is missing.',
                ]);
            }

            // Lock products in a consistent order.
            $products = collect();

            if ($oldStatus === 'confirmed') {

                $productIds = $reservationSnapshots
                    ->pluck('product_id')
                    ->unique()
                    ->sort()
                    ->values();

                $products = Product::query()
                    ->whereIn('id', $productIds)
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                if ($products->count() !== $productIds->count()) {
                    throw ValidationException::withMessages([
                        'vendor_order' => 'A product required for stock restoration is unavailable.',
                    ]);
                }
            }

            // Lock reservations after products.
            $reservations = InventoryReservation::query()
                ->whereIn('order_item_id', $items->pluck('id'))
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('order_item_id');

            // Validate every reservation before changing anything.
            $entries = [];

            foreach ($items as $item) {

                $reservation = $reservations->get($item->id);

                if (!$reservation) {
                    throw ValidationException::withMessages([
                        'vendor_order' => 'An inventory reservation is unavailable.',
                    ]);
                }

                if (
                    (int) $reservation->quantity !== (int) $item->quantity ||
                    ($item->product_id !== null &&
                        (int) $reservation->product_id !== (int) $item->product_id)
                ) {
                    throw ValidationException::withMessages([
                        'vendor_order' => 'Inventory reservation data is inconsistent.',
                    ]);
                }

                if (
                    $oldStatus === 'pending' &&
                    $reservation->status !== 'reserved'
                ) {
                    throw ValidationException::withMessages([
                        'vendor_order' => 'The reservation cannot be released.',
                    ]);
                }

                if (
                    $oldStatus === 'confirmed' &&
                    $reservation->status !== 'confirmed'
                ) {
                    throw ValidationException::withMessages([
                        'vendor_order' => 'The confirmed reservation is inconsistent.',
                    ]);
                }

                $product = null;

                if ($oldStatus === 'confirmed') {
                    $product = $products->get($reservation->product_id);

                    if (!$product) {
                        throw ValidationException::withMessages([
                            'vendor_order' => 'A product required for stock restoration is unavailable.',
                        ]);
                    }
                }

                $entries[] = [
                    'reservation' => $reservation,
                    'product' => $product,
                ];
            }

            // Release reservations and restore stock if already deducted.
            foreach ($entries as $entry) {

                if ($oldStatus === 'confirmed') {
                    $entry['product']->increment(
                        'quantity',
                        $entry['reservation']->quantity
                    );
                }

                $entry['reservation']->update([
                    'status' => 'released',
                ]);
            }

            // Cancel only this vendor order.
            $vendorOrder->update([
                'status' => 'cancelled',
                'cancelled_at' => now(),
                'cancellation_reason' => $reason,
            ]);

            // Record cancellation history.
            OrderStatusHistory::create([
                'order_id' => $order->id,
                'vendor_order_id' => $vendorOrder->id,
                'changed_by' => $user->id,
                'old_status' => $oldStatus,
                'new_status' => 'cancelled',
                'note' => $reason,
            ]);

            // Synchronize the main order.
            $this->syncMainOrderStatus(
                $order,
                $user,
                'Main order status updated after vendor cancellation.'
            );

            return $vendorOrder->load([
                'items.inventoryReservation',
                'vendorProfile',
                'order',
            ]);
        });
    }

    /**
     * Verify that the user owns the vendor order.
     */
    private function ensureVendorOwnership(
        User $user,
        VendorOrder $vendorOrder,
        string $action
    ): void {

        $vendorProfile = $vendorOrder->vendorProfile;

        if (
            !$vendorProfile ||
            (int) $vendorProfile->user_id !== (int) $user->id
        ) {
            throw ValidationException::withMessages([
                'vendor_order' => "You are not authorized to {$action} this order.",
            ]);
        }
    }

    /**
     * Synchronize main order status with all vendor orders.
     */
    private function syncMainOrderStatus(
        Order $order,
        User $user,
        string $note
    ): void {

        $statuses = $order->vendorOrders()->pluck('status');

        if ($statuses->isEmpty()) {
            return;
        }

        // Cancel the main order only if every vendor order is cancelled.
        if ($statuses->every(fn ($status) => $status === 'cancelled')) {
            $newStatus = 'cancelled';
        }

        // Keep the main order pending while at least one vendor is pending.
        elseif ($statuses->contains('pending')) {
            $newStatus = 'pending';
        }

        // Otherwise, the remaining vendor orders are completed or confirmed.
        else {
            $newStatus = 'confirmed';
        }

        if ($order->status === $newStatus) {
            return;
        }

        $oldStatus = $order->status;

        $order->update([
            'status' => $newStatus,
        ]);

        OrderStatusHistory::create([
            'order_id' => $order->id,
            'vendor_order_id' => null,
            'changed_by' => $user->id,
            'old_status' => $oldStatus,
            'new_status' => $newStatus,
            'note' => $note,
        ]);
    }
}
