<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\Request;

class OrderPageController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::query()
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function show(Request $request, Order $order)
    {
        abort_unless(
            $order->user_id === $request->user()->id,
            404
        );

        $order->load([
            'vendorOrders.items',
            'statusHistories',
        ]);

        return view('orders.show', compact('order'));
    }

    public function cancel(
        Request $request,
        Order $order,
        OrderService $orderService
    ) {
        $validated = $request->validate([
            'reason' => ['required', 'string', 'max:1000'],
        ]);

        $orderService->cancel(
            $request->user(),
            $order,
            $validated['reason']
        );

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'تم إلغاء طلبك بنجاح.');
    }
}
