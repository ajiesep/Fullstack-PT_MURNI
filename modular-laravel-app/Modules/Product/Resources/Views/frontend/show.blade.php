@extends('layouts.app')

@section('title', $product->name)

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-lg-8">
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('product.index') }}">Products</a></li>
                    @if($product->category)
                    <li class="breadcrumb-item"><a href="{{ route('product.category', $product->category->slug) }}">{{ $product->category->name }}</a></li>
                    @endif
                    <li class="breadcrumb-item active">{{ $product->name }}</li>
                </ol>
            </nav>

            <h1 class="mb-4">{{ $product->name }}</h1>

            @if($product->images->count() > 0)
            <div id="productCarousel" class="carousel slide mb-4" data-bs-ride="carousel">
                <div class="carousel-inner">
                    @foreach($product->images as $index => $image)
                    <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                        <img src="{{ asset('storage/' . $image->image_path) }}" class="d-block w-100" alt="{{ $image->alt_text ?? $product->name }}" style="height: 400px; object-fit: cover;">
                    </div>
                    @endforeach
                </div>
                @if($product->images->count() > 1)
                <button class="carousel-control-prev" type="button" data-bs-target="#productCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#productCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon"></span>
                </button>
                @endif
            </div>
            @else
            <div class="bg-light d-flex align-items-center justify-content-center mb-4" style="height: 400px;">
                <i class="fas fa-image fa-5x text-muted"></i>
            </div>
            @endif

            <div class="card mb-4">
                <div class="card-body">
                    <h5>Description</h5>
                    <p>{!! nl2br(e($product->description ?? 'No description available.')) !!}</p>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card sticky-top" style="top: 20px;">
                <div class="card-body">
                    <h3 class="text-primary mb-3">Rp {{ number_format($product->price, 0, ',', '.') }}</h3>
                    
                    @if($product->category)
                    <p><strong>Category:</strong> 
                        <a href="{{ route('product.category', $product->category->slug) }}" class="text-decoration-none">
                            {{ $product->category->name }}
                        </a>
                    </p>
                    @endif

                    <p><strong>Stock:</strong> 
                        @if($product->stock > 0)
                        <span class="badge bg-success">{{ $product->stock }} available</span>
                        @else
                        <span class="badge bg-danger">Out of Stock</span>
                        @endif
                    </p>

                    <p><strong>Status:</strong> 
                        @if($product->status === 'active')
                        <span class="badge bg-success">Active</span>
                        @else
                        <span class="badge bg-warning">Inactive</span>
                        @endif
                    </p>

                    <hr>

                    <div class="d-grid gap-2">
                        @if($product->stock > 0 && $product->status === 'active')
                        <button class="btn btn-primary btn-lg">
                            <i class="fas fa-shopping-cart me-2"></i>Add to Cart
                        </button>
                        @else
                        <button class="btn btn-secondary btn-lg" disabled>
                            <i class="fas fa-ban me-2"></i>Not Available
                        </button>
                        @endif
                    </div>
                </div>
            </div>

            @if($relatedProducts->count() > 0)
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="mb-0">Related Products</h5>
                </div>
                <div class="card-body">
                    @foreach($relatedProducts as $related)
                    <div class="d-flex mb-3">
                        @if($related->primaryImage)
                        <img src="{{ asset('storage/' . $related->primaryImage->image_path) }}" class="me-3" style="width: 80px; height: 80px; object-fit: cover;" alt="{{ $related->name }}">
                        @else
                        <div class="bg-light d-flex align-items-center justify-content-center me-3" style="width: 80px; height: 80px;">
                            <i class="fas fa-image text-muted"></i>
                        </div>
                        @endif
                        <div>
                            <h6><a href="{{ route('product.show', $related->slug) }}" class="text-decoration-none">{{ $related->name }}</a></h6>
                            <p class="text-primary mb-0">Rp {{ number_format($related->price, 0, ',', '.') }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

