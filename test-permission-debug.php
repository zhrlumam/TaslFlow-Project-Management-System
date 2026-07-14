#!/usr/bin/env php
<?php

/**
 * Permission Debug Script
 * Run: php test-permission-debug.php
 */

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\DB;

echo "\n";
echo "╔══════════════════════════════════════════════════════════════╗\n";
echo "║           PERMISSION DEBUG - AUDIT VIEW CHECK               ║\n";
echo "╚══════════════════════════════════════════════════════════════╝\n";
echo "\n";

// Test 1: Check if audit-view permission exists
echo "📋 TEST 1: Check Permission Existence\n";
echo str_repeat("─", 60) . "\n";

$permission = Permission::where('name', 'audit-view')->first();
if ($permission) {
    echo "✅ Permission 'audit-view' EXISTS\n";
    echo "   ID: {$permission->id}\n";
    echo "   Name: {$permission->name}\n";
    echo "   Guard: {$permission->guard_name}\n";
} else {
    echo "❌ Permission 'audit-view' NOT FOUND!\n";
    echo "   Creating permission...\n";
    $permission = Permission::create([
        'name' => 'audit-view',
        'guard_name' => 'web'
    ]);
    echo "✅ Permission created!\n";
}

echo "\n";

// Test 2: Check Administrator role
echo "📋 TEST 2: Check Administrator Role\n";
echo str_repeat("─", 60) . "\n";

$adminRole = Role::where('name', 'Administrator')->first();
if ($adminRole) {
    echo "✅ Role 'Administrator' EXISTS\n";
    echo "   ID: {$adminRole->id}\n";
    echo "   Name: {$adminRole->name}\n";
    echo "   Guard: {$adminRole->guard_name}\n";
    
    // Check role permissions
    $rolePermissions = $adminRole->permissions()->pluck('name')->toArray();
    echo "   Total Permissions: " . count($rolePermissions) . "\n";
    
    if (in_array('audit-view', $rolePermissions)) {
        echo "   ✅ Has 'audit-view' permission\n";
    } else {
        echo "   ❌ MISSING 'audit-view' permission\n";
        echo "   Assigning permission...\n";
        $adminRole->givePermissionTo('audit-view');
        echo "   ✅ Permission assigned!\n";
    }
} else {
    echo "❌ Role 'Administrator' NOT FOUND!\n";
}

echo "\n";

// Test 3: Check role_has_permissions table
echo "📋 TEST 3: Check role_has_permissions Table\n";
echo str_repeat("─", 60) . "\n";

$roleHasPermission = DB::table('role_has_permissions')
    ->where('role_id', $adminRole->id)
    ->where('permission_id', $permission->id)
    ->first();

if ($roleHasPermission) {
    echo "✅ Link EXISTS in role_has_permissions\n";
    echo "   Role ID: {$roleHasPermission->role_id}\n";
    echo "   Permission ID: {$roleHasPermission->permission_id}\n";
} else {
    echo "❌ Link NOT FOUND in role_has_permissions\n";
    echo "   This is the problem! Fixing...\n";
    
    DB::table('role_has_permissions')->insert([
        'role_id' => $adminRole->id,
        'permission_id' => $permission->id,
    ]);
    
    echo "✅ Link created in role_has_permissions!\n";
}

echo "\n";

// Test 4: Find admin user and check permissions
echo "📋 TEST 4: Check Admin User Permissions\n";
echo str_repeat("─", 60) . "\n";

$admin = User::where('email', 'admin@taskflow.com')->first();
if ($admin) {
    echo "✅ Admin user found: {$admin->name}\n";
    echo "   Email: {$admin->email}\n";
    echo "   ID: {$admin->id}\n";
    
    // Check if user has Administrator role
    $userRoles = $admin->getRoleNames();
    echo "   Roles: " . $userRoles->implode(', ') . "\n";
    
    if ($userRoles->contains('Administrator')) {
        echo "   ✅ Has 'Administrator' role\n";
    } else {
        echo "   ❌ MISSING 'Administrator' role\n";
        echo "   Assigning role...\n";
        $admin->assignRole('Administrator');
        echo "   ✅ Role assigned!\n";
    }
    
    // Check model_has_roles table
    $modelHasRole = DB::table('model_has_roles')
        ->where('model_type', 'App\\Models\\User')
        ->where('model_id', $admin->id)
        ->where('role_id', $adminRole->id)
        ->first();
    
    if ($modelHasRole) {
        echo "   ✅ Link EXISTS in model_has_roles\n";
    } else {
        echo "   ❌ Link NOT FOUND in model_has_roles (fixing...)\n";
        DB::table('model_has_roles')->insert([
            'role_id' => $adminRole->id,
            'model_type' => 'App\\Models\\User',
            'model_id' => $admin->id,
        ]);
        echo "   ✅ Link created!\n";
    }
    
    // Reload user to clear cache
    $admin = User::find($admin->id);
    
    // Check direct permissions
    $userPermissions = $admin->getAllPermissions()->pluck('name')->toArray();
    echo "   Total Permissions: " . count($userPermissions) . "\n";
    
    if (in_array('audit-view', $userPermissions)) {
        echo "   ✅ Has 'audit-view' permission (via role)\n";
    } else {
        echo "   ❌ MISSING 'audit-view' permission\n";
    }
    
    // Test can() method
    $canView = $admin->can('audit-view');
    echo "   \$admin->can('audit-view'): " . ($canView ? '✅ TRUE' : '❌ FALSE') . "\n";
    
} else {
    echo "❌ Admin user not found at admin@taskflow.com\n";
}

echo "\n";

// Test 5: Check guard consistency
echo "📋 TEST 5: Check Guard Name Consistency\n";
echo str_repeat("─", 60) . "\n";

$allPermissions = Permission::all();
$allRoles = Role::all();

$wrongGuardPerms = $allPermissions->filter(fn($p) => $p->guard_name !== 'web');
$wrongGuardRoles = $allRoles->filter(fn($r) => $r->guard_name !== 'web');

if ($wrongGuardPerms->count() > 0) {
    echo "⚠️  Found " . $wrongGuardPerms->count() . " permissions with wrong guard:\n";
    foreach ($wrongGuardPerms as $p) {
        echo "   - {$p->name}: {$p->guard_name}\n";
    }
} else {
    echo "✅ All permissions use 'web' guard\n";
}

if ($wrongGuardRoles->count() > 0) {
    echo "⚠️  Found " . $wrongGuardRoles->count() . " roles with wrong guard:\n";
    foreach ($wrongGuardRoles as $r) {
        echo "   - {$r->name}: {$r->guard_name}\n";
    }
} else {
    echo "✅ All roles use 'web' guard\n";
}

echo "\n";

// Summary
echo "╔══════════════════════════════════════════════════════════════╗\n";
echo "║                        SUMMARY                               ║\n";
echo "╚══════════════════════════════════════════════════════════════╝\n";
echo "\n";

if ($admin && $admin->can('audit-view')) {
    echo "✅ SUCCESS! Admin user CAN access audit-view\n";
    echo "\n";
    echo "Next steps:\n";
    echo "1. Clear browser cache and cookies\n";
    echo "2. Logout and login again\n";
    echo "3. Try accessing /audit-logs\n";
} else {
    echo "❌ FAILED! Admin user CANNOT access audit-view\n";
    echo "\n";
    echo "Manual fix required:\n";
    echo "1. Run: php artisan db:seed --class=PermissionSeeder\n";
    echo "2. Clear cache: php artisan permission:cache-reset\n";
    echo "3. Test again with this script\n";
}

echo "\n";
