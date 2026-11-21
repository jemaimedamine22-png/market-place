<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\VendorOrder;
use App\Services\VendorOrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

class VendorOrderController extends Controller
{
    public function index(Request $request)
    {
        Gate::authorize('viewAny', VendorOrder::class);

        $vendorProfile = $request->user()->vendorProfile;

        $orders = VendorOrder::query()
            ->where('vendor_profile_id', $vendorProfile->id)
            ->with([
                'order',
                'items',
            ])
            ->latest()
            ->paginate(10);

        return response()->json($orders);
    }

    public function show(VendorOrder $vendorOrder)
    {
        Gate::authorize('view', $vendorOrder);

        $vendorOrder->load([
            'order',
            'items',
            'statusHistories',
        ]);

        return response()->json([
            'data' => $vendorOrder,
        ]);
    }

    public function confirm(
        VendorOrder $vendorOrder,
        VendorOrderService $vendorOrderService
    ) {
        Gate::authorize('confirm', $vendorOrder);

        $vendorOrder = $vendorOrderService->confirm(
            request()->user(),
            $vendorOrder
        );

        return response()->json([
            'message' => 'Vendor order confirmed successfully.',
            'data' => $vendorOrder->load([
                'order',
                'items',
                'statusHistories',
            ]),
        ]);
    }

    public function cancel(
        Request $request,
        VendorOrder $vendorOrder,
        VendorOrderService $vendorOrderService
    ) {
        Gate::authorize('cancel', $vendorOrder);

        $validated = $request->validate([
            'reason' => ['required', 'string', 'max:1000'],
        ]);

        $vendorOrder = $vendorOrderService->cancel(
            $request->user(),
            $vendorOrder,
            $validated['reason']
        );

        return response()->json([
            'message' => 'Vendor order cancelled successfully.',
            'data' => $vendorOrder->load([
                'order',
                'items',
                'statusHistories',
            ]),
        ]);
    }
}
