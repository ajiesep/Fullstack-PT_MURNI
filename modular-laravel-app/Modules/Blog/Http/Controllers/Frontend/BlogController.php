<?php

namespace Modules\Blog\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Modules\Blog\Models\BlogPost;
use Modules\Blog\Models\BlogCategory;

class BlogController extends Controller
{
    
    public function index()
    {
        $posts = BlogPost::with(['category', 'author'])
            ->published()
            ->orderBy('published_at', 'desc')
            ->paginate(10);

        
        $categories = BlogCategory::withCount(['posts' => function ($query) {
            $query->published();
        }])->orderBy('name')->get();

        $featuredPosts = BlogPost::with(['category', 'author'])
            ->published()
            ->featured()
            ->limit(3)
            ->get();

        return view('blog::frontend.index', compact('posts', 'categories', 'featuredPosts'));
    }

    
    public function category(BlogCategory $category)
    {
        $posts = BlogPost::with(['category', 'author'])
            ->published()
            ->where('category_id', $category->id)
            ->orderBy('published_at', 'desc')
            ->paginate(10);

        
        $categories = BlogCategory::withCount(['posts' => function ($query) {
            $query->published();
        }])->orderBy('name')->get();

        return view('blog::frontend.category', compact('posts', 'categories', 'category'));
    }

    
    public function show(BlogPost $post)
    {
        if (!$post->isPublished()) {
            abort(404);
        }

        $post->load(['category', 'author']);

        $relatedPosts = BlogPost::with(['category', 'author'])
            ->published()
            ->where('id', '!=', $post->id)
            ->where('category_id', $post->category_id)
            ->limit(3)
            ->get();

        return view('blog::frontend.show', compact('post', 'relatedPosts'));
    }
}