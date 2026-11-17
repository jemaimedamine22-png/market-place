<?php

namespace App\Services;

use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductService
{
    /**
     * Create a new product for the authenticated vendor.
     */
    public function create(User $user, array $data): Product
    {
        return DB::transaction(function () use ($user, $data) {

            // Get the vendor profile of the authenticated user
            $vendorProfile = $user->vendorProfile;

            if (!$vendorProfile) {
                throw new \RuntimeException(
                    'User does not have a vendor profile.'
                );
            }

            // Generate a unique product slug
            $slug = $this->generateUniqueSlug(
                $vendorProfile->id,
                $data['name']
            );

            // Create the product through the vendor relationship
            return $vendorProfile->products()->create([
                'category_id' => $data['category_id'] ?? null,
                'name' => $data['name'],
                'slug' => $slug,
                'description' => $data['description'] ?? null,
                'price' => $data['price'],
                'quantity' => $data['quantity'],
                'status' => 'pending',
            ]);
        });
    }

    /**
     * Update an existing product.
     */
    public function update(Product $product, array $data): Product
    {
        return DB::transaction(function () use ($product, $data) {

            // Regenerate slug only when the product name changes
            if (
                isset($data['name']) &&
                $data['name'] !== $product->name
            ) {
                $data['slug'] = $this->generateUniqueSlug(
                    $product->vendor_profile_id,
                    $data['name'],
                    $product->id
                );
            }

            // Never allow changing ownership or approval status here
            unset(
                $data['vendor_profile_id'],
                $data['status'],
                $data['slug'],
                $data['id']
            );

            if (isset($data['name']) && $data['name'] !== $product->name) {
                $data['slug'] = $this->generateUniqueSlug(
                    $product->vendor_profile_id,
                    $data['name'],
                    $product->id
                );
            }

            $product->update($data);

            return $product->refresh();
        });
    }

    /**
     * Delete a product.
     */
    public function delete(Product $product): bool
    {
        return DB::transaction(function () use ($product) {
            return $product->delete();
        });
    }

    /**
     * Generate a unique slug for a vendor product.
     */
    private function generateUniqueSlug(
        int $vendorProfileId,
        string $name,
        ?int $ignoreProductId = null
    ): string {
        $baseSlug = Str::slug($name);

        if ($baseSlug === '') {
            $baseSlug = 'product';
        }

        $slug = $baseSlug;
        $counter = 1;

        while (
            Product::where('vendor_profile_id', $vendorProfileId)
                ->where('slug', $slug)
                ->when(
                    $ignoreProductId,
                    fn ($query) => $query->where('id', '!=', $ignoreProductId)
                )
                ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
