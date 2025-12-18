@extends('layouts.admin')

@section('title', 'Category Details')
@section('page-title', 'Category Details')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-body">
                <h3>{{ $category->name }}</h3>
                <hr>
                <div>
                    <h5>Description</h5>
                    <p>{!! nl2br(e($category->description ?? 'No description')) !!}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-body">
                <h5>Category Information</h5>
                <hr>
                <p><strong>Parent:</strong> 
                    @if($category->parent)
                    <span class="badge bg-info">{{ $category->parent->name }}</span>
                    @else
                    <span class="text-muted">Root Category</span>
                    @endif
                </p>
                <p><strong>Products:</strong> <span class="badge bg-secondary">{{ $category->products_count }}</span></p>
                <p><strong>Slug:</strong> <code>{{ $category->slug }}</code></p>
                <p><strong>Created:</strong> {{ $category->created_at->format('M d, Y H:i') }}</p>
                <p><strong>Updated:</strong> {{ $category->updated_at->format('M d, Y H:i') }}</p>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.product.categories.edit', $category) }}" class="btn btn-primary">
                        <i class="fas fa-edit me-2"></i>Edit Category
                    </a>
                    <a href="{{ route('admin.product.categories.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Back to List
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

