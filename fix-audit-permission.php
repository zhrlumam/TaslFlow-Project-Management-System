<?php

/**
 * FIX AUDIT-VIEW PERMISSION
 * 
 * Script ini memastikan:
 * 1. Permission audit-view ada di database
 * 2. Role Administrator memiliki permission audit-view
 * 3. User admin memiliki role Administrator
 * 4. Cache permission di-reset
 */

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

echo "🔧 FIX AUDIT-VIEW PERMISSION\n";
echo str_repeat('=', 60) . "\n\n";

// 1. Check/Create audit-view permission
echo "1️⃣  Checking permission 'audit-view'...\n";
$permission = Permission::firstOrCreate(
    ['name' => 'audit-view'],
    ['guard_name' => 'web']
);
echo "   ✅ Permission 'audit-view' exists (ID: {$permission->id})\n\n";

// 2. Check Administrator role
echo "2️⃣  Checking role 'Administrator'...\n";
$adminRole = Role::where('name', 'Administrator')->first();
if (!$adminRole) {
    echo "   ❌ Role 'Administrator' NOT FOUND!\n";
    echo "   Run: php artisan db:seed --class=PermissionSeeder\n\n";
    exit(1);
}
echo "   ✅ Role 'Administrator' exists (ID: {$adminRole->id})\n\n";

// 3. Assign audit-view to Administrator
echo "3️⃣  Assigning 'audit-view' to 'Administrator'...\n";
if ($adminRole->hasPermissionTo('audit-view')) {
    echo "   ℹ️  Already assigned\n\n";
} else {
    $adminRole->givePermissionTo('audit-view');
    echo "   ✅ Permission assigned!\n\n";
}

// 4. Check admin user
echo "4️⃣  Checking admin user (admin@taskflow.com)...\n";
$admin = User::where('email', 'admin@taskflow.com')->first();
if (!$admin) {
    echo "   ❌ Admin user NOT FOUND!\n";
    echo "   Run: php artisan db:seed --class=AdminUserSeeder\n\n";
    exit(1);
}
echo "   ✅ Admin user found (ID: {$admin->id})\n\n";

// 5. Check admin has Administrator role
echo "5️⃣  Checking admin role assignment...\n";
if ($admin->hasRole('Administrator')) {
    echo "   ✅ Admin has 'Administrator' role\n\n";
} else {
    echo "   ⚠️  Assigning 'Administrator' role to admin...\n";
    $admin->assignRole('Administrator');
    echo "   ✅ Role assigned!\n\n";
}

// 6. Verify permission check
echo "6️⃣  Testing permission check...\n";
// Clear cache first
app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
$admin = $admin->fresh(); // Reload from database

if ($admin->can('audit-view')) {
    echo "   ✅ \$admin->can('audit-view') = TRUE\n\n";
} else {
    echo "   ❌ \$admin->can('audit-view') = FALSE\n";
    echo "   Something is wrong with permission assignment!\n\n";
    
    // Debug info
    echo "   Debug Info:\n";
    echo "   - Roles: " . $admin->getRoleNames()->implode(', ') . "\n";
    echo "   - Permissions: " . $admin->getAllPermissions()->pluck('name')->implode(', ') . "\n\n";
    exit(1);
}

// 7. Clear all caches
echo "7️⃣  Clearing caches...\n";
\Illuminate\Support\Facades\Artisan::call('permission:cache-reset');
echo "   ✅ Permission cache cleared\n";
\Illuminate\Support\Facades\Artisan::call('optimize:clear');
echo "   ✅ All caches cleared\n\n";

// 8. Final verification
echo "8️⃣  Final verification...\n";
$admin = User::where('email', 'admin@taskflow.com')->first();
$adminRole = Role::where('name', 'Administrator')->first();
$permission = Permission::where('name', 'audit-view')->first();

echo "   📊 Database Check:\n";
echo "   - Permission 'audit-view' ID: {$permission->id}\n";
echo "   - Role 'Administrator' ID: {$adminRole->id}\n";
echo "   - User 'admin@taskflow.com' ID: {$admin->id}\n";
echo "   - User has role: " . ($admin->hasRole('Administrator') ? 'YES' : 'NO') . "\n";
echo "   - Role has permission: " . ($adminRole->hasPermissionTo('audit-view') ? 'YES' : 'NO') . "\n";
echo "   - User can 'audit-view': " . ($admin->can('audit-view') ? 'YES' : 'NO') . "\n\n";

echo str_repeat('=', 60) . "\n";
echo "✅ FIX COMPLETED!\n\n";
echo "📝 Next Steps:\n";
echo "   1. Restart your PHP server (php artisan serve)\n";
echo "   2. Clear browser cache and cookies\n";
echo "   3. Logout and login again as admin@taskflow.com\n";
echo "   4. Try accessing /audit-logs page\n\n";
