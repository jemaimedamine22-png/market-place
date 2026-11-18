<?php

namespace App\Services;

use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProductImageService
{
    /**
     * Upload an image and attach it to a product.
     */
    public function upload(
        Product $product,
        UploadedFile $file,
        bool $isPrimary = false,
        int $sortOrder = 0
    ): ProductImage {

        // Store the physical file.
        $path = $file->store('products', 'public');

        try {
            return DB::transaction(function () use (
                $product,
                $path,
                $isPrimary,
                $sortOrder
            ) {
                // Lock the product row to avoid concurrent
                // primary-image updates for the same product.
                $product = Product::whereKey($product->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                // If this image is primary, remove primary
                // status from the previous primary image.
                if ($isPrimary) {
                    $product->images()
                        ->where('is_primary', true)
                        ->update(['is_primary' => false]);
                }

                // Create the image through the product relation.
                return $product->images()->create([
                    'image_path' => $path,
                    'is_primary' => $isPrimary,
                    'sort_order' => $sortOrder,
                ]);
            });
        } catch (\Throwable $exception) {
            // If database insertion fails, remove the uploaded file.
            Storage::disk('public')->delete($path);

            throw $exception;
        }
    }

    /**
     * Set an image as the primary image for a product.
     */

public function setPrimary(
    Product $product,
    int $imageId
): ProductImage {

    return DB::transaction(function () use ($product, $imageId) {

        // Lock the product row.
        $product = Product::whereKey($product->id)
            ->lockForUpdate()
            ->firstOrFail();

        // Find the selected image belonging to this product.
        $image = $product->images()
            ->whereKey($imageId)
            ->firstOrFail();

        // Set all OTHER images as non-primary.
        $product->images()
            ->where('id', '!=', $image->id)
            ->update([
                'is_primary' => false,
            ]);

        // Set the selected image as primary.
        $image->is_primary = true;
        $image->save();

        return $image->refresh();
    });
}


/**
 * Delete an image from a product.
 */
public function delete(
    Product $product,
    int $imageId
): bool {

    // Find the image belonging to this product.
    $image = $product->images()
        ->whereKey($imageId)
        ->firstOrFail();

    $path = $image->image_path;

    // Delete the database record first.
    $deleted = DB::transaction(function () use ($image) {
        return $image->delete();
    });

    // Delete the physical file only after DB deletion succeeds.
    if ($deleted && $path) {
        Storage::disk('public')->delete($path);
    }

    return $deleted;
}


}
