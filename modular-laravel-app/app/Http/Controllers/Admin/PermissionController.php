<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use Illuminate\Http\Request;

class PermissionController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }

    
    public function index(Request $request)
    {
        $query = Permission::query();

        if ($request->filled('module')) {
            $query->where('module_name', $request->module);
        }

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('display_name', 'like', '%' . $request->search . '%');
            });
        }

        $permissions = $query->orderBy('module_name')->orderBy('name')->paginate(20);
        $modules = Permission::distinct()->pluck('module_name')->filter();

        return view('admin.permissions.index', compact('permissions', 'modules'));
    }
}

