@extends('layouts.admin')

@section('title', 'Roles')
@section('page-title', 'Roles')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Roles</h2>
    <a href="{{ route('admin.roles.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Create New Role
    </a>
</div>

<div class="card">
    <div class="card-body">
        @if($roles->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Display Name</th>
                        <th>Users</th>
                        <th>Permissions</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($roles as $role)
                    <tr>
                        <td>
                            <strong>{{ $role->name }}</strong>
                            @if(in_array($role->name, ['super_admin', 'admin', 'editor', 'user']))
                            <span class="badge bg-secondary ms-2">System</span>
                            @endif
                        </td>
                        <td>{{ $role->display_name ?? $role->name }}</td>
                        <td><span class="badge bg-info">{{ $role->users_count }}</span></td>
                        <td><span class="badge bg-success">{{ $role->permissions_count }}</span></td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('admin.roles.show', $role) }}" class="btn btn-sm btn-outline-info">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.roles.edit', $role) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-edit"></i>
                                </a>
                                @if(!in_array($role->name, ['super_admin', 'admin', 'editor', 'user']))
                                <form action="{{ route('admin.roles.destroy', $role) }}" method="POST" class="d-inline" 
                                      onsubmit="return confirm('Are you sure you want to delete this role?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="text-center py-4">
            <i class="fas fa-user-shield fa-3x text-muted mb-3"></i>
            <h5>No roles found</h5>
            <a href="{{ route('admin.roles.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Create New Role
            </a>
        </div>
        @endif
    </div>
</div>
@endsection

