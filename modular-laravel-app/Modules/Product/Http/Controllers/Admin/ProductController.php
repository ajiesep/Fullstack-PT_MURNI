<?php

namespace Modules\Product\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Modules\Product\Models\Product;
use Modules\Product\Models\ProductCategory;
use Modules\Product\Http\Requests\ProductRequest;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function __construct()
    {
    }

    
    public function index(Request $request)
    {
        $query = Product::with(['category', 'primaryImage']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $products = $query->orderBy('created_at', 'desc')->paginate(15);
        $categories = ProductCategory::all();

        return view('product::admin.products.index', compact('products', 'categories'));
    }

    
    public function create()
    {
        $categories = ProductCategory::all();
        return view('product::admin.products.create', compact('categories'));
    }

    
    public function store(ProductRequest $request)
    {
        $data = $request->validated();
        $data['slug'] = $data['slug'] ?? Str::slug($data['name']);

        $product = Product::create($data);

        return redirect()->route('admin.product.products.index')
            ->with('success', 'Product created successfully.');
    }

    
    public function show(Product $product)
    {
        $product->load(['category', 'images']);
        return view('product::admin.products.show', compact('product'));
    }

    
    public function edit(Product $product)
    {
        $categories = ProductCategory::all();
        $product->load('images');
        return view('product::admin.products.edit', compact('product', 'categories'));
    }

    
    public function update(ProductRequest $request, Product $product)
    {
        $data = $request->validated();
        $data['slug'] = $data['slug'] ?? Str::slug($data['name']);

        $product->update($data);

        return redirect()->route('admin.product.products.index')
            ->with('success', 'Product updated successfully.');
    }

    
    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('admin.product.products.index')
            ->with('success', 'Product deleted successfully.');
    }
}

