<?php

namespace App\Http\Controllers\Api\Vendor;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use Illuminate\Http\Request;

class VendorProductController extends Controller
{
    /**
     * Display products belonging to the authenticated vendor.
     */
    public function index(Request $request)
    {
        $vendorProfile = $request->user()->vendorProfile;

        if (!$vendorProfile) {
            return response()->json([
                'message' => 'You do not have a vendor profile.',
            ], 403);
        }

        $products = $vendorProfile->products()
            ->with([
                'vendorProfile:id,store_name,slug',
                'category:id,name,slug',
                'primaryImage:id,product_id,image_path,is_primary,sort_order',
                'images:id,product_id,image_path,is_primary,sort_order,created_at',
            ])
            ->latest()
            ->paginate(12);

        return ProductResource::collection($products);
    }
    /**
 * Display a specific product belonging to the authenticated vendor.
 */
public function show(Request $request, int $product)
{
    $vendorProfile = $request->user()->vendorProfile;

    if (!$vendorProfile) {
        return response()->json([
            'message' => 'You do not have a vendor profile.',
        ], 403);
    }

    $product = $vendorProfile->products()
        ->with([
            'vendorProfile:id,store_name,slug',
            'category:id,name,slug',
            'primaryImage:id,product_id,image_path,is_primary,sort_order',
            'images:id,product_id,image_path,is_primary,sort_order,created_at',
        ])
        ->whereKey($product)
        ->firstOrFail();

    return new ProductResource($product);
}
}
