<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    
    public function run(): void
    {
        $roles = [
            [
                'name' => 'super_admin',
                'display_name' => 'Super Administrator',
                'description' => 'Full system access with module management capabilities',
            ],
            [
                'name' => 'admin',
                'display_name' => 'Administrator',
                'description' => 'Content management and limited user management',
            ],
            [
                'name' => 'editor',
                'display_name' => 'Editor',
                'description' => 'Content creation and editing capabilities',
            ],
            [
                'name' => 'user',
                'display_name' => 'User',
                'description' => 'Frontend access and profile management',
            ],
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate(['name' => $role['name']], $role);
        }
    }
}
