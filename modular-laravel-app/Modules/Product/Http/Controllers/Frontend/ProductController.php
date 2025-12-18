<?php

namespace Modules\Product\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Modules\Product\Models\Product;
use Modules\Product\Models\ProductCategory;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    
    public function index(Request $request)
    {
        $query = Product::with(['category', 'primaryImage'])
            ->active();

        if ($request->filled('category')) {
            $category = ProductCategory::where('slug', $request->category)->first();
            if ($category) {
                $query->where('category_id', $category->id);
            }
        }

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        if ($request->filled('in_stock') && $request->in_stock == '1') {
            $query->inStock();
        }

        $products = $query->orderBy('created_at', 'desc')->paginate(12);
        $categories = ProductCategory::withCount(['products' => function ($query) {
            $query->active();
        }])->get();

        return view('product::frontend.index', compact('products', 'categories'));
    }

    public function category(ProductCategory $category)
    {
        $products = Product::with(['category', 'primaryImage'])
            ->active()
            ->where('category_id', $category->id)
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        $categories = ProductCategory::withCount(['products' => function ($query) {
            $query->active();
        }])->get();

        return view('product::frontend.category', compact('products', 'categories', 'category'));
    }

   
    public function show(Product $product)
    {
        if ($product->status !== 'active') {
            abort(404);
        }

        $product->load(['category', 'images']);
        
        $relatedProducts = Product::with(['category', 'primaryImage'])
            ->active()
            ->where('id', '!=', $product->id)
            ->where('category_id', $product->category_id)
            ->limit(4)
            ->get();

        return view('product::frontend.show', compact('product', 'relatedProducts'));
    }
}

