# 🔧 AUDIT-VIEW PERMISSION FIX GUIDE

**Status**: 🛠️ TROUBLESHOOTING  
**Issue**: 403 Forbidden saat akses `/audit-logs`  
**Last Updated**: 14 Juli 2026

---

## 🔍 ROOT CAUSE ANALYSIS

Berdasarkan debugging, ditemukan:

### ✅ Database Structure: OK
- Permission `audit-view` EXISTS (ID: 28)
- Role `Administrator` EXISTS (ID: 1)
- Link dalam `role_has_permissions` EXISTS
- Guard name: `web` (consistent)

### ⚠️ Issue Found
- **Admin user**: Email is `admin@taskflow.com` (NOT `admin@taskflow.test`)
- User sudah ter-assign role `Administrator`
- Permission seharusnya sudah available

### 🎯 Likely Problem
1. **Session cache** - User perlu logout/login lagi
2. **Browser cache** - Permission props masih cache lama
3. **Database connection** - Pastikan MySQL/XAMPP running

---

## 🚀 QUICK FIX (5 STEPS)

### Step 1: Pastikan Database Running ✅

```bash
# Start XAMPP MySQL
# Buka XAMPP Control Panel
# Klik "Start" pada MySQL
```

### Step 2: Clear All Caches ✅

```bash
cd "e:\Webserver\xampp\htdocs\Project Management System\taskflow"

# Windows PowerShell
& "e:\Webserver\xampp\htdocs\Project Management System\php85\php.exe" artisan optimize:clear
& "e:\Webserver\xampp\htdocs\Project Management System\php85\php.exe" artisan permission:cache-reset
```

**Atau gunakan batch file**:
```bash
clear-cache.bat
```

### Step 3: Run Debug Script ✅

```bash
& "e:\Webserver\xampp\htdocs\Project Management System\php85\php.exe" test-permission-debug.php
```

**Expected Output**:
```
✅ Permission 'audit-view' EXISTS
✅ Role 'Administrator' EXISTS
✅ Has 'audit-view' permission
✅ Admin user found: Administrator
✅ Has 'Administrator' role
✅ Has 'audit-view' permission (via role)
✅ $admin->can('audit-view'): TRUE

✅ SUCCESS! Admin user CAN access audit-view
```

### Step 4: Browser Actions ✅

1. **Clear browser cache & cookies**
   - Chrome: `Ctrl+Shift+Delete`
   - Pilih "Cookies" dan "Cached images"
   - Time range: "All time"
   - Clear data

2. **Logout dari aplikasi**
   - Buka aplikasi
   - Klik logout

3. **Close semua browser tab/window**

4. **Buka browser baru**

### Step 5: Login & Test ✅

```
URL: http://localhost:8000/login
Email: admin@taskflow.com
Password: password
```

**Test Access**:
1. Setelah login, lihat Sidebar
2. Menu "Reports" harus visible
3. Sub-menu "Audit Trail" harus visible (tidak ada lock icon)
4. Klik "Audit Trail"
5. Expected: Halaman Audit Logs terbuka tanpa error 403

---

## 🔧 DETAILED TROUBLESHOOTING

### Problem 1: Permission tidak dikenali setelah login

**Symptoms**:
- Login berhasil
- Dashboard terbuka
- Menu Audit Trail tidak muncul atau locked

**Solution**:
```bash
# 1. Clear permission cache
php artisan permission:cache-reset

# 2. Re-seed permissions (jika perlu)
php artisan db:seed --class=PermissionSeeder

# 3. Verify user has role
php artisan tinker
$user = App\Models\User::where('email', 'admin@taskflow.com')->first();
$user->getRoleNames(); // Should contain "Administrator"
$user->can('audit-view'); // Should return true
exit
```

### Problem 2: Menu muncul tapi 403 saat diklik

**Root Cause**: Backend authorization gagal

**Check Backend**:
```php
// File: app/Http/Controllers/AuditLogController.php

public function index(Request $request)
{
    // Pastikan menggunakan ini:
    if (!auth()->user()->can('audit-view')) {
        abort(403, 'Anda tidak memiliki izin...');
    }
    
    // JANGAN menggunakan hasRole('Administrator')
}
```

