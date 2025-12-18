<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ModuleSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'module_name',
        'key',
        'value',
    ];

    
    public function module()
    {
        return $this->belongsTo(Module::class, 'module_name', 'name');
    }

    
    public static function getValue($moduleName, $key, $default = null)
    {
        $setting = static::where('module_name', $moduleName)
                         ->where('key', $key)
                         ->first();

        return $setting ? $setting->value : $default;
    }

    
    public static function setValue($moduleName, $key, $value)
    {
        return static::updateOrCreate([
            'module_name' => $moduleName,
            'key' => $key,
        ], [
            'value' => $value,
        ]);
    }
}