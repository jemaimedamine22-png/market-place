<?php

namespace App\Http\Controllers\Api\Vendor;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use Illuminate\Http\Request;
use App\Http\Requests\UpdateProductRequest;
use App\Services\ProductService;
use Illuminate\Support\Facades\DB;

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
    /**
 * Update a rejected product and resubmit it for admin approval.
 */
public function resubmit(
    UpdateProductRequest $request,
    int $product,
    ProductService $productService
) {
    $vendorProfile = $request->user()->vendorProfile;

    if (!$vendorProfile) {
        return response()->json([
            'message' => 'You do not have a vendor profile.',
        ], 403);
    }

    $product = $vendorProfile->products()
        ->whereKey($product)
        ->firstOrFail();

    if ($product->status !== 'rejected') {
        return response()->json([
            'message' => 'Only rejected products can be resubmitted.',
        ], 422);
    }

    $data = $request->validated();

    if (empty($data)) {
        return response()->json([
            'message' => 'You must provide updated product data.',
        ], 422);
    }

    DB::transaction(function () use ($product, $data, $productService) {
        $productService->update($product, $data);

        $product->status = 'pending';
        $product->rejection_reason = null;
        $product->save();
    });

    $product->refresh()->load([
        'vendorProfile:id,store_name,slug',
        'category:id,name,slug',
        'primaryImage:id,product_id,image_path,is_primary,sort_order',
        'images:id,product_id,image_path,is_primary,sort_order,created_at',
    ]);

    return response()->json([
        'message' => 'Product updated and resubmitted successfully. Waiting for admin approval.',
        'data' => new ProductResource($product),
    ]);
}


}
