<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    
    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
        'status',
        'last_login_at',
    ];

    
    protected $hidden = [
        'password',
        'remember_token',
    ];

    
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'last_login_at' => 'datetime',
    ];

    
    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function permissions()
    {
        return $this->belongsToMany(Permission::class, 'user_permissions');
    }

    
    public function hasPermission($permission)
    {
        if (!$this->relationLoaded('permissions')) {
            $this->load('permissions');
        }

        if (is_string($permission)) {
            if ($this->permissions->contains('name', $permission)) {
                return true;
            }
        } else {
            if ($this->permissions->contains($permission)) {
                return true;
            }
        }

        if (!$this->relationLoaded('role')) {
            $this->load('role');
        }

        if ($this->role) {
            if (!$this->role->relationLoaded('permissions')) {
                $this->role->load('permissions');
            }
            return $this->role->hasPermission($permission);
        }

        return false;
    }

    
    public function hasAnyPermission($permissions)
    {
        foreach ($permissions as $permission) {
            if ($this->hasPermission($permission)) {
                return true;
            }
        }

        return false;
    }

    
    public function hasAllPermissions($permissions)
    {
        foreach ($permissions as $permission) {
            if (!$this->hasPermission($permission)) {
                return false;
            }
        }

        return true;
    }

    
    public function givePermissionTo($permission)
    {
        if (is_string($permission)) {
            $permission = Permission::where('name', $permission)->first();
        }

        if ($permission && !$this->hasPermission($permission)) {
            $this->permissions()->attach($permission);
        }

        return $this;
    }

    
    public function revokePermissionTo($permission)
    {
        if (is_string($permission)) {
            $permission = Permission::where('name', $permission)->first();
        }

        if ($permission) {
            $this->permissions()->detach($permission);
        }

        return $this;
    }

    
    public function isSuperAdmin()
    {
        return $this->role && $this->role->name === 'super_admin';
    }

    
    public function isAdmin()
    {
        if (!$this->relationLoaded('role')) {
            $this->load('role');
        }
        
        return $this->role && in_array($this->role->name, ['super_admin', 'admin']);
    }

    
    public function isActive()
    {
        return $this->status === 'active';
    }
}
