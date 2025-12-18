@extends('layouts.admin')

@section('title', 'Product Details')
@section('page-title', 'Product Details')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-body">
                <h3>{{ $product->name }}</h3>
                <p class="text-muted">{{ $product->short_description }}</p>
                <hr>
                <div>
                    <h5>Description</h5>
                    <p>{!! nl2br(e($product->description)) !!}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-body">
                <h5>Product Information</h5>
                <hr>
                <p><strong>Category:</strong> 
                    @if($product->category)
                    <span class="badge bg-secondary">{{ $product->category->name }}</span>
                    @else
                    <span class="text-muted">No Category</span>
                    @endif
                </p>
                <p><strong>Price:</strong> Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                <p><strong>Stock:</strong> 
                    @if($product->stock > 0)
                    <span class="badge bg-success">{{ $product->stock }}</span>
                    @else
                    <span class="badge bg-danger">Out of Stock</span>
                    @endif
                </p>
                <p><strong>Status:</strong> 
                    @if($product->status === 'active')
                    <span class="badge bg-success">Active</span>
                    @elseif($product->status === 'inactive')
                    <span class="badge bg-warning">Inactive</span>
                    @else
                    <span class="badge bg-danger">Out of Stock</span>
                    @endif
                </p>
                <p><strong>Slug:</strong> <code>{{ $product->slug }}</code></p>
                <p><strong>Created:</strong> {{ $product->created_at->format('M d, Y H:i') }}</p>
                <p><strong>Updated:</strong> {{ $product->updated_at->format('M d, Y H:i') }}</p>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.product.products.edit', $product) }}" class="btn btn-primary">
                        <i class="fas fa-edit me-2"></i>Edit Product
                    </a>
                    <a href="{{ route('admin.product.products.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Back to List
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

