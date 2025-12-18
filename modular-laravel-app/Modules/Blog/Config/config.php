<?php

return [
    'name' => 'Blog',
    'display_name' => 'Blog Management',
    'description' => 'Sistem manajemen blog lengkap dengan kategori dan posting',
    'version' => '1.0.0',
    'author' => 'Ajiesep Web App',
    'dependencies' => [],
    'permissions' => [
        'blog.view' => 'View Blog Posts',
        'blog.create' => 'Create Blog Posts',
        'blog.edit' => 'Edit Blog Posts',
        'blog.delete' => 'Delete Blog Posts',
        'blog.publish' => 'Publish Blog Posts',
        'blog.categories.view' => 'View Blog Categories',
        'blog.categories.create' => 'Create Blog Categories',
        'blog.categories.edit' => 'Edit Blog Categories',
        'blog.categories.delete' => 'Delete Blog Categories',
    ],
    'admin_menu' => [
        'title' => 'Blog',
        'icon' => 'fas fa-blog',
        'route' => 'admin.blog.posts.index',
        'order' => 100,
        'children' => [
            [
                'title' => 'All Posts',
                'route' => 'admin.blog.posts.index',
            ],
            [
                'title' => 'Categories',
                'route' => 'admin.blog.categories.index',
            ],
            [
                'title' => 'Create Post',
                'route' => 'admin.blog.posts.create',
            ],
        ],
    ],
    'frontend_menu' => [
        'title' => 'Blog',
        'route' => 'blog.index',
        'order' => 200,
    ],
];