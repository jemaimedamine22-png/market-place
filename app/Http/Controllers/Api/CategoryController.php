<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\JsonResponse;

class CategoryController extends Controller
{
    /**
     * Display active categories with their active subcategories.
     */
    public function index(): JsonResponse
    {
        $categories = Category::query()
            ->whereNull('parent_id')
            ->where('is_active', true)
            ->with([
                'children' => function ($query) {
                    $query->where('is_active', true)
                        ->orderBy('name');
                },
            ])
            ->orderBy('name')
            ->get();

        return response()->json([
            'message' => 'Categories retrieved successfully.',
            'data' => $categories,
        ]);
    }

    /**
     * Display a single active category.
     */
    public function show(Category $category): JsonResponse
    {
        abort_unless($category->is_active, 404);

        $category->load([
            'parent',
            'children' => function ($query) {
                $query->where('is_active', true)
                    ->orderBy('name');
            },
        ]);

        return response()->json([
            'message' => 'Category retrieved successfully.',
            'data' => $category,
        ]);
    }
}