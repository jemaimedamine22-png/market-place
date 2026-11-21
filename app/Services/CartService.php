<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CartService
{
    /**
     * Add a product to the user's cart.
     */
    public function add(
        User $user,
        Product $product,
        int $quantity = 1
    ): CartItem {
        return DB::transaction(function () use (
            $user,
            $product,
            $quantity
        ) {
            // Lock user to prevent concurrent cart creation.
            $lockedUser = User::query()
                ->whereKey($user->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Lock product to check its latest stock.
            $lockedProduct = Product::query()
                ->whereKey($product->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Validate requested quantity.
            if ($quantity < 1) {
                throw ValidationException::withMessages([
                    'quantity' => 'يجب أن تكون الكمية واحداً على الأقل.',
                ]);
            }

            // Product must be approved.
            if ($lockedProduct->status !== 'approved') {
                throw ValidationException::withMessages([
                    'product' => 'هذا المنتج غير متاح للشراء حالياً.',
                ]);
            }

            // Product must have available stock.
            if ($lockedProduct->quantity < 1) {
                throw ValidationException::withMessages([
                    'product' => 'هذا المنتج نفد من المخزون.',
                ]);
            }

            // Get or create the user's cart.
            $cart = Cart::query()->firstOrCreate([
                'user_id' => $lockedUser->id,
            ]);

            // Find existing product in cart.
            $cartItem = CartItem::query()
                ->where('cart_id', $cart->id)
                ->where('product_id', $lockedProduct->id)
                ->lockForUpdate()
                ->first();

            $currentQuantity = $cartItem?->quantity ?? 0;

            $newQuantity = $currentQuantity + $quantity;

            // Prevent exceeding available stock.
            if ($newQuantity > $lockedProduct->quantity) {
                throw ValidationException::withMessages([
                    'quantity' => 'الكمية المطلوبة تتجاوز الكمية المتاحة في المخزون. المتاح: '
                        . $lockedProduct->quantity,
                ]);
            }

            // Update existing item or create a new one.
            if ($cartItem) {
                $cartItem->update([
                    'quantity' => $newQuantity,
                ]);
            } else {
                $cartItem = CartItem::create([
                    'cart_id' => $cart->id,
                    'product_id' => $lockedProduct->id,
                    'quantity' => $newQuantity,
                ]);
            }

            return $cartItem->load([
                'product.primaryImage',
                'product.category',
            ]);
        });
    }
}
