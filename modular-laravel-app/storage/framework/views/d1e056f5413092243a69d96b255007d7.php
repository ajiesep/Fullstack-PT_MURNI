

<?php $__env->startSection('title', 'Blog'); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-5">
    <div class="row">
        <div class="col-lg-8">
            <h1 class="mb-4">
                <i class="fas fa-blog me-2"></i>Ajiesep Web Blog
            </h1>

            <?php if($featuredPosts->count() > 0): ?>
            <div class="mb-5">
                <h2 class="h4 mb-3">Featured Posts</h2>
                <div class="row">
                    <?php $__currentLoopData = $featuredPosts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="col-md-4 mb-3">
                        <div class="card h-100">
                            <?php if($post->featured_image): ?>
                            <img src="<?php echo e($post->featured_image); ?>" class="card-img-top" alt="<?php echo e($post->title); ?>">
                            <?php endif; ?>
                            <div class="card-body">
                                <span class="badge bg-primary mb-2">Featured</span>
                                <h5 class="card-title">
                                    <a href="<?php echo e(route('blog.show', $post->slug)); ?>" class="text-decoration-none">
                                        <?php echo e($post->title); ?>

                                    </a>
                                </h5>
                                <p class="card-text"><?php echo e($post->excerpt); ?></p>
                                <small class="text-muted">
                                    <i class="fas fa-user me-1"></i><?php echo e($post->author->name); ?>

                                    <?php if($post->published_at): ?>
                                    <i class="fas fa-calendar ms-2 me-1"></i><?php echo e($post->published_at->format('M d, Y')); ?>

                                    <?php endif; ?>
                                </small>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
            <?php endif; ?>

            <div class="row">
                <?php $__empty_1 = true; $__currentLoopData = $posts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="col-12 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <?php if($post->featured_image): ?>
                                <div class="col-md-3">
                                    <img src="<?php echo e($post->featured_image); ?>" class="img-fluid rounded" alt="<?php echo e($post->title); ?>">
                                </div>
                                <div class="col-md-9">
                                <?php else: ?>
                                <div class="col-12">
                                <?php endif; ?>
                                    <h5 class="card-title">
                                        <a href="<?php echo e(route('blog.show', $post->slug)); ?>" class="text-decoration-none">
                                            <?php echo e($post->title); ?>

                                        </a>
                                    </h5>
                                    
                                    <?php if($post->category): ?>
                                    <span class="badge bg-secondary mb-2"><?php echo e($post->category->name); ?></span>
                                    <?php endif; ?>
                                    
                                    <p class="card-text"><?php echo e($post->excerpt); ?></p>
                                    
                                    <div class="d-flex justify-content-between align-items-center">
                                        <small class="text-muted">
                                            <i class="fas fa-user me-1"></i><?php echo e($post->author->name); ?>

                                            <?php if($post->published_at): ?>
                                            <i class="fas fa-calendar ms-2 me-1"></i><?php echo e($post->published_at->format('M d, Y')); ?>

                                            <?php endif; ?>
                                        </small>
                                        <a href="<?php echo e(route('blog.show', $post->slug)); ?>" class="btn btn-outline-primary btn-sm">
                                            Read More <i class="fas fa-arrow-right ms-1"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="col-12">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>No blog posts found.
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <?php echo e($posts->links()); ?>

        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-list me-2"></i>Categories
                    </h5>
                </div>
                <div class="card-body">
                    <?php $__empty_1 = true; $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <a href="<?php echo e(route('blog.category', $category->slug)); ?>" class="text-decoration-none">
                            <?php echo e($category->name); ?>

                        </a>
                        <span class="badge bg-light text-dark"><?php echo e($category->posts_count); ?></span>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p class="text-muted mb-0">No categories found.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\fullstack-PT_Murni\modular-laravel-app\Modules\Blog\Providers/../Resources/Views/frontend/index.blade.php ENDPATH**/ ?>