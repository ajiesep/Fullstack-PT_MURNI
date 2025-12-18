<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Role;
use App\Models\Permission;

class UpdateRolePermissions extends Command
{
    
    protected $signature = 'permissions:update-roles';

    
    protected $description = 'Update role permissions with blog permissions';

    
    public function handle()
    {
        $this->info('Updating role permissions...');

        $this->createBlogPermissionsIfNeeded();

        $superAdmin = Role::where('name', 'super_admin')->first();
        if ($superAdmin) {
            $allPermissions = Permission::all();
            $superAdmin->permissions()->sync($allPermissions->pluck('id'));
            $this->info("Super Admin: {$allPermissions->count()} permissions assigned");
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
            $this->info("Admin: {$adminPermissions->count()} permissions assigned");
        }

        $editor = Role::where('name', 'editor')->first();
        if ($editor) {
            $editorPermissions = Permission::whereIn('name', [
                'users.view',
                'blog.view', 'blog.create', 'blog.edit',
                'blog.categories.view'
            ])->get();
            $editor->permissions()->sync($editorPermissions->pluck('id'));
            $this->info("Editor: {$editorPermissions->count()} permissions assigned");
        }

        $user = Role::where('name', 'user')->first();
        if ($user) {
            $user->permissions()->sync([]);
            $this->info("User: No admin permissions (frontend only)");
        }

        $this->info('Role permissions updated successfully!');
        
        return 0;
    }

    
    private function createBlogPermissionsIfNeeded()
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
}
