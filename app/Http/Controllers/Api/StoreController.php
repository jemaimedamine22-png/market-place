<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\VendorProfile;
use Illuminate\Http\JsonResponse;

class StoreController extends Controller
{
    /**
     * Display approved stores.
     */
    public function index(): JsonResponse
    {
        $stores = VendorProfile::query()
            ->where('status', 'approved')
            ->withCount([
                'products' => function ($query) {
                    $query->where('status', 'approved');
                },
            ])
            ->latest()
            ->paginate(12);

        return response()->json([
            'message' => 'Stores retrieved successfully.',
            'data' => $stores,
        ]);
    }

    /**
     * Display an approved store and its approved products.
     */
    public function show(string $slug): JsonResponse
    {
        $store = VendorProfile::query()
            ->where('slug', $slug)
            ->where('status', 'approved')
            ->with([
                'products' => function ($query) {
                    $query->where('status', 'approved')
                        ->with('primaryImage')
                        ->latest();
                },
            ])
            ->withCount([
                'products' => function ($query) {
                    $query->where('status', 'approved');
                },
            ])
            ->firstOrFail();

        return response()->json([
            'message' => 'Store retrieved successfully.',
            'data' => $store,
        ]);
    }
}