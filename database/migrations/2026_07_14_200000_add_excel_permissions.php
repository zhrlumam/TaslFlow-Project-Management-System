<?php

use Illuminate\Database\Migrations\Migration;
use Spatie\Permission\Models\Permission;
use App\Models\Role;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Add excel/report permissions and assign to roles.
     */
    public function up(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $newPermissions = ['report-view', 'excel-export', 'excel-import'];

        foreach ($newPermissions as $perm) {
            Permission::firstOrCreate([
                'name'       => $perm,
                'guard_name' => 'web',
            ]);
        }

        // Administrator: all permissions
        $adminRole = Role::where('name', 'Administrator')->first();
        if ($adminRole) {
            $adminRole->givePermissionTo(Permission::all());
        }

        // Manager: report-view only
        $managerRole = Role::where('name', 'Manager')->first();
        if ($managerRole) {
            $managerRole->givePermissionTo('report-view');
        }

        // Reset cache again after changes
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        foreach (['report-view', 'excel-export', 'excel-import'] as $perm) {
            $permission = Permission::where('name', $perm)->first();
            if ($permission) {
                $permission->roles()->detach();
                $permission->users()->detach();
                $permission->delete();
            }
        }
    }
};
