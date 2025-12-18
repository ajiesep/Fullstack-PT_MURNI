<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Admin Panel') - {{ config('app.name', 'Laravel') }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    @stack('styles')
</head>
<body>
    <div class="d-flex">
        <nav class="bg-dark text-white p-3" style="min-height: 100vh; width: 250px;">
            <h4 class="mb-4">
                <i class="fas fa-cogs"></i> Admin Panel
            </h4>
            
            <ul class="nav flex-column">
                <li class="nav-item mb-2">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link text-white {{ request()->routeIs('admin.dashboard') ? 'bg-primary rounded' : '' }}">
                        <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                    </a>
                </li>
                
                <li class="nav-item mb-2">
                    <a href="{{ route('admin.modules.index') }}" class="nav-link text-white {{ request()->routeIs('admin.modules.*') ? 'bg-primary rounded' : '' }}">
                        <i class="fas fa-puzzle-piece me-2"></i> Modules
                    </a>
                </li>
                
                @if(auth()->user()->hasPermission('users.view'))
                <li class="nav-item mb-2">
                    <a href="{{ route('admin.users.index') }}" class="nav-link text-white {{ request()->routeIs('admin.users.*') ? 'bg-primary rounded' : '' }}">
                        <i class="fas fa-users me-2"></i> Users
                    </a>
                </li>
                @endif
                
                <li class="nav-item mb-2">
                    <a href="{{ route('admin.roles.index') }}" class="nav-link text-white {{ request()->routeIs('admin.roles.*') ? 'bg-primary rounded' : '' }}">
                        <i class="fas fa-user-shield me-2"></i> Roles
                    </a>
                </li>
                
                <li class="nav-item mb-2">
                    <a href="{{ route('admin.permissions.index') }}" class="nav-link text-white {{ request()->routeIs('admin.permissions.*') ? 'bg-primary rounded' : '' }}">
                        <i class="fas fa-key me-2"></i> Permissions
                    </a>
                </li>
                
                @php
                    try {
                        $moduleManager = app(\App\Services\ModuleManager::class);
                        $adminMenuItems = $moduleManager->getAdminMenuItems();
                    } catch (\Exception $e) {
                        $adminMenuItems = [];
                    }
                @endphp
                
                @foreach($adminMenuItems as $menuItem)
                <li class="nav-item mb-2">
                    <a href="{{ route($menuItem['route']) }}" class="nav-link text-white">
                        <i class="{{ $menuItem['icon'] ?? 'fas fa-circle' }} me-2"></i> {{ $menuItem['title'] }}
                    </a>
                    
                    @if(isset($menuItem['children']))
                    <ul class="nav flex-column ms-3">
                        @foreach($menuItem['children'] as $child)
                        <li class="nav-item">
                            <a href="{{ route($child['route']) }}" class="nav-link text-white-50 small">
                                {{ $child['title'] }}
                            </a>
                        </li>
                        @endforeach
                    </ul>
                    @endif
                </li>
                @endforeach
                
                <hr class="text-white-50">
                
                <li class="nav-item">
                    <a href="{{ route('logout') }}" class="nav-link text-white"
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="fas fa-sign-out-alt me-2"></i> Logout
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                </li>
            </ul>
        </nav>

        <div class="flex-grow-1">
            <nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom">
                <div class="container-fluid">
                    <span class="navbar-brand mb-0 h1">@yield('page-title', 'Dashboard')</span>
                    
                    <div class="navbar-nav ms-auto">
                        <div class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user-circle"></i> {{ auth()->user()->name }}
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="#"><i class="fas fa-user me-2"></i> Profile</a></li>
                                <li><a class="dropdown-item" href="#"><i class="fas fa-cog me-2"></i> Settings</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                       onclick="event.preventDefault(); document.getElementById('logout-form-2').submit();">
                                        <i class="fas fa-sign-out-alt me-2"></i> Logout
                                    </a>
                                    <form id="logout-form-2" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </nav>

            <main class="p-4">
                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>