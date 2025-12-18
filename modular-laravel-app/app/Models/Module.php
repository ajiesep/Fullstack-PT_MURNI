<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Module extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'display_name',
        'description',
        'version',
        'status',
        'installed_at',
    ];

    protected $casts = [
        'installed_at' => 'datetime',
    ];

    
    public function settings()
    {
        return $this->hasMany(ModuleSetting::class, 'module_name', 'name');
    }

    
    public function isActive()
    {
        return $this->status === 'active';
    }

    
    public function activate()
    {
        $this->update(['status' => 'active']);
        return $this;
    }

    
    public function deactivate()
    {
        $this->update(['status' => 'inactive']);
        return $this;
    }
}