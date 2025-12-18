<?php

namespace Modules\Product\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Modules\Product\Models\ProductCategory;
use Modules\Product\Http\Requests\ProductCategoryRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductCategoryApiController extends Controller
{
    
    public function index(Request $request)
    {
        $categories = ProductCategory::withCount(['products' => function ($query) {
            if (!auth()->check() || !auth()->user()->isAdmin()) {
                $query->active();
            }
        }])->with('parent')
        ->orderBy('name')
        ->get();

        return response()->json([
            'success' => true,
            'data' => $categories,
        ]);
    }

    
    public function store(ProductCategoryRequest $request)
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($data['name']);

        $category = ProductCategory::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Category created successfully.',
            'data' => $category,
        ], 201);
    }

    
    public function show(ProductCategory $category)
    {
        $category->loadCount('products');
        $category->load('parent');

        return response()->json([
            'success' => true,
            'data' => $category,
        ]);
    }

    
    public function update(ProductCategoryRequest $request, ProductCategory $category)
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($data['name']);

        if ($data['parent_id'] == $category->id) {
            return response()->json([
                'success' => false,
                'message' => 'Category cannot be its own parent.',
            ], 422);
        }

        $category->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Category updated successfully.',
            'data' => $category,
        ]);
    }

    
    public function destroy(ProductCategory $category)
    {
        if ($category->products()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete category with existing products.',
            ], 422);
        }

        if ($category->children()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete category with subcategories.',
            ], 422);
        }

        $category->delete();

        return response()->json([
            'success' => true,
            'message' => 'Category deleted successfully.',
        ]);
    }
}

