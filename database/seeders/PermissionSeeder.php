<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use App\Models\Role;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        $permissions = [
            // User Management
            'user-list',
            'user-create',
            'user-edit',
            'user-delete',
            
            // Role Management
            'role-list',
            'role-create',
            'role-edit',
            'role-delete',
            
            // Category Management
            'category-list',
            'category-create',
            'category-edit',
            'category-delete',
            
            // Project Management
            'project-list',
            'project-create',
            'project-edit',
            'project-delete',
            'project-view',
            
            // Task Management
            'task-list',
            'task-create',
            'task-edit',
            'task-delete',
            'task-view',
            'task-assign',
            'task-complete',

            // Report & Audit Management
            'report-view',
            'audit-view',
            'excel-export',
            'excel-import',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(
                ['name' => $permission, 'guard_name' => 'web']
            );
        }

        // Assign permissions to roles
        $adminRole = Role::where('name', 'Administrator')->first();
        $managerRole = Role::where('name', 'Manager')->first();
        $staffRole = Role::where('name', 'Staff')->first();

        // Administrator has all permissions
        $adminRole->givePermissionTo(Permission::all());

        // Manager permissions
        $managerRole->givePermissionTo([
            'user-list',
            'category-list',
            'project-list',
            'project-create',
            'project-edit',
            'project-view',
            'task-list',
            'task-create',
            'task-edit',
            'task-view',
            'task-assign',
            // Manager can view reports and audit but NOT import/export
            'report-view',
            'audit-view',
        ]);

        // Staff permissions
        $staffRole->givePermissionTo([
            'project-list',
            'project-view',
            'task-list',
            'task-view',
            'task-edit',
            'task-complete',
        ]);
    }
}
