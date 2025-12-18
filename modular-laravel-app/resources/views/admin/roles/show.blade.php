@extends('layouts.admin')

@section('title', 'Role Details')
@section('page-title', 'Role Details')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-body">
                <h3>{{ $role->display_name ?? $role->name }}</h3>
                @if($role->description)
                <p class="text-muted">{{ $role->description }}</p>
                @endif
                <hr>
                <div>
                    <h5>Assigned Permissions</h5>
                    @if($role->permissions->count() > 0)
                    <div class="row">
                        @foreach($permissions as $module => $modulePermissions)
                        @php
                            $rolePermissions = $role->permissions->whereIn('id', $modulePermissions->pluck('id'));
                        @endphp
                        @if($rolePermissions->count() > 0)
                        <div class="col-md-6 mb-3">
                            <h6 class="text-primary">{{ $module ?: 'General' }}</h6>
                            <ul class="list-unstyled">
                                @foreach($rolePermissions as $permission)
                                <li>
                                    <i class="fas fa-check text-success me-2"></i>
                                    {{ $permission->display_name ?? $permission->name }}
                                </li>
                                @endforeach
                            </ul>
                        </div>
                        @endif
                        @endforeach
                    </div>
                    @else
                    <p class="text-muted">No permissions assigned.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-body">
                <h5>Role Information</h5>
                <hr>
                <p><strong>Name:</strong> <code>{{ $role->name }}</code></p>
                <p><strong>Display Name:</strong> {{ $role->display_name ?? $role->name }}</p>
                <p><strong>Users:</strong> <span class="badge bg-info">{{ $role->users->count() }}</span></p>
                <p><strong>Permissions:</strong> <span class="badge bg-success">{{ $role->permissions->count() }}</span></p>
                @if(in_array($role->name, ['super_admin', 'admin', 'editor', 'user']))
                <p><span class="badge bg-secondary">System Role</span></p>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.roles.edit', $role) }}" class="btn btn-primary">
                        <i class="fas fa-edit me-2"></i>Edit Role
                    </a>
                    <a href="{{ route('admin.roles.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Back to List
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

