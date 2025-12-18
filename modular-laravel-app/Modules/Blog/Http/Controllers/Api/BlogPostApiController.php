<?php

namespace Modules\Blog\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Modules\Blog\Models\BlogPost;
use Modules\Blog\Models\BlogCategory;
use Modules\Blog\Http\Requests\BlogPostRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BlogPostApiController extends Controller
{
    /**
     * Display a listing of blog posts
     */
    public function index(Request $request)
    {
        $query = BlogPost::with(['category', 'author']);

        // For public API, only show published posts
        if (!$request->user() || !$request->user()->isAdmin()) {
            $query->published();
        } else {
            // Admin can filter by status
            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }
        }

        if ($request->filled('category')) {
            $category = BlogCategory::where('slug', $request->category)->first();
            if ($category) {
                $query->where('category_id', $category->id);
            }
        }

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('featured')) {
            $query->where('is_featured', true);
        }

        $posts = $query->orderBy('published_at', 'desc')
            ->paginate($request->get('per_page', 15));

        return response()->json([
            'success' => true,
            'data' => $posts->items(),
            'pagination' => [
                'current_page' => $posts->currentPage(),
                'last_page' => $posts->lastPage(),
                'per_page' => $posts->perPage(),
                'total' => $posts->total(),
            ],
        ]);
    }

    /**
     * Store a newly created blog post
     */
    public function store(BlogPostRequest $request)
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($data['title']);
        $data['author_id'] = $request->user()->id;

        if ($data['status'] === 'published' && !isset($data['published_at'])) {
            $data['published_at'] = now();
        }

        $post = BlogPost::create($data);
        $post->load(['category', 'author']);

        return response()->json([
            'success' => true,
            'message' => 'Blog post created successfully.',
            'data' => $post,
        ], 201);
    }

    /**
     * Display the specified blog post
     */
    public function show(BlogPost $post)
    {
        // Check if post is published for non-admin users
        if (!auth()->check() || !auth()->user()->isAdmin()) {
            if (!$post->isPublished()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Post not found.',
                ], 404);
            }
        }

        $post->load(['category', 'author']);

        return response()->json([
            'success' => true,
            'data' => $post,
        ]);
    }

    /**
     * Update the specified blog post
     */
    public function update(BlogPostRequest $request, BlogPost $post)
    {
        $data = $request->validated();
        $data['slug'] = $data['slug'] ?? Str::slug($data['title']);

        if ($data['status'] === 'published' && !isset($data['published_at'])) {
            $data['published_at'] = now();
        }

        $post->update($data);
        $post->load(['category', 'author']);

        return response()->json([
            'success' => true,
            'message' => 'Blog post updated successfully.',
            'data' => $post,
        ]);
    }

    /**
     * Remove the specified blog post
     */
    public function destroy(BlogPost $post)
    {
        $post->delete();

        return response()->json([
            'success' => true,
            'message' => 'Blog post deleted successfully.',
        ]);
    }
}

