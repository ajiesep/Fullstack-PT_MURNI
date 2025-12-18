@extends('layouts.app')

@section('title', 'Blog')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-lg-8">
            <h1 class="mb-4">
                <i class="fas fa-blog me-2"></i>Ajiesep Web Blog
            </h1>

            @if($featuredPosts->count() > 0)
            <div class="mb-5">
                <h2 class="h4 mb-3">Featured Posts</h2>
                <div class="row">
                    @foreach($featuredPosts as $post)
                    <div class="col-md-4 mb-3">
                        <div class="card h-100">
                            @if($post->featured_image)
                            <img src="{{ $post->featured_image }}" class="card-img-top" alt="{{ $post->title }}">
                            @endif
                            <div class="card-body">
                                <span class="badge bg-primary mb-2">Featured</span>
                                <h5 class="card-title">
                                    <a href="{{ route('blog.show', $post->slug) }}" class="text-decoration-none">
                                        {{ $post->title }}
                                    </a>
                                </h5>
                                <p class="card-text">{{ $post->excerpt }}</p>
                                <small class="text-muted">
                                    <i class="fas fa-user me-1"></i>{{ $post->author->name }}
                                    @if($post->published_at)
                                    <i class="fas fa-calendar ms-2 me-1"></i>{{ $post->published_at->format('M d, Y') }}
                                    @endif
                                </small>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <div class="row">
                @forelse($posts as $post)
                <div class="col-12 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                @if($post->featured_image)
                                <div class="col-md-3">
                                    <img src="{{ $post->featured_image }}" class="img-fluid rounded" alt="{{ $post->title }}">
                                </div>
                                <div class="col-md-9">
                                @else
                                <div class="col-12">
                                @endif
                                    <h5 class="card-title">
                                        <a href="{{ route('blog.show', $post->slug) }}" class="text-decoration-none">
                                            {{ $post->title }}
                                        </a>
                                    </h5>
                                    
                                    @if($post->category)
                                    <span class="badge bg-secondary mb-2">{{ $post->category->name }}</span>
                                    @endif
                                    
                                    <p class="card-text">{{ $post->excerpt }}</p>
                                    
                                    <div class="d-flex justify-content-between align-items-center">
                                        <small class="text-muted">
                                            <i class="fas fa-user me-1"></i>{{ $post->author->name }}
                                            @if($post->published_at)
                                            <i class="fas fa-calendar ms-2 me-1"></i>{{ $post->published_at->format('M d, Y') }}
                                            @endif
                                        </small>
                                        <a href="{{ route('blog.show', $post->slug) }}" class="btn btn-outline-primary btn-sm">
                                            Read More <i class="fas fa-arrow-right ms-1"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>No blog posts found.
                    </div>
                </div>
                @endforelse
            </div>

            {{ $posts->links() }}
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-list me-2"></i>Categories
                    </h5>
                </div>
                <div class="card-body">
                    @forelse($categories as $category)
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <a href="{{ route('blog.category', $category->slug) }}" class="text-decoration-none">
                            {{ $category->name }}
                        </a>
                        <span class="badge bg-light text-dark">{{ $category->posts_count }}</span>
                    </div>
                    @empty
                    <p class="text-muted mb-0">No categories found.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection