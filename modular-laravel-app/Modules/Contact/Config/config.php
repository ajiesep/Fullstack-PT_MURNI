<?php

return [
    'name' => 'Contact',
    'display_name' => 'Contact Management',
    'description' => 'Contact form and message management system',
    'version' => '1.0.0',
    'author' => 'Ajiesep Web App',
    'dependencies' => [],
    'permissions' => [
        'contact.view' => 'View Contact Messages',
        'contact.manage' => 'Manage Contact Messages',
        'contact.delete' => 'Delete Contact Messages',
    ],
    'admin_menu' => [
        'title' => 'Contact',
        'icon' => 'fas fa-envelope',
        'route' => 'admin.contact.messages.index',
        'order' => 300,
    ],
    'frontend_menu' => [
        'title' => 'Contact',
        'route' => 'contact.index',
        'order' => 400,
    ],
];

