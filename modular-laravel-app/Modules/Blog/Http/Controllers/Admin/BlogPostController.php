<?php

namespace Modules\Blog\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Modules\Blog\Models\BlogPost;
use Modules\Blog\Models\BlogCategory;
use Modules\Blog\Http\Requests\BlogPostRequest;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class BlogPostController extends Controller
{
    public function __construct()
    {
        
    }

    
    public function index(Request $request)
    {
        $query = BlogPost::with(['category', 'author']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $posts = $query->orderBy('created_at', 'desc')->paginate(15);
        $categories = BlogCategory::all();

        return view('blog::admin.posts.index', compact('posts', 'categories'));
    }

    
    public function create()
    {
        $categories = BlogCategory::all();
        return view('blog::admin.posts.create', compact('categories'));
    }

    
    public function store(BlogPostRequest $request)
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($data['title']);
        $data['author_id'] = auth()->id();

        if ($data['status'] === 'published' && !isset($data['published_at'])) {
            $data['published_at'] = now();
        }

        BlogPost::create($data);

        return redirect()->route('admin.blog.posts.index')
            ->with('success', 'Blog post created successfully.');
    }

    
    public function show(BlogPost $post)
    {
        $post->load(['category', 'author']);
        return view('blog::admin.posts.show', compact('post'));
    }

    
    public function edit(BlogPost $post)
    {
        $categories = BlogCategory::all();
        return view('blog::admin.posts.edit', compact('post', 'categories'));
    }

    
    public function update(BlogPostRequest $request, BlogPost $post)
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($data['title']);

        if ($data['status'] === 'published') {
            if (empty($data['published_at']) || !$post->published_at) {
                $data['published_at'] = now();
            } else {
                $publishedAt = is_string($data['published_at']) 
                    ? \Carbon\Carbon::parse($data['published_at']) 
                    : $data['published_at'];
                if ($publishedAt > now()) {
                    $data['published_at'] = now();
                }
            }
        }

        $post->update($data);

        return redirect()->route('admin.blog.posts.index')
            ->with('success', 'Blog post updated successfully.');
    }

    
    public function destroy(BlogPost $post)
    {
        $post->delete();

        return redirect()->route('admin.blog.posts.index')
            ->with('success', 'Blog post deleted successfully.');
    }

    
    public function publish(BlogPost $post)
    {
        $publishedAt = $post->published_at;
        if (!$publishedAt || $publishedAt > now()) {
            $publishedAt = now();
        }

        $post->update([
            'status' => 'published',
            'published_at' => $publishedAt,
        ]);

        return back()->with('success', 'Blog post published successfully.');
    }

    
    public function unpublish(BlogPost $post)
    {
        $post->update(['status' => 'draft']);

        return back()->with('success', 'Blog post unpublished successfully.');
    }
}