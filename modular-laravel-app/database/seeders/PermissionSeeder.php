<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Permission;
use App\Models\Role;

class PermissionSeeder extends Seeder
{
    
    public function run(): void
    {
        $corePermissions = [
            'system.manage' => 'Manage System Settings',
            'modules.manage' => 'Manage Modules',
            'users.view' => 'View Users',
            'users.create' => 'Create Users',
            'users.edit' => 'Edit Users',
            'users.delete' => 'Delete Users',
            'roles.view' => 'View Roles',
            'roles.create' => 'Create Roles',
            'roles.edit' => 'Edit Roles',
            'roles.delete' => 'Delete Roles',
            'permissions.view' => 'View Permissions',
            'permissions.manage' => 'Manage Permissions',
        ];

        foreach ($corePermissions as $name => $description) {
            Permission::firstOrCreate(['name' => $name], [
                'display_name' => $description,
                'description' => $description,
                'module_name' => 'core',
            ]);
        }

        $this->createBlogPermissions();

        $this->assignPermissionsToRoles();
    }

    
    private function createBlogPermissions()
    {
        $blogPermissions = [
            'blog.view' => 'View Blog Posts',
            'blog.create' => 'Create Blog Posts',
            'blog.edit' => 'Edit Blog Posts',
            'blog.delete' => 'Delete Blog Posts',
            'blog.publish' => 'Publish Blog Posts',
            'blog.categories.view' => 'View Blog Categories',
            'blog.categories.create' => 'Create Blog Categories',
            'blog.categories.edit' => 'Edit Blog Categories',
            'blog.categories.delete' => 'Delete Blog Categories',
        ];

        foreach ($blogPermissions as $name => $description) {
            Permission::firstOrCreate(['name' => $name], [
                'display_name' => $description,
                'description' => $description,
                'module_name' => 'Blog',
            ]);
        }
    }

    private function assignPermissionsToRoles()
    {
        $superAdmin = Role::where('name', 'super_admin')->first();
        if ($superAdmin) {
            $allPermissions = Permission::all();
            $superAdmin->permissions()->sync($allPermissions->pluck('id'));
        }

        $admin = Role::where('name', 'admin')->first();
        if ($admin) {
            $adminPermissions = Permission::whereIn('name', [
                'users.view', 'users.create', 'users.edit',
                'roles.view', 'permissions.view',
                'blog.view', 'blog.create', 'blog.edit', 'blog.delete', 'blog.publish',
                'blog.categories.view', 'blog.categories.create', 'blog.categories.edit', 'blog.categories.delete'
            ])->get();
            $admin->permissions()->sync($adminPermissions->pluck('id'));
        }

        $editor = Role::where('name', 'editor')->first();
        if ($editor) {
            $editorPermissions = Permission::whereIn('name', [
                'users.view',
                'blog.view', 'blog.create', 'blog.edit',
                'blog.categories.view'
            ])->get();
            $editor->permissions()->sync($editorPermissions->pluck('id'));
        }
    }
}
