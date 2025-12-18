@extends('layouts.app')

@section('title', 'Blog - ' . $category->name)

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-lg-8">
            <div class="mb-4">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('blog.index') }}">Blog</a></li>
                        <li class="breadcrumb-item active">{{ $category->name }}</li>
                    </ol>
                </nav>
                
                <h1 class="mb-2">{{ $category->name }}</h1>
                @if($category->description)
                <p class="text-muted">{{ $category->description }}</p>
                @endif
            </div>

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
                                    
                                    @if($post->is_featured)
                                    <span class="badge bg-warning mb-2">Featured</span>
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
                        <i class="fas fa-info-circle me-2"></i>No posts found in this category.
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
                        <i class="fas fa-list me-2"></i>All Categories
                    </h5>
                </div>
                <div class="card-body">
                    @foreach($categories as $cat)
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <a href="{{ route('blog.category', $cat->slug) }}" 
                           class="text-decoration-none {{ $cat->id === $category->id ? 'fw-bold' : '' }}">
                            {{ $cat->name }}
                        </a>
                        <span class="badge bg-light text-dark">{{ $cat->posts_count }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection