@extends('layouts.admin')

@section('title', 'Permissions')
@section('page-title', 'Permissions')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Permissions</h2>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Module</label>
                <select name="module" class="form-select">
                    <option value="">All Modules</option>
                    @foreach($modules as $module)
                    <option value="{{ $module }}" {{ request('module') == $module ? 'selected' : '' }}>
                        {{ $module ?: 'General' }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Search</label>
                <input type="text" name="search" class="form-control" placeholder="Search by name or display name..." value="{{ request('search') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label">&nbsp;</label>
                <div class="d-grid">
                    <button type="submit" class="btn btn-outline-primary">Filter</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Permissions Table -->
<div class="card">
    <div class="card-body">
        @if($permissions->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Display Name</th>
                        <th>Module</th>
                        <th>Description</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($permissions as $permission)
                    <tr>
                        <td><code>{{ $permission->name }}</code></td>
                        <td><strong>{{ $permission->display_name ?? $permission->name }}</strong></td>
                        <td>
                            @if($permission->module_name)
                            <span class="badge bg-info">{{ $permission->module_name }}</span>
                            @else
                            <span class="text-muted">General</span>
                            @endif
                        </td>
                        <td>{{ $permission->description ?? '-' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        {{ $permissions->links() }}
        @else
        <div class="text-center py-4">
            <i class="fas fa-key fa-3x text-muted mb-3"></i>
            <h5>No permissions found</h5>
        </div>
        @endif
    </div>
</div>
@endsection

