<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\ModuleManager;

class InstallModuleCommand extends Command
{
    
    protected $signature = 'module:install {name : The name of the module to install}';

    
    protected $description = 'Install a module';

    
    public function handle()
    {
        $moduleName = $this->argument('name');
        $moduleManager = app(ModuleManager::class);

        $this->info("Installing module: {$moduleName}");

        if ($moduleManager->installModule($moduleName)) {
            $this->info("Module '{$moduleName}' installed successfully!");
            
            if ($moduleManager->enableModule($moduleName)) {
                $this->info("Module '{$moduleName}' enabled successfully!");
            }
        } else {
            $this->error("Failed to install module '{$moduleName}'");
        }
    }
}
