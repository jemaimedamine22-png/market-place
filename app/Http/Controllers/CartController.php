<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class CartController extends Controller
{
    /**
     * Display the user's shopping cart.
     */
    public function index(Request $request)
    {
        $cart = $request->user()
            ->cart()
            ->with([
                'items.product.primaryImage',
                'items.product.category',
            ])
            ->first();

        return view('cart.index', compact('cart'));
    }

    /**
     * Add a product to the shopping cart.
     */
    public function store(
        Request $request,
        CartService $cartService
    ) {
        $validated = $request->validate([
            'product_id' => [
                'required',
                'integer',
                'exists:products,id',
            ],
            'quantity' => [
                'required',
                'integer',
                'min:1',
            ],
        ]);

        $product = Product::findOrFail(
            $validated['product_id']
        );

        $cartService->add(
            $request->user(),
            $product,
            $validated['quantity']
        );

        return redirect()
            ->route('cart.index')
            ->with('success', 'تمت إضافة المنتج إلى سلة المشتريات بنجاح.');
    }

    /**
     * Update the quantity of a cart item.
     */
    public function update(
        Request $request,
        CartItem $cartItem
    ) {
        $validated = $request->validate([
            'quantity' => [
                'required',
                'integer',
                'min:1',
            ],
        ]);

        $cart = $request->user()->cart()->first();

        // Ensure the cart item belongs to the authenticated user.
        abort_unless(
            $cart && $cartItem->cart_id === $cart->id,
            404
        );

        $cartItem->load('product');

        $product = $cartItem->product;

        if ($product->status !== 'approved') {
            throw ValidationException::withMessages([
                'quantity' => 'هذا المنتج غير متاح للشراء حالياً.',
            ]);
        }

        if ($validated['quantity'] > $product->quantity) {
            throw ValidationException::withMessages([
                'quantity' => 'الكمية المطلوبة تتجاوز المخزون المتاح. المتاح: '
                    . $product->quantity,
            ]);
        }

        $cartItem->update([
            'quantity' => $validated['quantity'],
        ]);

        return redirect()
            ->route('cart.index')
            ->with('success', 'تم تحديث كمية المنتج بنجاح.');
    }

    /**
     * Remove a product from the shopping cart.
     */
    public function destroy(
        Request $request,
        CartItem $cartItem
    ) {
        $cart = $request->user()->cart()->first();

        // Ensure the cart item belongs to the authenticated user.
        abort_unless(
            $cart && $cartItem->cart_id === $cart->id,
            404
        );

        $cartItem->delete();

        return redirect()
            ->route('cart.index')
            ->with('success', 'تم حذف المنتج من سلة المشتريات.');
    }
}
