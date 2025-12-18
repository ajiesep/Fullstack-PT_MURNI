<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\ModuleManager;
use Illuminate\Support\Facades\File;

class ModuleServiceProvider extends ServiceProvider
{
    
    public function register(): void
    {
        $this->app->singleton(ModuleManager::class);
    }

    
    public function boot(): void
    {
        $this->loadActiveModules();
    }

    protected function loadActiveModules()
    {
        try {
            $moduleManager = app(ModuleManager::class);
            $activeModules = $moduleManager->getActiveModules();

            foreach ($activeModules as $moduleName) {
                $this->loadModule($moduleName);
            }
        } catch (\Exception $e) {
            
        }
    }

    
    protected function loadModule($moduleName)
    {
        $modulePath = base_path("Modules/{$moduleName}");
        $providerPath = "{$modulePath}/Providers/{$moduleName}ServiceProvider.php";

        if (File::exists($providerPath)) {
            $providerClass = "Modules\\{$moduleName}\\Providers\\{$moduleName}ServiceProvider";
            
            if (class_exists($providerClass)) {
                $this->app->register($providerClass);
            }
        }
    }
}
