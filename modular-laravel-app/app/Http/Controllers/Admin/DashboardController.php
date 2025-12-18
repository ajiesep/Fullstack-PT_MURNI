<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Module;
use App\Services\ModuleManager;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }

    
    public function index()
    {
        $stats = [
            'total_users' => User::count(),
            'active_users' => User::where('status', 'active')->count(),
            'total_modules' => Module::count(),
            'active_modules' => Module::where('status', 'active')->count(),
        ];

        $recentUsers = User::with('role')
            ->latest()
            ->limit(5)
            ->get();

        $moduleManager = app(ModuleManager::class);
        $modules = $moduleManager->getAllModules();

        return view('admin.dashboard', compact('stats', 'recentUsers', 'modules'));
    }
}