**Solution**:
```bash
# Check file sudah benar
cat app/Http/Controllers/AuditLogController.php | Select-String "can\('audit-view'\)"
```

### Problem 3: Frontend props tidak update

**Root Cause**: Inertia shared data cache

**Check Middleware**:
```php
// File: app/Http/Middleware/HandleInertiaRequests.php

'can' => $user ? [
    'audit_view' => $user->can('audit-view'), // ✅ Correct
    // NOT: 'audit_list' => ...
] : [],
```

**Solution**:
```bash
# 1. Clear views
php artisan view:clear

# 2. Restart dev server
# Kill existing: Ctrl+C
php artisan serve

# 3. Hard refresh browser
# Chrome: Ctrl+Shift+R
```

### Problem 4: Database connection failed

**Symptoms**:
```
SQLSTATE[HY000] [2002] No connection could be made...
```

**Solution**:
1. Buka XAMPP Control Panel
2. Start Apache
3. Start MySQL
4. Verify MySQL running (port 3306)
5. Test connection:
```bash
php artisan migrate:status
```

---

## 📋 VERIFICATION CHECKLIST

Setelah fix, verifikasi semua:

### Database Level ✅
- [ ] `permissions` table has `audit-view` with `guard_name = 'web'`
- [ ] `roles` table has `Administrator` with `guard_name = 'web'`
- [ ] `role_has_permissions` links role (1) to permission (28)
- [ ] `model_has_roles` links user to Administrator role
- [ ] User `admin@taskflow.com` exists and active

### Code Level ✅
- [ ] `User.php` uses `HasRoles` trait
- [ ] `AuditLogController.php` checks `can('audit-view')`
- [ ] `HandleInertiaRequests.php` shares `audit_view` flag
- [ ] `Sidebar.vue` checks `can.audit_view`
- [ ] No hardcode role check `hasRole('Administrator')`

### Runtime Level ✅
- [ ] Permission cache cleared
- [ ] Application cache cleared
- [ ] Config cache cleared
- [ ] View cache cleared
- [ ] Browser cache cleared
- [ ] User logged out & logged in again

### Functional Test ✅
- [ ] Login as `admin@taskflow.com`
- [ ] Dashboard loads successfully
- [ ] Sidebar shows "Reports" menu
- [ ] "Audit Trail" sub-menu visible (no lock)
- [ ] Click "Audit Trail" → Page loads (no 403)
- [ ] Audit logs table displayed
- [ ] No JavaScript errors in console

---

## 🧪 TESTING SCRIPT RESULTS

### Expected: All Green ✅

```
📋 TEST 1: Check Permission Existence
✅ Permission 'audit-view' EXISTS
   ID: 28
   Name: audit-view
   Guard: web

📋 TEST 2: Check Administrator Role
✅ Role 'Administrator' EXISTS
   ID: 1
   Name: Administrator
   Guard: web
   Total Permissions: 27
   ✅ Has 'audit-view' permission

📋 TEST 3: Check role_has_permissions Table
✅ Link EXISTS in role_has_permissions
   Role ID: 1
   Permission ID: 28

📋 TEST 4: Check Admin User Permissions
✅ Admin user found: Administrator
   Email: admin@taskflow.com
   ID: 1
   Roles: Administrator
   ✅ Has 'Administrator' role
   ✅ Link EXISTS in model_has_roles
   Total Permissions: 27
   ✅ Has 'audit-view' permission (via role)
   $admin->can('audit-view'): ✅ TRUE

📋 TEST 5: Check Guard Name Consistency
✅ All permissions use 'web' guard
✅ All roles use 'web' guard

✅ SUCCESS! Admin user CAN access audit-view
```

---

## 🎯 CREDENTIALS REFERENCE

### Administrator
```
Email: admin@taskflow.com
Password: password
Expected: Full access including Audit Trail
```

### Manager
```
Email: manager@taskflow.com
Password: password
Expected: Can access Audit Trail (has audit-view permission)
```

### Staff
```
Email: staff@taskflow.com
Password: password
Expected: Cannot access Audit Trail (no audit-view permission)
```

---

## 🔍 MANUAL DATABASE CHECK

Jika masih bermasalah, check database manual:

```sql
-- 1. Check permission exists
SELECT * FROM permissions WHERE name = 'audit-view';
-- Expected: 1 row, guard_name = 'web'

-- 2. Check role exists
SELECT * FROM roles WHERE name = 'Administrator';
-- Expected: 1 row, guard_name = 'web'

-- 3. Check role has permission
SELECT * FROM role_has_permissions 
WHERE role_id = (SELECT id FROM roles WHERE name = 'Administrator')
AND permission_id = (SELECT id FROM permissions WHERE name = 'audit-view');
-- Expected: 1 row

-- 4. Check user has role
SELECT u.email, r.name as role_name
FROM users u
JOIN model_has_roles mhr ON u.id = mhr.model_id
JOIN roles r ON mhr.role_id = r.id
WHERE u.email = 'admin@taskflow.com';
-- Expected: admin@taskflow.com | Administrator

-- 5. Check all user permissions (via role)
SELECT p.name
FROM users u
JOIN model_has_roles mhr ON u.id = mhr.model_id
JOIN role_has_permissions rhp ON mhr.role_id = rhp.role_id
JOIN permissions p ON rhp.permission_id = p.id
WHERE u.email = 'admin@taskflow.com';
-- Expected: Should include 'audit-view'
```

---

## 🚨 LAST RESORT: Full Reset

Jika semua cara di atas gagal:

```bash
# ⚠️ WARNING: This will reset ALL permissions

# 1. Backup database first!
mysqldump -u root taskflow_db > backup_before_reset.sql

# 2. Clear permission cache
php artisan permission:cache-reset

# 3. Re-seed roles
php artisan db:seed --class=RoleSeeder

# 4. Re-seed permissions
php artisan db:seed --class=PermissionSeeder

# 5. Re-assign admin
php artisan tinker
$admin = App\Models\User::where('email', 'admin@taskflow.com')->first();
$admin->syncRoles(['Administrator']);
exit

# 6. Clear all caches
php artisan optimize:clear

# 7. Restart server
php artisan serve
```

---

## 📚 REFERENCE FILES

**Backend Authorization**:
- `app/Http/Controllers/AuditLogController.php`
- `app/Http/Controllers/ExcelJobController.php`

**Middleware**:
- `app/Http/Middleware/HandleInertiaRequests.php`

**Frontend**:
- `resources/js/Components/Sidebar.vue`
- `resources/js/Pages/AuditLogs/Index.vue`

**Seeders**:
- `database/seeders/PermissionSeeder.php`
- `database/seeders/AdminUserSeeder.php`
- `database/seeders/RoleSeeder.php`

**Models**:
- `app/Models/User.php` (uses HasRoles trait)

---

## ✅ FINAL CHECKLIST

Before reporting issue as unresolved:

- [ ] MySQL/XAMPP is running
- [ ] Database connection successful
- [ ] `test-permission-debug.php` shows all green
- [ ] All caches cleared (Laravel + Browser)
- [ ] Logged out and logged in again
- [ ] Hard refresh browser (Ctrl+Shift+R)
- [ ] No JavaScript console errors
- [ ] Tried different browser
- [ ] Checked Network tab for 403 response

---

## 🎉 SUCCESS INDICATORS

You'll know it's fixed when:

1. ✅ Login as `admin@taskflow.com` successful
2. ✅ Sidebar shows "Reports" menu
3. ✅ "Audit Trail" visible without lock icon
4. ✅ Click "Audit Trail" → Page loads immediately
5. ✅ Audit logs table displayed with data
6. ✅ No 403 error
7. ✅ No console errors

---

## 📞 SUPPORT

Jika masih gagal setelah semua steps:

1. Run `test-permission-debug.php` dan screenshot output
2. Check browser console (F12) dan screenshot errors
3. Check Laravel logs: `storage/logs/laravel.log`
4. Provide:
   - PHP version
   - Laravel version
   - Browser & version
   - Complete error message
   - Steps already tried

---

**Created**: 14 Juli 2026  
**Version**: 1.0  
**Status**: 🛠️ TROUBLESHOOTING GUIDE

**Remember**: 
- ✅ Email is `admin@taskflow.com` (NOT .test)
- ✅ Password is `password`
- ✅ Always logout/login after permission changes
- ✅ Clear browser cache completely
- ✅ Database must be running

**🔧 Follow the steps carefully and it will work! 🔧**
