<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    public function index(Request $request)
    {
        $cart = $request->user()
            ->cart()
            ->with([
                'items.product.primaryImage',
                'items.product.category',
                'items.product.vendorProfile',
            ])
            ->first();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()
                ->route('cart.index')
                ->with('error', 'سلة المشتريات فارغة.');
        }

        return view('checkout.index', compact('cart'));
    }

    public function store(
        Request $request,
        OrderService $orderService
    ) {
        $validated = $request->validate([
            'shipping_name' => ['required', 'string', 'max:255'],
            'shipping_phone' => ['required', 'string', 'max:30'],
            'shipping_address' => ['required', 'string', 'max:2000'],
            'shipping_city' => ['required', 'string', 'max:100'],
            'shipping_postal_code' => ['nullable', 'string', 'max:20'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $user = $request->user();

        $order = DB::transaction(function () use (
            $user,
            $validated,
            $orderService
        ) {
            $cart = $user->cart()
                ->with('items')
                ->lockForUpdate()
                ->first();

            if (!$cart || $cart->items->isEmpty()) {
                throw ValidationException::withMessages([
                    'cart' => 'سلة المشتريات فارغة.',
                ]);
            }

            $items = $cart->items->map(function ($item) {
                return [
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                ];
            })->values()->all();

            $order = $orderService->create(
                $user,
                array_merge($validated, [
                    'items' => $items,
                ])
            );

            $cart->items()->delete();

            return $order;
        });

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'تم إنشاء طلبك بنجاح.');
    }
}

