@extends('layouts.admin')

@section('title', 'Product Categories')
@section('page-title', 'Product Categories')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Product Categories</h2>
    <a href="{{ route('admin.product.categories.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Create New Category
    </a>
</div>

<div class="card">
    <div class="card-body">
        @if($categories->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Parent</th>
                        <th>Products</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($categories as $category)
                    <tr>
                        <td>
                            <strong>{{ $category->name }}</strong>
                            @if($category->description)
                            <br>
                            <small class="text-muted">{{ Str::limit($category->description, 60) }}</small>
                            @endif
                        </td>
                        <td>
                            @if($category->parent)
                            <span class="badge bg-info">{{ $category->parent->name }}</span>
                            @else
                            <span class="text-muted">Root Category</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-secondary">{{ $category->products_count }}</span>
                        </td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('admin.product.categories.show', $category) }}" class="btn btn-sm btn-outline-info">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.product.categories.edit', $category) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.product.categories.destroy', $category) }}" method="POST" class="d-inline" 
                                      onsubmit="return confirm('Are you sure you want to delete this category?')">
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
        
        {{ $categories->links() }}
        @else
        <div class="text-center py-4">
            <i class="fas fa-folder fa-3x text-muted mb-3"></i>
            <h5>No categories found</h5>
            <p class="text-muted">Create your first category to get started.</p>
            <a href="{{ route('admin.product.categories.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Create New Category
            </a>
        </div>
        @endif
    </div>
</div>
@endsection

