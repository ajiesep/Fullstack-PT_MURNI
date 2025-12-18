<?php

namespace Modules\Product\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Modules\Product\Models\ProductCategory;
use Modules\Product\Http\Requests\ProductCategoryRequest;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class ProductCategoryController extends Controller
{
    public function __construct()
    {
    }

    
    public function index()
    {
        $categories = ProductCategory::withCount('products')
            ->with('parent')
            ->orderBy('name')
            ->paginate(15);
        
        return view('product::admin.categories.index', compact('categories'));
    }

    
    public function create()
    {
        $categories = ProductCategory::whereNull('parent_id')->get();
        return view('product::admin.categories.create', compact('categories'));
    }

    
    public function store(ProductCategoryRequest $request)
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($data['name']);

        ProductCategory::create($data);

        return redirect()->route('admin.product.categories.index')
            ->with('success', 'Category created successfully.');
    }

    
    public function show(ProductCategory $category)
    {
        $category->loadCount('products');
        $category->load(['parent', 'children']);
        return view('product::admin.categories.show', compact('category'));
    }

    public function edit(ProductCategory $category)
    {
        $categories = ProductCategory::whereNull('parent_id')
            ->where('id', '!=', $category->id)
            ->get();
        return view('product::admin.categories.edit', compact('category', 'categories'));
    }

    
    public function update(ProductCategoryRequest $request, ProductCategory $category)
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($data['name']);

        if ($data['parent_id'] == $category->id) {
            return back()->withErrors(['parent_id' => 'Category cannot be its own parent.']);
        }

        $category->update($data);

        return redirect()->route('admin.product.categories.index')
            ->with('success', 'Category updated successfully.');
    }

    
    public function destroy(ProductCategory $category)
    {
        if ($category->products()->count() > 0) {
            return back()->with('error', 'Cannot delete category with existing products.');
        }

        if ($category->children()->count() > 0) {
            return back()->with('error', 'Cannot delete category with subcategories. Please delete subcategories first.');
        }

        $category->delete();

        return redirect()->route('admin.product.categories.index')
            ->with('success', 'Category deleted successfully.');
    }
}

