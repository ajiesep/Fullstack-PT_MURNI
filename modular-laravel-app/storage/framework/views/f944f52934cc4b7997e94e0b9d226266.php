<?php $__env->startSection('title', 'Welcome to Ajiesep App'); ?>

<?php $__env->startSection('content'); ?>
<section class="py-5 text-white bg-primary" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="mb-4 display-4 fw-bold">Welcome to Ajiesep App</h1>
                <p class="mb-4 lead">Aplikasi web yang bagus yang dibangun dengan Laravel. Kelolanya disini ya bang.</p>
                <div class="gap-3 d-flex">
                    <?php if(auth()->guard()->check()): ?>
                        <?php if(auth()->user()->isAdmin()): ?>
                        <a href="<?php echo e(route('admin.dashboard')); ?>" class="btn btn-light btn-lg">
                            <i class="fas fa-tachometer-alt me-2"></i>Admin Panel
                        </a>
                        <?php endif; ?>
                    <?php else: ?>
                    <a href="<?php echo e(route('login')); ?>" class="btn btn-light btn-lg">
                        <i class="fas fa-sign-in-alt me-2"></i>Login
                    </a>
                    <a href="<?php echo e(route('register')); ?>" class="btn btn-outline-light btn-lg">
                        <i class="fas fa-user-plus me-2"></i>Register
                    </a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="text-center col-lg-6">
                <i class="fas fa-puzzle-piece" style="font-size: 8rem; opacity: 0.3;"></i>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="mb-5 text-center row">
            <div class="col-12">
                <h2 class="display-5 fw-bold">Powerful Features</h2>
                <p class="lead text-muted">Semua yang Anda butuhkan untuk membangun dan mengelola aplikasi web Anda</p>
            </div>
        </div>
        
        <div class="row g-4">
            <div class="col-md-4">
                <div class="border-0 shadow-sm card h-100">
                    <div class="p-4 text-center card-body">
                        <div class="mb-3 text-white bg-primary rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                            <i class="fas fa-puzzle-piece fa-lg"></i>
                        </div>
                        <h5 class="card-title">Modular Architecture</h5>
                        <p class="card-text">Aktifkan atau nonaktifkan modul secara dinamis. Setiap modul bersifat mandiri dengan rute, tampilan, dan pengontrolnya sendiri.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="border-0 shadow-sm card h-100">
                    <div class="p-4 text-center card-body">
                        <div class="mb-3 text-white bg-success rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                            <i class="fas fa-shield-alt fa-lg"></i>
                        </div>
                        <h5 class="card-title">Role-Based Access</h5>
                        <p class="card-text">Sistem izin komprehensif dengan kontrol akses berbasis peran. Amankan aplikasi Anda dengan izin yang detail.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="border-0 shadow-sm card h-100">
                    <div class="p-4 text-center card-body">
                        <div class="mb-3 text-white bg-info rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                            <i class="fas fa-cogs fa-lg"></i>
                        </div>
                        <h5 class="card-title">Admin Panel</h5>
                        <p class="card-text">Antarmuka admin yang intuitif untuk mengelola pengguna, modul, dan konten. Dibangun dengan Bootstrap untuk desain responsif.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
    try {
        $moduleManager = app(\App\Services\ModuleManager::class);
        $activeModules = $moduleManager->getActiveModules();
        $allModules = $moduleManager->getAllModules();
        $activeModuleConfigs = [];
        foreach($activeModules as $moduleName) {
            $config = $moduleManager->getModuleConfig($moduleName);
            if($config) {
                $activeModuleConfigs[$moduleName] = $config;
            }
        }
    } catch (\Exception $e) {
        $activeModules = [];
        $allModules = [];
        $activeModuleConfigs = [];
    }
?>

<?php if(count($activeModuleConfigs) > 0): ?>
<section class="py-5 bg-light">
    <div class="container">
        <div class="mb-5 text-center row">
            <div class="col-12">
                <h2 class="display-5 fw-bold">Available Modules</h2>
                <p class="lead text-muted">Explore the active modules in our application</p>
            </div>
        </div>
        
        <div class="row g-4">
            <?php $__currentLoopData = $activeModuleConfigs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $moduleName => $config): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-md-6 col-lg-4">
                <div class="border-0 shadow-sm card h-100">
                    <div class="p-4 card-body">
                        <div class="mb-3 d-flex align-items-center">
                            <i class="<?php echo e($config['admin_menu']['icon'] ?? 'fas fa-circle'); ?> fa-2x text-primary me-3"></i>
                            <div>
                                <h5 class="mb-1 card-title"><?php echo e($config['display_name']); ?></h5>
                                <small class="text-muted">v<?php echo e($config['version']); ?></small>
                            </div>
                        </div>
                        <p class="card-text"><?php echo e($config['description']); ?></p>
                        <?php if(isset($config['frontend_menu'])): ?>
                        <a href="<?php echo e(route($config['frontend_menu']['route'])); ?>" class="btn btn-outline-primary">
                            <i class="fas fa-arrow-right me-2"></i>Explore
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="py-5">
    <div class="container">
        <div class="text-center row">
            <div class="mb-4 col-md-3">
                <div class="text-white border-0 card bg-primary">
                    <div class="card-body">
                        <i class="mb-3 fas fa-puzzle-piece fa-2x"></i>
                        <h3 class="fw-bold"><?php echo e(count($allModules)); ?></h3>
                        <p class="mb-0">Total Modules</p>
                    </div>
                </div>
            </div>
            <div class="mb-4 col-md-3">
                <div class="text-white border-0 card bg-success">
                    <div class="card-body">
                        <i class="mb-3 fas fa-toggle-on fa-2x"></i>
                        <h3 class="fw-bold"><?php echo e(count($activeModules)); ?></h3>
                        <p class="mb-0">Active Modules</p>
                    </div>
                </div>
            </div>
            <div class="mb-4 col-md-3">
                <div class="text-white border-0 card bg-info">
                    <div class="card-body">
                        <i class="mb-3 fas fa-shield-alt fa-2x"></i>
                        <h3 class="fw-bold">Secure</h3>
                        <p class="mb-0">Role-Based Access</p>
                    </div>
                </div>
            </div>
            <div class="mb-4 col-md-3">
                <div class="text-white border-0 card bg-warning">
                    <div class="card-body">
                        <i class="mb-3 fas fa-mobile-alt fa-2x"></i>
                        <h3 class="fw-bold">Responsive</h3>
                        <p class="mb-0">Mobile Friendly</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\fullstack-PT_Murni\modular-laravel-app\resources\views/welcome.blade.php ENDPATH**/ ?>