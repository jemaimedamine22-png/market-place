<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Vendor\StoreProductRequest;
use App\Models\Category;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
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
                $storedPaths
            ) {
                $slug = Str::slug($data['name']);

                $baseSlug = $slug;
                $counter = 1;

                while ($vendorProfile->products()
                    ->where('slug', $slug)
                    ->exists()) {
                    $slug = $baseSlug . '-' . $counter++;
                }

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
            if (count($storedPaths)) {
                Storage::disk('public')->delete($storedPaths);
            }

            throw $exception;
        }

        return redirect()
            ->route('vendor.dashboard')
            ->with('success', 'تمت إضافة المنتج بنجاح، وهو الآن قيد المراجعة.');
    }
}
