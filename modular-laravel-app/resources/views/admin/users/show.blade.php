@extends('layouts.admin')

@section('title', 'User Details')
@section('page-title', 'User Details')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-body">
                <h3>{{ $user->name }}</h3>
                <p class="text-muted">{{ $user->email }}</p>
                <hr>
                <div>
                    <h5>User Information</h5>
                    <p><strong>Email:</strong> {{ $user->email }}</p>
                    <p><strong>Role:</strong> 
                        @if($user->role)
                        <span class="badge bg-info">{{ $user->role->display_name ?? $user->role->name }}</span>
                        @else
                        <span class="text-muted">No Role</span>
                        @endif
                    </p>
                    <p><strong>Status:</strong> 
                        @if($user->status === 'active')
                        <span class="badge bg-success">Active</span>
                        @else
                        <span class="badge bg-danger">Inactive</span>
                        @endif
                    </p>
                    <p><strong>Created:</strong> {{ $user->created_at->format('M d, Y H:i') }}</p>
                    <p><strong>Last Updated:</strong> {{ $user->updated_at->format('M d, Y H:i') }}</p>
                    @if($user->last_login_at)
                    <p><strong>Last Login:</strong> {{ $user->last_login_at->format('M d, Y H:i') }}</p>
                    @else
                    <p><strong>Last Login:</strong> <span class="text-muted">Never</span></p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-primary">
                        <i class="fas fa-edit me-2"></i>Edit User
                    </a>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Back to List
                    </a>
                    @if($user->id !== auth()->id())
                    <form action="{{ route('admin.users.destroy', $user) }}" method="POST" 
                          onsubmit="return confirm('Are you sure you want to delete this user?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger w-100">
                            <i class="fas fa-trash me-2"></i>Delete User
                        </button>
                    </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

