<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Role;
use App\Models\Permission;

class SyncSuperAdminPermissions extends Command
{
    
    protected $signature = 'permissions:sync-super-admin';

    
    protected $description = 'Sync all permissions to Super Admin role';

    
    public function handle()
    {
        $this->info('Syncing all permissions to Super Admin role...');
        
        $superAdmin = Role::where('name', 'super_admin')->first();
        
        if (!$superAdmin) {
            $this->error('Super Admin role not found!');
            return 1;
        }
        
        $allPermissions = Permission::all();
        
        $this->info("Found {$allPermissions->count()} permissions in system");
        
        $superAdmin->permissions()->sync($allPermissions->pluck('id'));
        
        $this->info('Successfully synced all permissions to Super Admin role');
        
        $blogPermissions = $allPermissions->where('module_name', 'Blog');
        $this->info("Blog permissions synced: {$blogPermissions->count()}");
        
        return 0;
    }
}
