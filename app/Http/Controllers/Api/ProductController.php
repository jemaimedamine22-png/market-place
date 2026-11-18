<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Http\Resources\ProductImageResource;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use App\Services\ProductService;
use Illuminate\Support\Facades\Gate;

class ProductController extends Controller
{
    protected ProductService $productService;

    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }

    /**
     * Display all approved products.
     */
    

public function index()
{
    $products = Product::with([
        'vendorProfile:id,store_name,slug',
        'category:id,name,slug',
        'primaryImage:id,product_id,image_path,is_primary,sort_order',
    ])
        ->where('status', 'approved')
        ->latest()
        ->paginate(12);

    return ProductResource::collection($products);
}



    /**
     * Display one approved product.
     */
    

public function show(Product $product)
{
    abort_unless($product->status === 'approved', 404);

    $product->load([
        'vendorProfile:id,store_name,slug',
        'category:id,name,slug',
        'primaryImage:id,product_id,image_path,is_primary,sort_order',
        'images' => function ($query) {
            $query->select([
                'id',
                'product_id',
                'image_path',
                'is_primary',
                'sort_order',
                'created_at',
            ])
                ->orderByDesc('is_primary')
                ->orderBy('sort_order')
                ->orderBy('id');
        },
    ]);

    return new ProductResource($product);
}



    /**
     * Store a newly created product.
     */
    public function store(StoreProductRequest $request)
    {
        Gate::authorize('create', Product::class);

        $product = $this->productService->create(
            $request->user(),
            $request->validated()
        );

        return response()->json([
            'message' => 'Product submitted successfully. Waiting for admin approval.',
            'data' => $product,
        ], 201);
    }

    /**
     * Update the specified product.
     */
    public function update(
        UpdateProductRequest $request,
        Product $product
    ) {
        Gate::authorize('update', $product);

        $product = $this->productService->update(
            $product,
            $request->validated()
        );

        return response()->json([
            'message' => 'Product updated successfully.',
            'data' => $product,
        ]);
    }

    /**
     * Delete the specified product.
     */
    public function destroy(Product $product)
    {
        Gate::authorize('delete', $product);

        $this->productService->delete($product);

        return response()->json([
            'message' => 'Product deleted successfully.',
        ]);
    }
}


