@extends('layouts.admin')

@section('title', 'View Blog Post')
@section('page-title', 'View Blog Post')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <a href="{{ route('admin.blog.posts.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Back to Posts
                </a>
            </div>
            <div>
                <a href="{{ route('admin.blog.posts.edit', $post) }}" class="btn btn-primary">
                    <i class="fas fa-edit me-2"></i>Edit Post
                </a>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Post Details</h5>
                    <div>
                        @if($post->status === 'published')
                        <span class="badge bg-success">Published</span>
                        @elseif($post->status === 'draft')
                        <span class="badge bg-warning">Draft</span>
                        @else
                        <span class="badge bg-secondary">Archived</span>
                        @endif
                        @if($post->is_featured)
                        <span class="badge bg-info">Featured</span>
                        @endif
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-8">
                        <h2 class="mb-3">{{ $post->title }}</h2>
                        
                        @if($post->excerpt)
                        <p class="lead text-muted">{{ $post->excerpt }}</p>
                        @endif

                        <div class="mb-3">
                            <strong>Content:</strong>
                            <div class="mt-2 p-3 bg-light rounded">
                                {!! nl2br(e($post->content)) !!}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h6 class="card-title">Post Information</h6>
                                
                                <div class="mb-3">
                                    <strong>Category:</strong><br>
                                    @if($post->category)
                                    <span class="badge bg-secondary">{{ $post->category->name }}</span>
                                    @else
                                    <span class="text-muted">No Category</span>
                                    @endif
                                </div>

                                <div class="mb-3">
                                    <strong>Author:</strong><br>
                                    {{ $post->author->name }}
                                </div>

                                <div class="mb-3">
                                    <strong>Status:</strong><br>
                                    @if($post->status === 'published')
                                    <span class="badge bg-success">Published</span>
                                    @elseif($post->status === 'draft')
                                    <span class="badge bg-warning">Draft</span>
                                    @else
                                    <span class="badge bg-secondary">Archived</span>
                                    @endif
                                </div>

                                <div class="mb-3">
                                    <strong>Created:</strong><br>
                                    {{ $post->created_at->format('M d, Y H:i') }}
                                </div>

                                <div class="mb-3">
                                    <strong>Updated:</strong><br>
                                    {{ $post->updated_at->format('M d, Y H:i') }}
                                </div>

                                @if($post->published_at)
                                <div class="mb-3">
                                    <strong>Published:</strong><br>
                                    {{ $post->published_at->format('M d, Y H:i') }}
                                </div>
                                @endif

                                @if($post->featured_image)
                                <div class="mb-3">
                                    <strong>Featured Image:</strong><br>
                                    <img src="{{ $post->featured_image }}" alt="Featured Image" class="img-fluid rounded mt-2" style="max-height: 200px;">
                                </div>
                                @endif
                            </div>
                        </div>

                        <div class="card mt-3">
                            <div class="card-body">
                                <h6 class="card-title">SEO Information</h6>
                                
                                @if($post->meta_title)
                                <div class="mb-2">
                                    <strong>Meta Title:</strong><br>
                                    <small>{{ $post->meta_title }}</small>
                                </div>
                                @endif

                                @if($post->meta_description)
                                <div class="mb-2">
                                    <strong>Meta Description:</strong><br>
                                    <small>{{ $post->meta_description }}</small>
                                </div>
                                @endif

                                <div class="mb-2">
                                    <strong>Slug:</strong><br>
                                    <small class="text-muted">{{ $post->slug }}</small>
                                </div>
                            </div>
                        </div>

                        <div class="mt-3">
                            <div class="btn-group w-100" role="group">
                                @if($post->status !== 'published')
                                <form action="{{ route('admin.blog.posts.publish', $post) }}" method="POST" class="flex-fill">
                                    @csrf
                                    <button type="submit" class="btn btn-success w-100">
                                        <i class="fas fa-check me-2"></i>Publish
                                    </button>
                                </form>
                                @else
                                <form action="{{ route('admin.blog.posts.unpublish', $post) }}" method="POST" class="flex-fill">
                                    @csrf
                                    <button type="submit" class="btn btn-warning w-100">
                                        <i class="fas fa-pause me-2"></i>Unpublish
                                    </button>
                                </form>
                                @endif
                                
                                <form action="{{ route('admin.blog.posts.destroy', $post) }}" method="POST" class="flex-fill"
                                      onsubmit="return confirm('Are you sure you want to delete this post?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger w-100">
                                        <i class="fas fa-trash me-2"></i>Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection



