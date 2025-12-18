<?php

namespace Modules\Blog\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Modules\Blog\Models\BlogCategory;
use Modules\Blog\Http\Requests\BlogCategoryRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BlogCategoryApiController extends Controller
{
    /**
     * Display a listing of categories
     */
    public function index(Request $request)
    {
        $categories = BlogCategory::withCount(['posts' => function ($query) {
            if (!auth()->check() || !auth()->user()->isAdmin()) {
                $query->published();
            }
        }])->orderBy('name')->get();

        return response()->json([
            'success' => true,
            'data' => $categories,
        ]);
    }

    /**
     * Store a newly created category
     */
    public function store(BlogCategoryRequest $request)
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($data['name']);

        $category = BlogCategory::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Category created successfully.',
            'data' => $category,
        ], 201);
    }

    /**
     * Display the specified category
     */
    public function show(BlogCategory $category)
    {
        $category->loadCount(['posts' => function ($query) {
            if (!auth()->check() || !auth()->user()->isAdmin()) {
                $query->published();
            }
        }]);

        return response()->json([
            'success' => true,
            'data' => $category,
        ]);
    }

    /**
     * Update the specified category
     */
    public function update(BlogCategoryRequest $request, BlogCategory $category)
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($data['name']);

        $category->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Category updated successfully.',
            'data' => $category,
        ]);
    }

    /**
     * Remove the specified category
     */
    public function destroy(BlogCategory $category)
    {
        if ($category->posts()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete category with existing posts.',
            ], 422);
        }

        $category->delete();

        return response()->json([
            'success' => true,
            'message' => 'Category deleted successfully.',
        ]);
    }
}

