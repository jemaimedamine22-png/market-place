<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOrderRequest;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class OrderController extends Controller
{
    protected OrderService $orderService;

    public function __construct(OrderService $orderService)
    {
        $this->orderService = $orderService;
    }

    /**
     * Display the authenticated user's orders.
     */
    public function index(Request $request)
    {
        Gate::authorize('viewAny', Order::class);

        $orders = Order::query()
            ->where('user_id', $request->user()->id)
            ->with([
                'vendorOrders.items',
            ])
            ->latest()
            ->paginate(10);

        return response()->json($orders);
    }

    /**
     * Store a newly created order.
     */
    public function store(StoreOrderRequest $request)
    {
        Gate::authorize('create', Order::class);

        $order = $this->orderService->create(
            $request->user(),
            $request->validated()
        );

        return response()->json([
            'message' => 'Order created successfully.',
            'data' => $order,
        ], 201);
    }

    /**
     * Display the specified order.
     */
    public function show(Order $order)
    {
        Gate::authorize('view', $order);

        $order->load([
            'vendorOrders.items',
            'statusHistories',
        ]);

        return response()->json([
            'data' => $order,
        ]);
    }

    /**
     * Cancel an order by its buyer.
     */
    public function cancel(
        Request $request,
        Order $order
    ) {
        Gate::authorize('cancel', $order);

        $validated = $request->validate([
            'reason' => ['required', 'string', 'max:1000'],
        ]);

        $order = $this->orderService->cancel(
            $request->user(),
            $order,
            $validated['reason']
        );

        return response()->json([
            'message' => 'Order cancelled successfully.',
            'data' => $order,
        ]);
    }
}
