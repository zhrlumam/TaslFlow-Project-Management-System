# 🏗️ TaskFlow Permission Architecture

## Overview

TaskFlow menggunakan **Hybrid Permission System**: kombinasi role-based dan permission-based access control menggunakan Spatie Laravel Permission.

---

## 🎯 Design Philosophy

### Core Principles

1. **Permission-First**: Akses ditentukan oleh permission, bukan hardcode role check
2. **Administrator Safety**: Administrator selalu punya akses via role bypass
3. **Flexibility**: Manager & Staff access configurable via permission assignment
4. **Clean Architecture**: Database-driven, no hardcoded logic

---

## 📊 Architecture Layers

```
┌─────────────────────────────────────────────────┐
│           1. DATABASE LAYER                     │
│  ┌────────┐  ┌────────┐  ┌──────────────────┐  │
│  │  User  │  │  Role  │  │   Permission     │  │
│  └────────┘  └────────┘  └──────────────────┘  │
│       ↓           ↓               ↓             │
│  ┌──────────────────────────────────────────┐  │
│  │     model_has_roles                      │  │
│  │     role_has_permissions                 │  │
│  └──────────────────────────────────────────┘  │
└─────────────────────────────────────────────────┘
                     ↓
┌─────────────────────────────────────────────────┐
│        2. MIDDLEWARE LAYER                      │
│  HandleInertiaRequests.php                      │
│  ┌──────────────────────────────────────────┐  │
│  │  'can' => [                              │  │
│  │    'audit_view' =>                       │  │
│  │      hasRole('Administrator') ||         │  │
│  │      can('audit-view')                   │  │
│  │  ]                                       │  │
│  └──────────────────────────────────────────┘  │
└─────────────────────────────────────────────────┘
                     ↓
┌─────────────────────────────────────────────────┐
│         3. FRONTEND LAYER                       │
│  Vue Components                                 │
│  ┌──────────────────────────────────────────┐  │
│  │  <div v-if="can.audit_view">            │  │
│  │    <!-- Show content -->                 │  │
│  │  </div>                                  │  │
│  └──────────────────────────────────────────┘  │
└─────────────────────────────────────────────────┘
```

---

## 🔐 Permission Check Flow

### For Administrator:

```php
// Middleware (HandleInertiaRequests.php)
'audit_view' => $user->hasRole('Administrator') || $user->can('audit-view')
                      ↓                              ↓
                  TRUE (fast)                  TRUE (via seeder)
                      ↓                              ↓
                      └──────────── TRUE ───────────┘
```

**Result**: Administrator **ALWAYS** gets `true` (double guarantee)

### For Manager/Staff:

```php
// Middleware (HandleInertiaRequests.php)
'audit_view' => $user->hasRole('Administrator') || $user->can('audit-view')
                      ↓                              ↓
                  FALSE                         TRUE/FALSE (database)
                      ↓                              ↓
                      └──────────── TRUE/FALSE ─────┘
```

**Result**: Depends on permission assignment in database

---

## 📁 Key Files

### 1. Database Seeder

**File**: `database/seeders/PermissionSeeder.php`

```php
// Create all permissions
Permission::create(['name' => 'audit-view']);

// Create roles
$admin = Role::create(['name' => 'Administrator']);
$manager = Role::create(['name' => 'Manager']);

// Assign ALL permissions to Administrator
$admin->givePermissionTo(Permission::all());
```

**Purpose**: Setup permissions & assign to Administrator

---

### 2. Middleware

**File**: `app/Http/Middleware/HandleInertiaRequests.php`

```php
'can' => $user ? [
    'audit_view' => $user->hasRole('Administrator') || $user->can('audit-view'),
    // ... all other permissions
] : [],
```

**Purpose**: 
- Share permission state to frontend
- Provide Administrator bypass
- Cache-safe via role check fallback

---

### 3. Frontend Components

**File**: `resources/js/Pages/AuditLogs/Index.vue`

```vue
<div v-if="!can.audit_view">
    <UnauthorizedAlert ... />
</div>

<template v-else>
    <!-- Content -->
</template>
```

**Purpose**: UI-level permission gate

---

### 4. Controller (Optional)

**File**: `app/Http/Controllers/AuditLogController.php`

```php
public function index()
{
    // Optional: backend validation
    abort_unless(
        auth()->user()->hasRole('Administrator') || 
        auth()->user()->can('audit-view'),
        403
    );
    
    // ...
}
```

**Purpose**: Server-side validation (defense in depth)

---

## 🎭 Role Definitions

### Administrator

**Philosophy**: Full system access

**Implementation**:
```php
// Seeder assigns ALL permissions
$admin->givePermissionTo(Permission::all());

// Middleware bypass
hasRole('Administrator') → TRUE (fast path)
```

**Access**: Everything (no restrictions)

---

### Manager

**Philosophy**: Configurable middle-tier access

**Implementation**:
```php
// Seeder assigns selected permissions
$manager->givePermissionTo([
    'project-list', 'project-create', 'project-edit',
    'task-list', 'task-create', 'task-edit', 'task-complete',
    'audit-view',
]);

// Middleware pure permission check
can('permission-name') → TRUE/FALSE (database)
```

**Access**: Based on assigned permissions

---

### Staff

**Philosophy**: Limited operational access

**Implementation**:
```php
// Seeder assigns minimal permissions
$staff->givePermissionTo([
    'task-list', 'task-edit', 'task-complete',
]);

// Middleware pure permission check
can('permission-name') → TRUE/FALSE (database)
```

**Access**: View & update assigned tasks only

---

## 🔄 Permission Flow Examples

### Example 1: Audit Trail Access

#### Administrator:
```
User clicks "Audit Trail"
    ↓
Frontend checks: can.audit_view
    ↓
Middleware: hasRole('Administrator') → TRUE
    ↓
✅ Page renders
```

#### Manager (with permission):
```
User clicks "Audit Trail"
    ↓
Frontend checks: can.audit_view
    ↓
Middleware: hasRole('Administrator') → FALSE
         can('audit-view') → TRUE (database)
    ↓
✅ Page renders
```

#### Staff (without permission):
```
User clicks "Audit Trail"
    ↓
Frontend checks: can.audit_view
    ↓
Middleware: hasRole('Administrator') → FALSE
         can('audit-view') → FALSE (database)
    ↓
❌ Shows UnauthorizedAlert component
```

---

## 🛠️ Adding New Permission

### Step 1: Add to Seeder

```php
// database/seeders/PermissionSeeder.php
Permission::create(['name' => 'new-feature-access']);

// Assign to Administrator (gets all by default)
$admin->givePermissionTo(Permission::all());

// Optionally assign to Manager
$manager->givePermissionTo(['new-feature-access']);
```

### Step 2: Add to Middleware

```php
// app/Http/Middleware/HandleInertiaRequests.php
'can' => $user ? [
    // ... existing permissions
    'new_feature_access' => $user->hasRole('Administrator') || $user->can('new-feature-access'),
] : [],
```

**Note**: Database uses `kebab-case`, frontend uses `snake_case`

### Step 3: Use in Frontend

```vue
<template>
    <div v-if="can.new_feature_access">
        <!-- Feature content -->
    </div>
</template>
```

### Step 4: Optional Backend Check

```php
// Controller
abort_unless(
    auth()->user()->hasRole('Administrator') || 
    auth()->user()->can('new-feature-access'),
    403
);
```

### Step 5: Run Seeder

```bash
php artisan migrate:fresh --seed
# OR
php artisan db:seed --class=PermissionSeeder
php artisan permission:cache-reset
```

---

## 🔍 Debugging Permission Issues

### Check 1: User Has Role?

```php
$user = User::find(1);
$user->getRoleNames(); // Collection(['Administrator'])
$user->hasRole('Administrator'); // true/false
```

### Check 2: Role Has Permission?

```php
$role = Role::findByName('Administrator');
$role->hasPermissionTo('audit-view'); // true/false
$role->permissions->pluck('name'); // Collection of permission names
```

### Check 3: User Can Permission?

```php
$user = User::find(1);
$user->can('audit-view'); // true/false
$user->getAllPermissions(); // Collection of all permissions
```

### Check 4: Frontend Receives Permission?

```js
// In Vue component
console.log(this.$page.props.can);
// Should show: { audit_view: true, ... }
```

### Check 5: Cache Issue?

```bash
php artisan permission:cache-reset
php artisan optimize:clear
```

---

## ⚠️ Common Pitfalls

### 1. Cache Not Cleared

**Symptom**: Permission changes tidak apply  
**Fix**: 
```bash
php artisan permission:cache-reset
php artisan optimize:clear
```

### 2. Naming Mismatch

**Symptom**: Frontend check always false  
**Problem**: Database `audit-view` vs Frontend `audit_view`  
**Fix**: Middleware converts `audit-view` → `audit_view`

### 3. Session Not Refreshed

**Symptom**: User masih lihat old permissions  
**Fix**: Logout → Login ulang

### 4. Policy Override

**Symptom**: Permission check bypassed  
**Problem**: Policy registered di `AuthServiceProvider`  
**Fix**: Check `AuthServiceProvider::$policies` array

---

## 📈 Performance Considerations

### Role Check vs Permission Check

```php
// Fast (1 query, cached)
$user->hasRole('Administrator')

// Slower (joins multiple tables)
$user->can('audit-view')

// Hybrid (best of both)
$user->hasRole('Administrator') || $user->can('audit-view')
```

**Why Hybrid?**
- Administrator gets fast path (role check)
- Others get flexible path (permission check)
- Administrator never blocked even if cache fails

---

## 🎉 Summary

### Architecture Benefits

✅ **Flexible**: Easy to add/remove permissions  
✅ **Safe**: Administrator can't be locked out  
✅ **Clean**: No hardcoded role checks in business logic  
✅ **Performant**: Role check fast path for admin  
✅ **Maintainable**: Database-driven configuration  

### Best Practices

1. Always use middleware permission sharing
2. Use `hasRole('Administrator')` as safety bypass
3. Use `can('permission-name')` for granular control
4. Clear cache after seeder changes
5. Test with all role types (Admin, Manager, Staff)

---

**Version**: 1.0  
**Last Updated**: 2026-07-14  
**Status**: Production Ready ✅
