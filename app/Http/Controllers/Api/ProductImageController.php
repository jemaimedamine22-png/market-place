<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductImageRequest;
use App\Models\Product;
use App\Services\ProductImageService;
use Illuminate\Support\Facades\Gate;

class ProductImageController extends Controller
{
    protected ProductImageService $imageService;

    public function __construct(ProductImageService $imageService)
    {
        $this->imageService = $imageService;
    }

    /**
     * Upload an image for a product.
     */
    public function store(
        StoreProductImageRequest $request,
        Product $product
    ) {
        // Check whether the authenticated user
        // is allowed to manage this product.
        Gate::authorize('update', $product);

        // Upload the image.
        $image = $this->imageService->upload(
            $product,
            $request->file('image'),
            $request->boolean('is_primary', false),
            $request->integer('sort_order', 0)
        );

        return response()->json([
            'message' => 'Product image uploaded successfully.',
            'data' => [
                'id' => $image->id,
                'product_id' => $image->product_id,
                'image_path' => $image->image_path,
                'image_url' => asset('storage/' . $image->image_path),
                'is_primary' => $image->is_primary,
                'sort_order' => $image->sort_order,
            ],
        ], 201);
    }

    /**
 * Set an image as the primary image.
 */
public function setPrimary(Product $product, int $image)
{
    // Check whether the user can manage this product.
    Gate::authorize('update', $product);

    $image = $this->imageService->setPrimary(
        $product,
        $image
    );

    return response()->json([
        'message' => 'Primary image updated successfully.',
        'data' => [
            'id' => $image->id,
            'product_id' => $image->product_id,
            'image_path' => $image->image_path,
            'image_url' => asset('storage/' . $image->image_path),
            'is_primary' => $image->is_primary,
            'sort_order' => $image->sort_order,
        ],
    ]);
}
    public function destroy(Product $product, int $image)
    {
    // Check whether the user can manage this product.
        Gate::authorize('update', $product);

        $this->imageService->delete(
            $product,
            $image
        );

        return response()->json([
            'message' => 'Product image deleted successfully.',
        ]);
    }
}
