<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Vendor\StoreProductRequest;
use App\Http\Requests\Vendor\UpdateProductRequest;
use App\Models\InventoryReservation;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

class ProductController extends Controller
{
    /**
     * Show the create product form.
     */
    public function create()
    {
        $vendorProfile = auth()->user()->vendorProfile;

        abort_unless($vendorProfile, 403);

        $categories = Category::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('vendor.products.create', compact('categories'));
    }

    /**
     * Store a new product.
     */
    public function store(StoreProductRequest $request)
    {
        $vendorProfile = $request->user()->vendorProfile;

        abort_unless($vendorProfile, 403);

        $data = $request->validated();
        $storedPaths = [];

        try {
            $product = DB::transaction(function () use (
                $vendorProfile,
                $data,
                &$storedPaths
            ) {
                $slug = $this->generateUniqueSlug(
                    $vendorProfile,
                    $data['name']
                );

                $product = $vendorProfile->products()->create([
                    'category_id' => $data['category_id'] ?? null,
                    'name' => $data['name'],
                    'slug' => $slug,
                    'description' => $data['description'] ?? null,
                    'price' => $data['price'],
                    'quantity' => $data['quantity'],
                    'status' => 'pending',
                ]);

                foreach ($data['images'] ?? [] as $index => $image) {
                    $path = Storage::disk('public')
                        ->putFile('products', $image);

                    if (! $path) {
                        throw new \RuntimeException(
                            'تعذر حفظ صورة المنتج.'
                        );
                    }

                    $storedPaths[] = $path;

                    $product->images()->create([
                        'image_path' => $path,
                        'is_primary' => $index === 0,
                        'sort_order' => $index,
                    ]);
                }

                return $product;
            });
        } catch (Throwable $exception) {
            Storage::disk('public')->delete($storedPaths);

            throw $exception;
        }

        return redirect()
            ->route('vendor.dashboard')
            ->with('success', 'تمت إضافة المنتج بنجاح، وهو الآن قيد المراجعة.');
    }

    /**
     * Show the edit product form.
     */
    public function edit(Product $product)
    {
        $vendorProfile = auth()->user()->vendorProfile;

        abort_unless(
            $vendorProfile &&
            $product->vendor_profile_id === $vendorProfile->id,
            403
        );

        $product->load('images');

        $categories = Category::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('vendor.products.edit', compact(
            'product',
            'categories'
        ));
    }

    /**
     * Update an existing product.
     */
    public function update(
        UpdateProductRequest $request,
        Product $product
    ) {
        $vendorProfile = $request->user()->vendorProfile;

        abort_unless(
            $vendorProfile &&
            $product->vendor_profile_id === $vendorProfile->id,
            403
        );

        $data = $request->validated();
        $storedPaths = [];
        $deletedPaths = [];

        try {
            DB::transaction(function () use (
                $product,
                $data,
                &$storedPaths,
                &$deletedPaths
            ) {
                $deleteIds = $data['delete_images'] ?? [];

                $imagesToDelete = $product->images()
                    ->whereIn('id', $deleteIds)
                    ->get();

                $remainingCount = $product->images()->count()
                    - $imagesToDelete->count()
                    + count($data['images'] ?? []);

                if ($remainingCount > 5) {
                    throw ValidationException::withMessages([
                        'images' => 'الحد الأقصى هو 5 صور للمنتج.',
                    ]);
                }

                foreach ($imagesToDelete as $image) {
                    $deletedPaths[] = $image->image_path;
                    $image->delete();
                }

                $slug = $this->generateUniqueSlug(
                    $product->vendorProfile,
                    $data['name'],
                    $product->id
                );

                $product->update([
                    'category_id' => $data['category_id'] ?? null,
                    'name' => $data['name'],
                    'slug' => $slug,
                    'description' => $data['description'] ?? null,
                    'price' => $data['price'],
                    'quantity' => $data['quantity'],
                    'status' => 'pending',
                    'rejection_reason' => null,
                ]);

                foreach ($data['images'] ?? [] as $image) {
                    $path = Storage::disk('public')
                        ->putFile('products', $image);

                    if (! $path) {
                        throw new \RuntimeException(
                            'تعذر حفظ صورة المنتج.'
                        );
                    }

                    $storedPaths[] = $path;

                    $product->images()->create([
                        'image_path' => $path,
                        'is_primary' => false,
                        'sort_order' => $product->images()->count(),
                    ]);
                }

                // Ensure the product always has a primary image
                if (! $product->images()
                    ->where('is_primary', true)
                    ->exists()) {

                    $firstImage = $product->images()
                        ->orderBy('sort_order')
                        ->first();

                    if ($firstImage) {
                        $firstImage->update([
                            'is_primary' => true,
                        ]);
                    }
                }
            });
        } catch (Throwable $exception) {
            Storage::disk('public')->delete($storedPaths);

            throw $exception;
        }

        // Delete old image files only after successful database commit
        Storage::disk('public')->delete($deletedPaths);

        return redirect()
            ->route('vendor.dashboard')
            ->with('success', 'تم تحديث المنتج بنجاح، وهو الآن قيد المراجعة.');
    }

    /**
     * Delete a product belonging to the authenticated vendor.
     */
    public function destroy(Product $product)
{
    $vendorProfile = auth()->user()->vendorProfile;

    abort_unless(
        $vendorProfile &&
        $product->vendor_profile_id === $vendorProfile->id,
        403
    );

    // منع حذف المنتج إذا كان مرتبطاً بأي سجل حجز مخزون
    $hasReservations = InventoryReservation::query()
        ->where('product_id', $product->id)
        ->exists();

    if ($hasReservations) {
        return redirect()
            ->route('vendor.dashboard')
            ->with(
                'error',
                'لا يمكن حذف هذا المنتج لأنه مرتبط بسجلات حجوزات المخزون.'
            );
    }

    $imagePaths = $product->images()
        ->pluck('image_path')
        ->all();

    DB::transaction(function () use ($product) {
        $product->delete();
    });

    Storage::disk('public')->delete($imagePaths);

    return redirect()
        ->route('vendor.dashboard')
        ->with('success', 'تم حذف المنتج بنجاح.');
}

    /**
     * Generate a unique slug for a vendor product.
     */
    private function generateUniqueSlug(
        $vendorProfile,
        string $name,
        ?int $ignoreProductId = null
    ): string {
        $baseSlug = Str::slug($name);

        if ($baseSlug === '') {
            $baseSlug = 'product';
        }

        $slug = $baseSlug;
        $counter = 1;

        while ($vendorProfile->products()
            ->where('slug', $slug)
            ->when(
                $ignoreProductId,
                fn ($query) => $query->where('id', '!=', $ignoreProductId)
            )
            ->exists()) {

            $slug = $baseSlug . '-' . $counter++;
        }

        return $slug;
    }
}
