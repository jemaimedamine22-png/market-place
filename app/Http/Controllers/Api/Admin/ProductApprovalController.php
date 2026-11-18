<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\RejectProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ProductApprovalController extends Controller
{
    /**
     * Display products waiting for admin approval.
     */
    public function pending(Request $request)
    {
        $products = Product::with([
            'vendorProfile:id,store_name,slug',
            'category:id,name,slug',
            'primaryImage:id,product_id,image_path,is_primary,sort_order',
        ])
            ->where('status', 'pending')
            ->latest()
            ->paginate(12);

        return ProductResource::collection($products);
    }

    /**
     * Approve a pending product.
     */
    public function approve(Product $product)
    {
        Gate::authorize('approve', $product);

        if ($product->status !== 'pending') {
            return response()->json([
                'message' => 'Only pending products can be approved.',
            ], 422);
        }

        $product->status = 'approved';
        $product->rejection_reason = null;
        $product->save();

        return response()->json([
            'message' => 'Product approved successfully.',
            'data' => new ProductResource(
                $product->load([
                    'vendorProfile:id,store_name,slug',
                    'category:id,name,slug',
                    'primaryImage:id,product_id,image_path,is_primary,sort_order',
                ])
            ),
        ]);
    }

    /**
     * Reject a pending product with a reason.
     */
    public function reject(
        RejectProductRequest $request,
        Product $product
    ) {
        Gate::authorize('reject', $product);

        if ($product->status !== 'pending') {
            return response()->json([
                'message' => 'Only pending products can be rejected.',
            ], 422);
        }

        $product->status = 'rejected';

        $product->rejection_reason = $request->validated(
            'rejection_reason'
        );

        $product->save();

        return response()->json([
            'message' => 'Product rejected successfully.',
            'data' => new ProductResource(
                $product->load([
                    'vendorProfile:id,store_name,slug',
                    'category:id,name,slug',
                    'primaryImage:id,product_id,image_path,is_primary,sort_order',
                ])
            ),
        ]);
    }
}