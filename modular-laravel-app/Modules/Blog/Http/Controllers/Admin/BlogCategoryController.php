<?php

namespace Modules\Blog\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Modules\Blog\Models\BlogCategory;
use Modules\Blog\Http\Requests\BlogCategoryRequest;
use Illuminate\Support\Str;

class BlogCategoryController extends Controller
{
    public function __construct()
    {
        
    }

    
    public function index()
    {
        $categories = BlogCategory::withCount('posts')->orderBy('name')->paginate(15);
        return view('blog::admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('blog::admin.categories.create');
    }

    
    public function store(BlogCategoryRequest $request)
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($data['name']);

        BlogCategory::create($data);

        return redirect()->route('admin.blog.categories.index')
            ->with('success', 'Category created successfully.');
    }

    
    public function show(BlogCategory $category)
    {
        $category->loadCount('posts');
        return view('blog::admin.categories.show', compact('category'));
    }

    
    public function edit(BlogCategory $category)
    {
        return view('blog::admin.categories.edit', compact('category'));
    }

    
    public function update(BlogCategoryRequest $request, BlogCategory $category)
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($data['name']);

        $category->update($data);

        return redirect()->route('admin.blog.categories.index')
            ->with('success', 'Category updated successfully.');
    }

    
    public function destroy(BlogCategory $category)
    {
        if ($category->posts()->count() > 0) {
            return back()->with('error', 'Cannot delete category with existing posts.');
        }

        $category->delete();

        return redirect()->route('admin.blog.categories.index')
            ->with('success', 'Category deleted successfully.');
    }
}