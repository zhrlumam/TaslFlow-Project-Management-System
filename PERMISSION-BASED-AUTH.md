# 🔐 Permission-Based Authorization Guide

**Status**: ✅ ACTIVE  
**Last Updated**: 14 Juli 2026

---

## 🎯 Core Principle

```
User → Role → Permissions
       ↓
    (Grouping Only)
       ↓
   Actual Access = Permission Check
```

**Rule**: Role is just for **grouping permissions**. Always check **permission**, never check **role name**.

---

## ❌ DON'T DO THIS

```php
// WRONG ❌
if ($user->hasRole('Administrator')) {
    // grant access
}

// WRONG ❌
$role = $user->roles->first()->name;
if ($role === 'Administrator') {
    return true;
}

// WRONG ❌
if ($role !== 'Administrator' && !$user->can('permission')) {
    abort(403);
}
```

---

## ✅ DO THIS

```php
// CORRECT ✅
if (!$user->can('permission-name')) {
    abort(403, 'Unauthorized');
}

// Administrator gets access via seeder
$adminRole->givePermissionTo(Permission::all());
```

---

## 📋 Available Permissions

```php
// User Management
'user-list', 'user-create', 'user-edit', 'user-delete'

// Role Management
'role-list', 'role-create', 'role-edit', 'role-delete'

// Category Management
'category-list', 'category-create', 'category-edit', 'category-delete'

// Project Management
'project-list', 'project-create', 'project-edit', 'project-delete', 'project-view'

// Task Management
'task-list', 'task-create', 'task-edit', 'task-delete', 'task-view', 
'task-assign', 'task-complete'

// Reports & Audit
'report-view', 'audit-view', 'excel-export', 'excel-import'
```

---

## 🔧 Implementation Examples

### Backend Controller

```php
// In any controller
public function index(Request $request)
{
    // Check permission (Administrator has this via seeder)
    if (!auth()->user()->can('audit-view')) {
        abort(403, 'Unauthorized access');
    }
    
    // Your logic here
}
```

### Frontend (Vue/Inertia)

```vue
<script setup>
import { computed } from 'vue'
import { usePage } from '@inertiajs/vue3'

const can = computed(() => usePage().props.can || {})
</script>

<template>
  <!-- Show menu based on permission -->
  <div v-if="can.audit_view">
    <Link :href="route('audit-logs.index')">Audit Trail</Link>
  </div>
  
  <!-- Locked state if no permission -->
  <div v-else>
    <span class="disabled">🔒 Audit Trail</span>
  </div>
</template>
```

### Middleware/Policy

```php
// In policy
public function view(User $user, Model $model)
{
    return $user->can('model-view');
}

// In controller constructor
public function __construct()
{
    $this->authorizeResource(Model::class, 'model');
}
```

---

## 🗄️ Permission Seeder

```php
// database/seeders/PermissionSeeder.php

// Create permissions
$permissions = [/* all permissions */];
foreach ($permissions as $permission) {
    Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
}

// Administrator: ALL permissions
$adminRole = Role::where('name', 'Administrator')->first();
$adminRole->givePermissionTo(Permission::all());

// Manager: Selected permissions
$managerRole = Role::where('name', 'Manager')->first();
$managerRole->givePermissionTo([
    'user-list',
    'project-list', 'project-create', 'project-edit',
    'audit-view',
    // No excel-export/import
]);

// Staff: Limited permissions
$staffRole = Role::where('name', 'Staff')->first();
$staffRole->givePermissionTo([
    'project-list', 'project-view',
    'task-list', 'task-view', 'task-complete',
]);
```

---

## 🎯 Permission Matrix

| Role          | User Mgmt | Role Mgmt | Audit Trail | Excel Export | Excel Import |
|---------------|-----------|-----------|-------------|--------------|--------------|
| Administrator | ✅ Full    | ✅ Full    | ✅ Yes       | ✅ Yes        | ✅ Yes        |
| Manager       | ✅ List    | ❌ No      | ✅ Yes       | ❌ No         | ❌ No         |
| Staff         | ❌ No      | ❌ No      | ❌ No        | ❌ No         | ❌ No         |

**Logic**: Access determined by permission, not role name.

---

## 🧪 Testing

### Test Administrator
```bash
# Should pass
$admin->can('audit-view')  // true
$admin->can('excel-export')  // true

# Why? Seeder gives Administrator all permissions
```

### Test Manager
```bash
# Should pass
$manager->can('audit-view')  // true (has permission)

# Should fail
$manager->can('excel-export')  // false (no permission)
```

### Test Staff
```bash
# Should fail
$staff->can('audit-view')  // false (no permission)
$staff->can('excel-export')  // false (no permission)
```

---

## ✅ Checklist for New Features

When adding new feature:

- [ ] Create permission in `PermissionSeeder`
- [ ] Assign to roles via seeder
- [ ] Check permission in controller (not role)
- [ ] Share permission flag via `HandleInertiaRequests`
- [ ] Use permission in Vue component
- [ ] Test with all roles

---

## 🚀 Quick Commands

```bash
# Clear permission cache
php artisan permission:cache-reset

# Re-run permission seeder
php artisan db:seed --class=PermissionSeeder

# Check user permissions (tinker)
php artisan tinker
$user = User::find(1);
$user->getAllPermissions()->pluck('name');
```

---

## 📚 References

- **Full Report**: `PROJECT-CLEANUP-REPORT.md`
- **Spatie Docs**: https://spatie.be/docs/laravel-permission
- **Seeder**: `database/seeders/PermissionSeeder.php`

---

**Remember**: 
- ✅ Check permission, not role
- ✅ Administrator has all permissions via seeder
- ✅ Role is just grouping
- ✅ Keep naming consistent (backend ↔ frontend)

**🎉 Permission-Based Authorization = Clean, Secure, Maintainable! 🎉**
