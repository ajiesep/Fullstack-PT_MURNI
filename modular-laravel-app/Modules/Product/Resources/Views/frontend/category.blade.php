@extends('layouts.app')

@section('title', $category->name . ' - Products')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-lg-9">
            <h1 class="mb-4">
                <i class="fas fa-shopping-bag me-2"></i>{{ $category->name }}
            </h1>
            @if($category->description)
            <p class="text-muted mb-4">{{ $category->description }}</p>
            @endif

            <div class="row">
                @forelse($products as $product)
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        @if($product->primaryImage)
                        <img src="{{ asset('storage/' . $product->primaryImage->image_path) }}" class="card-img-top" alt="{{ $product->name }}" style="height: 200px; object-fit: cover;">
                        @else
                        <div class="bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                            <i class="fas fa-image fa-3x text-muted"></i>
                        </div>
                        @endif
                        <div class="card-body">
                            <h5 class="card-title">
                                <a href="{{ route('product.show', $product->slug) }}" class="text-decoration-none">
                                    {{ $product->name }}
                                </a>
                            </h5>
                            @if($product->short_description)
                            <p class="card-text">{{ Str::limit($product->short_description, 100) }}</p>
                            @endif
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <strong class="text-primary">Rp {{ number_format($product->price, 0, ',', '.') }}</strong>
                                    @if($product->stock > 0)
                                    <br><small class="text-success">In Stock ({{ $product->stock }})</small>
                                    @else
                                    <br><small class="text-danger">Out of Stock</small>
                                    @endif
                                </div>
                                <a href="{{ route('product.show', $product->slug) }}" class="btn btn-outline-primary btn-sm">
                                    View Details
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>No products found in this category.
                    </div>
                </div>
                @endforelse
            </div>

            {{ $products->links() }}
        </div>

        <div class="col-lg-3">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-list me-2"></i>Categories
                    </h5>
                </div>
                <div class="card-body">
                    @forelse($categories as $cat)
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <a href="{{ route('product.category', $cat->slug) }}" class="text-decoration-none {{ $cat->id == $category->id ? 'fw-bold' : '' }}">
                            {{ $cat->name }}
                        </a>
                        <span class="badge bg-light text-dark">{{ $cat->products_count }}</span>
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

