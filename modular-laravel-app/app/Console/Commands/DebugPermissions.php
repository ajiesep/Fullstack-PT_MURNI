<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\Permission;
use App\Models\Role;

class DebugPermissions extends Command
{
    
    protected $signature = 'debug:permissions {email}';

    
    protected $description = 'Debug user permissions';

    
    public function handle()
    {
        $email = $this->argument('email');
        $user = User::where('email', $email)->first();
        
        if (!$user) {
            $this->error("User with email {$email} not found");
            return;
        }
        
        $this->info("User: {$user->name} ({$user->email})");
        $this->info("Role: " . ($user->role ? $user->role->display_name : 'No Role'));
        
        if ($user->role) {
            $this->info("Role Permissions:");
            $rolePermissions = $user->role->permissions;
            foreach ($rolePermissions as $permission) {
                $this->line("  - {$permission->name} ({$permission->module_name})");
            }
            
            $blogPermissions = $rolePermissions->where('module_name', 'Blog');
            $this->info("Blog Permissions Count: " . $blogPermissions->count());
            
            $canCreateBlog = $user->hasPermission('blog.create');
            $this->info("Can create blog posts: " . ($canCreateBlog ? 'YES' : 'NO'));
        }
        
        $this->info("\nAll Blog Permissions in system:");
        $allBlogPermissions = Permission::where('module_name', 'Blog')->get();
        foreach ($allBlogPermissions as $permission) {
            $this->line("  - {$permission->name}: {$permission->display_name}");
        }
    }
}
