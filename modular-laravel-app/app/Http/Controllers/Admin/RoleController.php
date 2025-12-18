<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\Permission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RoleController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }

    
    public function index()
    {
        $roles = Role::withCount('users')->withCount('permissions')->get();
        return view('admin.roles.index', compact('roles'));
    }

    
    public function create()
    {
        $permissions = Permission::orderBy('module_name')->orderBy('name')->get()->groupBy('module_name');
        return view('admin.roles.create', compact('permissions'));
    }

    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:roles',
            'display_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        DB::transaction(function () use ($validated) {
            $role = Role::create([
                'name' => $validated['name'],
                'display_name' => $validated['display_name'],
                'description' => $validated['description'] ?? null,
            ]);

            if (isset($validated['permissions'])) {
                $role->permissions()->sync($validated['permissions']);
            }
        });

        return redirect()->route('admin.roles.index')
            ->with('success', 'Role created successfully.');
    }

    
    public function show(Role $role)
    {
        $role->load(['users', 'permissions']);
        $permissions = Permission::orderBy('module_name')->orderBy('name')->get()->groupBy('module_name');
        return view('admin.roles.show', compact('role', 'permissions'));
    }

    
    public function edit(Role $role)
    {
        $permissions = Permission::orderBy('module_name')->orderBy('name')->get()->groupBy('module_name');
        $role->load('permissions');
        return view('admin.roles.edit', compact('role', 'permissions'));
    }

    
    public function update(Request $request, Role $role)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', \Illuminate\Validation\Rule::unique('roles')->ignore($role->id)],
            'display_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        DB::transaction(function () use ($validated, $role) {
            $role->update([
                'name' => $validated['name'],
                'display_name' => $validated['display_name'],
                'description' => $validated['description'] ?? null,
            ]);

            if (isset($validated['permissions'])) {
                $role->permissions()->sync($validated['permissions']);
            } else {
                $role->permissions()->sync([]);
            }
        });

        return redirect()->route('admin.roles.index')
            ->with('success', 'Role updated successfully.');
    }

    
    public function destroy(Role $role)
    {
        if (in_array($role->name, ['super_admin', 'admin', 'editor', 'user'])) {
            return back()->with('error', 'System roles cannot be deleted.');
        }

        if ($role->users()->count() > 0) {
            return back()->with('error', 'Cannot delete role with assigned users. Please reassign users first.');
        }

        $role->delete();

        return redirect()->route('admin.roles.index')
            ->with('success', 'Role deleted successfully.');
    }
}

