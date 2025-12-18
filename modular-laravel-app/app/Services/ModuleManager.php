<?php

namespace App\Services;

use App\Models\Module;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;

class ModuleManager
{
    protected $modulesPath;

    public function __construct()
    {
        $this->modulesPath = base_path('Modules');
    }

    
    public function getAllModules()
    {
        $modules = [];
        
        if (!File::exists($this->modulesPath)) {
            return $modules;
        }

        $directories = File::directories($this->modulesPath);
        
        foreach ($directories as $directory) {
            $moduleName = basename($directory);
            $configPath = $directory . '/Config/config.php';
            
            if (File::exists($configPath)) {
                $config = include $configPath;
                
                try {
                    $dbModule = Module::where('name', $moduleName)->first();
                } catch (\Exception $e) {
                    $dbModule = null;
                }
                
                $modules[$moduleName] = array_merge($config, [
                    'path' => $directory,
                    'installed' => $dbModule ? true : false,
                    'active' => $dbModule ? $dbModule->status === 'active' : false,
                ]);
            }
        }
        
        return $modules;
    }

    
    public function getActiveModules()
    {
        try {
            return Cache::remember('active_modules', 3600, function () {
                return Module::where('status', 'active')->pluck('name')->toArray();
            });
        } catch (\Exception $e) {
            return [];
        }
    }

    
    public function enableModule($moduleName)
    {
        $module = Module::where('name', $moduleName)->first();
        
        if (!$module) {
            $this->installModule($moduleName);
            $module = Module::where('name', $moduleName)->first();
        }
        
        if ($module) {
            $module->update(['status' => 'active']);
            Cache::forget('active_modules');
            return true;
        }
        
        return false;
    }

    
    public function disableModule($moduleName)
    {
        $module = Module::where('name', $moduleName)->first();
        
        if ($module) {
            $module->update(['status' => 'inactive']);
            Cache::forget('active_modules');
            return true;
        }
        
        return false;
    }

    
    public function getModuleConfig($moduleName)
    {
        $configPath = $this->modulesPath . '/' . $moduleName . '/Config/config.php';
        
        if (File::exists($configPath)) {
            return include $configPath;
        }
        
        return null;
    }

    
    public function installModule($moduleName)
    {
        $config = $this->getModuleConfig($moduleName);
        
        if (!$config) {
            return false;
        }

        $migrationsPath = $this->modulesPath . '/' . $moduleName . '/Database/Migrations';
        if (File::exists($migrationsPath)) {
            Artisan::call('migrate', ['--path' => 'Modules/' . $moduleName . '/Database/Migrations']);
        }

        Module::create([
            'name' => $moduleName,
            'display_name' => $config['display_name'] ?? $moduleName,
            'description' => $config['description'] ?? '',
            'version' => $config['version'] ?? '1.0.0',
            'status' => 'inactive',
            'installed_at' => now(),
        ]);

        $this->installModulePermissions($moduleName, $config);

        return true;
    }

    
    protected function installModulePermissions($moduleName, $config)
    {
        if (isset($config['permissions']) && is_array($config['permissions'])) {
            $newPermissions = [];
            
            foreach ($config['permissions'] as $permission => $description) {
                $perm = \App\Models\Permission::firstOrCreate([
                    'name' => $permission,
                ], [
                    'display_name' => $description,
                    'description' => $description,
                    'module_name' => $moduleName,
                ]);
                
                $newPermissions[] = $perm->id;
            }
            
            $superAdmin = \App\Models\Role::where('name', 'super_admin')->first();
            if ($superAdmin && !empty($newPermissions)) {
                $existingPermissions = $superAdmin->permissions()->pluck('permissions.id')->toArray();
                $allPermissions = array_unique(array_merge($existingPermissions, $newPermissions));
                $superAdmin->permissions()->sync($allPermissions);
            }
        }
    }

    
    public function uninstallModule($moduleName)
    {
        $module = Module::where('name', $moduleName)->first();
        
        if ($module) {
            \App\Models\Permission::where('module_name', $moduleName)->delete();
            
            $module->delete();
            
            Cache::forget('active_modules');
            return true;
        }
        
        return false;
    }

    
    public function getAdminMenuItems()
    {
        $menuItems = [];
        $activeModules = $this->getActiveModules();
        
        foreach ($activeModules as $moduleName) {
            $config = $this->getModuleConfig($moduleName);
            if ($config && isset($config['admin_menu'])) {
                $menuItems[] = $config['admin_menu'];
            }
        }
        
        usort($menuItems, function ($a, $b) {
            return ($a['order'] ?? 999) <=> ($b['order'] ?? 999);
        });
        
        return $menuItems;
    }

    
    public function getFrontendMenuItems()
    {
        $menuItems = [];
        $activeModules = $this->getActiveModules();
        
        foreach ($activeModules as $moduleName) {
            $config = $this->getModuleConfig($moduleName);
            if ($config && isset($config['frontend_menu'])) {
                $menuItems[] = $config['frontend_menu'];
            }
        }
        
        usort($menuItems, function ($a, $b) {
            return ($a['order'] ?? 999) <=> ($b['order'] ?? 999);
        });
        
        return $menuItems;
    }
}