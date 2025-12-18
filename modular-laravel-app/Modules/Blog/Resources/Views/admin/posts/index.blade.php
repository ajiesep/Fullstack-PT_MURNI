@extends('layouts.admin')

@section('title', 'Blog Posts')
@section('page-title', 'Blog Posts')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Blog Posts</h2>
    <a href="{{ route('admin.blog.posts.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Create New Post
    </a>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">All Status</option>
                    <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Published</option>
                    <option value="archived" {{ request('status') === 'archived' ? 'selected' : '' }}>Archived</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Category</label>
                <select name="category" class="form-select">
                    <option value="">All Categories</option>
                    @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Search</label>
                <input type="text" name="search" class="form-control" placeholder="Search posts..." value="{{ request('search') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label">&nbsp;</label>
                <div class="d-grid">
                    <button type="submit" class="btn btn-outline-primary">Filter</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Posts Table -->
<div class="card">
    <div class="card-body">
        @if($posts->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Author</th>
                        <th>Status</th>
                        <th>Published</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($posts as $post)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                @if($post->is_featured)
                                <i class="fas fa-star text-warning me-2" title="Featured"></i>
                                @endif
                                <div>
                                    <strong>{{ $post->title }}</strong>
                                    <br>
                                    <small class="text-muted">{{ Str::limit($post->excerpt, 60) }}</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            @if($post->category)
                            <span class="badge bg-secondary">{{ $post->category->name }}</span>
                            @else
                            <span class="text-muted">No Category</span>
                            @endif
                        </td>
                        <td>{{ $post->author->name }}</td>
                        <td>
                            @if($post->status === 'published')
                            <span class="badge bg-success">Published</span>
                            @elseif($post->status === 'draft')
                            <span class="badge bg-warning">Draft</span>
                            @else
                            <span class="badge bg-secondary">Archived</span>
                            @endif
                        </td>
                        <td>
                            @if($post->published_at)
                            {{ $post->published_at->format('M d, Y') }}
                            @else
                            <span class="text-muted">Not published</span>
                            @endif
                        </td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('admin.blog.posts.show', $post) }}" class="btn btn-sm btn-outline-info">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.blog.posts.edit', $post) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-edit"></i>
                                </a>
                                
                                @if($post->status !== 'published')
                                <form action="{{ route('admin.blog.posts.publish', $post) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-success" title="Publish">
                                        <i class="fas fa-check"></i>
                                    </button>
                                </form>
                                @else
                                <form action="{{ route('admin.blog.posts.unpublish', $post) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-warning" title="Unpublish">
                                        <i class="fas fa-pause"></i>
                                    </button>
                                </form>
                                @endif
                                
                                <form action="{{ route('admin.blog.posts.destroy', $post) }}" method="POST" class="d-inline" 
                                      onsubmit="return confirm('Are you sure you want to delete this post?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        {{ $posts->links() }}
        @else
        <div class="text-center py-4">
            <i class="fas fa-blog fa-3x text-muted mb-3"></i>
            <h5>No blog posts found</h5>
            <p class="text-muted">Create your first blog post to get started.</p>
            <a href="{{ route('admin.blog.posts.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Create New Post
            </a>
        </div>
        @endif
    </div>
</div>
@endsection