<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ModuleManager;
use Illuminate\Http\Request;

class ModuleController extends Controller
{
    protected $moduleManager;

    public function __construct(ModuleManager $moduleManager)
    {
        $this->middleware('admin');
        $this->middleware('permission:modules.manage');
        $this->moduleManager = $moduleManager;
    }

    
    public function index()
    {
        $modules = $this->moduleManager->getAllModules();
        return view('admin.modules.index', compact('modules'));
    }

    
    public function enable(Request $request, $moduleName)
    {
        if ($this->moduleManager->enableModule($moduleName)) {
            return back()->with('success', "Module '{$moduleName}' has been enabled successfully.");
        }

        return back()->with('error', "Failed to enable module '{$moduleName}'.");
    }

    
    public function disable(Request $request, $moduleName)
    {
        if ($this->moduleManager->disableModule($moduleName)) {
            return back()->with('success', "Module '{$moduleName}' has been disabled successfully.");
        }

        return back()->with('error', "Failed to disable module '{$moduleName}'.");
    }

    
    public function install(Request $request, $moduleName)
    {
        if ($this->moduleManager->installModule($moduleName)) {
            return back()->with('success', "Module '{$moduleName}' has been installed successfully.");
        }

        return back()->with('error', "Failed to install module '{$moduleName}'.");
    }

    
    public function uninstall(Request $request, $moduleName)
    {
        if ($this->moduleManager->uninstallModule($moduleName)) {
            return back()->with('success', "Module '{$moduleName}' has been uninstalled successfully.");
        }

        return back()->with('error', "Failed to uninstall module '{$moduleName}'.");
    }
}
