<?php

return [
    'name' => 'Product',
    'display_name' => 'Product Management',
    'description' => 'Complete product/service management system with categories, images, and inventory tracking',
    'version' => '1.0.0',
    'author' => 'Ajiesep Web App',
    'dependencies' => [],
    'permissions' => [
        'product.view' => 'View Products',
        'product.create' => 'Create Products',
        'product.edit' => 'Edit Products',
        'product.delete' => 'Delete Products',
        'product.manage_categories' => 'Manage Product Categories',
    ],
    'admin_menu' => [
        'title' => 'Products',
        'icon' => 'fas fa-shopping-bag',
        'route' => 'admin.product.products.index',
        'order' => 200,
        'children' => [
            [
                'title' => 'All Products',
                'route' => 'admin.product.products.index',
            ],
            [
                'title' => 'Categories',
                'route' => 'admin.product.categories.index',
            ],
            [
                'title' => 'Create Product',
                'route' => 'admin.product.products.create',
            ],
        ],
    ],
    'frontend_menu' => [
        'title' => 'Products',
        'route' => 'product.index',
        'order' => 300,
    ],
];

