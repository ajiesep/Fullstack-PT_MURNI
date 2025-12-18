@extends('layouts.admin')

@section('title', 'Module Management')
@section('page-title', 'Module Management')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Modules</h2>
</div>

<div class="row">
    @forelse($modules as $moduleName => $module)
    <div class="col-md-6 col-lg-4 mb-4">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">{{ $module['display_name'] }}</h5>
                @if($module['active'])
                <span class="badge bg-success">Active</span>
                @elseif($module['installed'])
                <span class="badge bg-warning">Inactive</span>
                @else
                <span class="badge bg-secondary">Not Installed</span>
                @endif
            </div>
            <div class="card-body">
                <p class="card-text">{{ $module['description'] }}</p>
                <small class="text-muted">
                    <strong>Version:</strong> {{ $module['version'] }}<br>
                    <strong>Author:</strong> {{ $module['author'] ?? 'Unknown' }}
                </small>
            </div>
            <div class="card-footer">
                <div class="btn-group w-100" role="group">
                    @if(!$module['installed'])
                    <form action="{{ route('admin.modules.install', $moduleName) }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-primary btn-sm">
                            <i class="fas fa-download"></i> Install
                        </button>
                    </form>
                    @else
                        @if($module['active'])
                        <form action="{{ route('admin.modules.disable', $moduleName) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-warning btn-sm">
                                <i class="fas fa-pause"></i> Disable
                            </button>
                        </form>
                        @else
                        <form action="{{ route('admin.modules.enable', $moduleName) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-success btn-sm">
                                <i class="fas fa-play"></i> Enable
                            </button>
                        </form>
                        @endif
                        
                        <form action="{{ route('admin.modules.uninstall', $moduleName) }}" method="POST" class="d-inline" 
                              onsubmit="return confirm('Are you sure you want to uninstall this module? This will remove all module data.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">
                                <i class="fas fa-trash"></i> Uninstall
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="alert alert-info">
            <i class="fas fa-info-circle me-2"></i>
            No modules found. Add modules to the <code>Modules/</code> directory to get started.
        </div>
    </div>
    @endforelse
</div>
@endsection