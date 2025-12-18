<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <title><?php echo $__env->yieldContent('title', 'Admin Panel'); ?> - <?php echo e(config('app.name', 'Laravel')); ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>
    <div class="d-flex">
        <nav class="bg-dark text-white p-3" style="min-height: 100vh; width: 250px;">
            <h4 class="mb-4">
                <i class="fas fa-cogs"></i> Admin Panel
            </h4>
            
            <ul class="nav flex-column">
                <li class="nav-item mb-2">
                    <a href="<?php echo e(route('admin.dashboard')); ?>" class="nav-link text-white <?php echo e(request()->routeIs('admin.dashboard') ? 'bg-primary rounded' : ''); ?>">
                        <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                    </a>
                </li>
                
                <li class="nav-item mb-2">
                    <a href="<?php echo e(route('admin.modules.index')); ?>" class="nav-link text-white <?php echo e(request()->routeIs('admin.modules.*') ? 'bg-primary rounded' : ''); ?>">
                        <i class="fas fa-puzzle-piece me-2"></i> Modules
                    </a>
                </li>
                
                <?php if(auth()->user()->hasPermission('users.view')): ?>
                <li class="nav-item mb-2">
                    <a href="<?php echo e(route('admin.users.index')); ?>" class="nav-link text-white <?php echo e(request()->routeIs('admin.users.*') ? 'bg-primary rounded' : ''); ?>">
                        <i class="fas fa-users me-2"></i> Users
                    </a>
                </li>
                <?php endif; ?>
                
                <li class="nav-item mb-2">
                    <a href="<?php echo e(route('admin.roles.index')); ?>" class="nav-link text-white <?php echo e(request()->routeIs('admin.roles.*') ? 'bg-primary rounded' : ''); ?>">
                        <i class="fas fa-user-shield me-2"></i> Roles
                    </a>
                </li>
                
                <li class="nav-item mb-2">
                    <a href="<?php echo e(route('admin.permissions.index')); ?>" class="nav-link text-white <?php echo e(request()->routeIs('admin.permissions.*') ? 'bg-primary rounded' : ''); ?>">
                        <i class="fas fa-key me-2"></i> Permissions
                    </a>
                </li>
                
                <?php
                    try {
                        $moduleManager = app(\App\Services\ModuleManager::class);
                        $adminMenuItems = $moduleManager->getAdminMenuItems();
                    } catch (\Exception $e) {
                        $adminMenuItems = [];
                    }
                ?>
                
                <?php $__currentLoopData = $adminMenuItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menuItem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li class="nav-item mb-2">
                    <a href="<?php echo e(route($menuItem['route'])); ?>" class="nav-link text-white">
                        <i class="<?php echo e($menuItem['icon'] ?? 'fas fa-circle'); ?> me-2"></i> <?php echo e($menuItem['title']); ?>

                    </a>
                    
                    <?php if(isset($menuItem['children'])): ?>
                    <ul class="nav flex-column ms-3">
                        <?php $__currentLoopData = $menuItem['children']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $child): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li class="nav-item">
                            <a href="<?php echo e(route($child['route'])); ?>" class="nav-link text-white-50 small">
                                <?php echo e($child['title']); ?>

                            </a>
                        </li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                    <?php endif; ?>
                </li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                
                <hr class="text-white-50">
                
                <li class="nav-item">
                    <a href="<?php echo e(route('logout')); ?>" class="nav-link text-white"
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="fas fa-sign-out-alt me-2"></i> Logout
                    </a>
                    <form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST" class="d-none">
                        <?php echo csrf_field(); ?>
                    </form>
                </li>
            </ul>
        </nav>

        <div class="flex-grow-1">
            <nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom">
                <div class="container-fluid">
                    <span class="navbar-brand mb-0 h1"><?php echo $__env->yieldContent('page-title', 'Dashboard'); ?></span>
                    
                    <div class="navbar-nav ms-auto">
                        <div class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user-circle"></i> <?php echo e(auth()->user()->name); ?>

                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="#"><i class="fas fa-user me-2"></i> Profile</a></li>
                                <li><a class="dropdown-item" href="#"><i class="fas fa-cog me-2"></i> Settings</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item" href="<?php echo e(route('logout')); ?>"
                                       onclick="event.preventDefault(); document.getElementById('logout-form-2').submit();">
                                        <i class="fas fa-sign-out-alt me-2"></i> Logout
                                    </a>
                                    <form id="logout-form-2" action="<?php echo e(route('logout')); ?>" method="POST" class="d-none">
                                        <?php echo csrf_field(); ?>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </nav>

            <main class="p-4">
                <?php if(session('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i><?php echo e(session('success')); ?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php endif; ?>

                <?php if(session('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i><?php echo e(session('error')); ?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php endif; ?>

                <?php echo $__env->yieldContent('content'); ?>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html><?php /**PATH C:\laragon\www\fullstack-PT_Murni\modular-laravel-app\resources\views/layouts/admin.blade.php ENDPATH**/ ?>