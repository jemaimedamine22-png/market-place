<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,

            'name' => $this->name,

            'slug' => $this->slug,

            'description' => $this->description,

            'price' => $this->price,

            'quantity' => $this->quantity,

            'status' => $this->status,

            'rejection_reason' => $this->rejection_reason,

            'vendor' => [
                'id' => $this->vendorProfile?->id,
                'store_name' => $this->vendorProfile?->store_name,
                'slug' => $this->vendorProfile?->slug,
            ],

            'category' => $this->category ? [
                'id' => $this->category->id,
                'name' => $this->category->name,
                'slug' => $this->category->slug,
            ] : null,

            'primary_image' => $this->whenLoaded(
                'primaryImage',
                fn () => $this->primaryImage
                    ? new ProductImageResource($this->primaryImage)
                    : null
            ),

            'images' => ProductImageResource::collection(
                $this->whenLoaded('images')
            ),

            'created_at' => $this->created_at,
        ];
    }
}

