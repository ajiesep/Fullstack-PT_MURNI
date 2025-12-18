@extends('layouts.app')

@section('title', $post->meta_title ?: $post->title)

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-lg-8">
            <article>
                <header class="mb-4">
                    <h1 class="display-5 fw-bold">{{ $post->title }}</h1>
                    
                    <div class="mb-3">
                        @if($post->category)
                        <span class="badge bg-primary">{{ $post->category->name }}</span>
                        @endif
                        @if($post->is_featured)
                        <span class="badge bg-warning">Featured</span>
                        @endif
                    </div>
                    
                    <div class="text-muted mb-3">
                        <i class="fas fa-user me-1"></i>By {{ $post->author->name }}
                        @if($post->published_at)
                        <i class="fas fa-calendar ms-3 me-1"></i>{{ $post->published_at->format('F d, Y') }}
                        @endif
                    </div>
                    
                    @if($post->featured_image)
                    <img src="{{ $post->featured_image }}" class="img-fluid rounded mb-4" alt="{{ $post->title }}">
                    @endif
                </header>

                <div class="content">
                    {!! $post->content !!}
                </div>
            </article>

            @if($relatedPosts->count() > 0)
            <div class="mt-5">
                <h3>Related Posts</h3>
                <div class="row">
                    @foreach($relatedPosts as $relatedPost)
                    <div class="col-md-4 mb-3">
                        <div class="card h-100">
                            <div class="card-body">
                                <h6 class="card-title">
                                    <a href="{{ route('blog.show', $relatedPost->slug) }}" class="text-decoration-none">
                                        {{ $relatedPost->title }}
                                    </a>
                                </h6>
                                <p class="card-text small">{{ Str::limit($relatedPost->excerpt, 100) }}</p>
                                <small class="text-muted">
                                    @if($relatedPost->published_at)
                                    {{ $relatedPost->published_at->format('M d, Y') }}
                                    @endif
                                </small>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-arrow-left me-2"></i>Back to Blog
                    </h5>
                </div>
                <div class="card-body">
                    <a href="{{ route('blog.index') }}" class="btn btn-outline-primary">
                        <i class="fas fa-list me-2"></i>View All Posts
                    </a>
                </div>
            </div>

            @if($post->category)
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-folder me-2"></i>Category
                    </h5>
                </div>
                <div class="card-body">
                    <h6>{{ $post->category->name }}</h6>
                    @if($post->category->description)
                    <p class="text-muted small">{{ $post->category->description }}</p>
                    @endif
                    <a href="{{ route('blog.category', $post->category->slug) }}" class="btn btn-outline-secondary btn-sm">
                        View Category Posts
                    </a>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection