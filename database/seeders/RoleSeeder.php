<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            [
                'uuid' => Str::uuid(),
                'name' => 'Administrator',
                'description' => 'Full system access with all permissions',
                'guard_name' => 'web',
            ],
            [
                'uuid' => Str::uuid(),
                'name' => 'Manager',
                'description' => 'Can manage projects, assign tasks, and oversee team activities',
                'guard_name' => 'web',
            ],
            [
                'uuid' => Str::uuid(),
                'name' => 'Staff',
                'description' => 'Can view assigned tasks and update task progress',
                'guard_name' => 'web',
            ],
        ];

        foreach ($roles as $role) {
            Role::create($role);
        }
    }
}
