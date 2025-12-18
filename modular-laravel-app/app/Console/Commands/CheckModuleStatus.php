<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Module;
use App\Services\ModuleManager;

class CheckModuleStatus extends Command
{
    
    protected $signature = 'module:status';

    
    protected $description = 'Check module status and routes';

    
    public function handle()
    {
        $this->info('Checking module status...');
        
        $blogModule = Module::where('name', 'Blog')->first();
        if ($blogModule) {
            $this->info("Blog Module in DB: {$blogModule->status}");
        } else {
            $this->error("Blog Module NOT FOUND in database");
        }
        
        $moduleManager = app(ModuleManager::class);
        $activeModules = $moduleManager->getActiveModules();
        $this->info("Active Modules: " . implode(', ', $activeModules));
        
        $providers = app()->getLoadedProviders();
        $blogProviderLoaded = isset($providers['Modules\\Blog\\Providers\\BlogServiceProvider']);
        $this->info("BlogServiceProvider loaded: " . ($blogProviderLoaded ? 'YES' : 'NO'));
        
        $routes = \Illuminate\Support\Facades\Route::getRoutes();
        $blogCreateRoute = $routes->getByName('admin.blog.posts.create');
        $this->info("Blog create route exists: " . ($blogCreateRoute ? 'YES' : 'NO'));
        
        if ($blogCreateRoute) {
            $this->info("Route URI: " . $blogCreateRoute->uri());
            $this->info("Route Action: " . $blogCreateRoute->getActionName());
            $this->info("Route Middleware: " . implode(', ', $blogCreateRoute->middleware()));
        }
        
        return 0;
    }
}
