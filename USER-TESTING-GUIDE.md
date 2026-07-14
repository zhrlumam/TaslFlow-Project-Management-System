# 🧪 User Testing Guide - TaskFlow Project

## 📋 Overview

Panduan lengkap untuk melakukan User Acceptance Testing (UAT) terhadap semua fitur yang telah diperbaiki.

---

## 🎯 Testing Scope

Dokumen ini mencakup testing untuk:
1. ✅ Auditable Trait Fix (Array to String Conversion)
2. ✅ Profile Page Consistency
3. ✅ Permission-Based UI System
4. ✅ Dropdown Profile Functionality

---

## 👥 Test Accounts

Gunakan akun berikut untuk testing berbagai role:

### Administrator Account
```
Email: admin@taskflow.com
Password: Password123!
```
**Expected Permissions**: Full access (Create, Read, Update, Delete)

### Manager Account
```
Email: manager@taskflow.com
Password: Password123!
```
**Expected Permissions**: Create, Edit own resources, View all

### Staff Account
```
Email: staff@taskflow.com
Password: Password123!
```
**Expected Permissions**: View only, Complete assigned tasks

---

## 🔍 Test Scenarios

### Test #1: Auditable Trait Fix

**Objective**: Verify bahwa edit Category/Project dengan array/JSON fields tidak error lagi

**Prerequisites**: Login sebagai Administrator

**Steps**:
1. Navigate ke **Categories** page
2. Click tombol **Edit** pada category yang memiliki icon
3. Ubah **Icon** dari dropdown (misal: dari "bi-folder" ke "bi-briefcase")
4. Click **Update Category**
5. Verify tidak ada error "Array to string conversion"
6. Navigate ke **Audit Logs** page
7. Find audit log untuk category tersebut
8. Click **View Changes**
9. Verify `old_values` dan `new_values` ditampilkan dengan benar

**Expected Results**:
- ✅ Category updated successfully
- ✅ No "Array to string conversion" error
- ✅ Flash message: "Category updated successfully"
- ✅ Audit log created with proper JSON format
- ✅ Old and new values visible in audit detail

**Screenshot**: Capture audit log detail modal

---

### Test #2: Profile Page Consistency

**Objective**: Verify profile page memiliki layout yang konsisten dengan Dashboard

**Prerequisites**: Login dengan account apapun

**Steps**:
1. Click **Profile** dropdown di navbar (pojok kanan atas)
2. Select **Profile**
3. Verify layout memiliki:
   - Stat cards di atas (Name, Email, Active Roles)
   - Sidebar kiri dengan account details
   - Main content cards (Profile Info, Security, Danger Zone)
4. Test **responsive design**:
   - Resize browser ke mobile size
   - Verify cards stack vertically
   - Verify stat cards display properly
5. Test **Profile Update**:
   - Change name
   - Click **Save**
   - Verify success message
6. Test **Password Change**:
   - Enter current password
   - Enter new password
   - Confirm new password
   - Click **Update Password**
   - Verify success message

**Expected Results**:
- ✅ Stat-card layout sama dengan Dashboard
- ✅ Grid-based responsive design
- ✅ Cards dengan border radius dan shadow
- ✅ Mobile responsive (stacks vertically)
- ✅ Profile update works
- ✅ Password change works
- ✅ Bootstrap 5 styling consistent

**Screenshot**: 
- Desktop view
- Mobile view
- After profile update

---

### Test #3: Permission System - Administrator

**Objective**: Verify Administrator memiliki full access

**Prerequisites**: Login sebagai Administrator

**Steps**:
1. **Categories Page**:
   - Verify button **Add Category** visible
   - Verify button **Edit** visible di setiap row
   - Verify button **Delete** visible di setiap row
   - Verify button **Trash** visible
   - Verify **NO warning banner** displayed
   
2. **Projects Page**:
   - Verify button **Add Project** visible
   - Verify button **Edit** visible
   - Verify button **Delete** visible
   - Verify button **Trash** visible
   - Verify **NO warning banner** displayed

3. **Tasks Page**:
   - Verify button **Add Task** visible
   - Verify button **Edit** visible
   - Verify button **Delete** visible
   - Verify **NO warning banner** displayed

4. **Users Page**:
   - Verify button **Add User** visible
   - Verify button **Edit** visible
   - Verify button **Delete** visible
   - Verify **NO warning banner** displayed

**Expected Results**:
- ✅ All Create/Edit/Delete buttons visible
- ✅ No lock icons
- ✅ No warning banners
- ✅ Full CRUD operations work
- ✅ Trash access available

---

### Test #4: Permission System - Manager

**Objective**: Verify Manager memiliki limited access dengan warning

**Prerequisites**: Login sebagai Manager

**Steps**:
1. **Categories Page**:
   - Verify button **Add Category** visible
   - Verify button **Edit** visible
   - Verify button **Delete** visible
   - Verify **warning banner** displayed:
     > ⚠️ **Akses Dibatasi**: Anda hanya dapat mengelola resources yang Anda buat.

2. **Projects Page**:
   - Verify button **Add Project** visible
   - Verify can edit **own projects only**
   - Try edit project created by Admin → expect 403 error

3. **Tasks Page**:
   - Verify button **Add Task** visible
   - Verify can assign tasks
   - Verify can edit own tasks only

4. **Users Page**:
   - Verify **NO Add User** button
   - Verify lock icons on Edit/Delete
   - Verify warning banner displayed

**Expected Results**:
- ✅ Create button visible for Categories/Projects/Tasks
- ✅ Warning banner displayed
- ✅ Can manage own resources only
- ✅ 403 error when accessing unauthorized resources
- ✅ Lock icons on restricted actions

**Screenshot**: Warning banner display

---

### Test #5: Permission System - Staff

**Objective**: Verify Staff hanya memiliki view-only access

**Prerequisites**: Login sebagai Staff

**Steps**:
1. **Categories Page**:
   - Verify **NO Add Category** button
   - Verify **lock icons** on Edit/Delete
   - Verify **warning banner** displayed:
     > ⚠️ **Akses Dibatasi**: Anda hanya dapat melihat daftar. Aksi Tambah, Edit, dan Hapus tidak tersedia.

2. **Projects Page**:
   - Verify **NO Add Project** button
   - Verify **lock icons** on Edit/Delete
   - Verify **warning banner** displayed

3. **Tasks Page**:
   - Verify **NO Add Task** button
   - Verify can see assigned tasks
   - Verify can **Complete** assigned tasks
   - Verify **lock icons** on Edit/Delete for non-assigned tasks

4. **Users Page**:
   - Verify **NO Add User** button
   - Verify **lock icons** on Edit/Delete
   - Verify **warning banner** displayed

5. **Try Unauthorized Access**:
   - Manually navigate to `/categories/create`
   - Expect: 403 Forbidden page with message

**Expected Results**:
- ✅ NO Create/Edit/Delete buttons
- ✅ Lock icons displayed
- ✅ Warning banner on all index pages
- ✅ Can view lists
- ✅ Can complete assigned tasks only
- ✅ 403 page on unauthorized access
- ✅ Graceful degradation (no broken UI)

**Screenshot**: 
- Lock icons display
- Warning banner
- 403 error page

---

### Test #6: Dropdown Profile Functionality

**Objective**: Verify dropdown profile working correctly

**Prerequisites**: Login dengan account apapun

**Steps**:
1. **Open Dropdown**:
   - Click profile button di navbar (pojok kanan atas)
   - Verify dropdown **opens** dengan smooth animation
   - Verify dropdown positioned correctly (below button)

2. **Dropdown Content**:
   - Verify menu items visible:
     - Profile (with user icon)
     - Logout (with logout icon)
   - Verify hover effect on menu items

3. **Click Outside to Close**:
   - Click anywhere outside dropdown
   - Verify dropdown **closes** dengan smooth animation

4. **Click Profile Link**:
   - Open dropdown again
   - Click **Profile**
   - Verify redirects to Profile page

5. **Click Logout**:
   - Open dropdown again
   - Click **Logout**
   - Verify:
     - POST request sent to `/logout`
     - Session cleared
     - Redirected to Landing page
     - Cannot access Dashboard without login

6. **Mobile Responsive**:
   - Resize browser to mobile size
   - Test dropdown functionality
   - Verify dropdown positioned correctly
   - Verify smooth animation

**Expected Results**:
- ✅ Dropdown opens on click
- ✅ Smooth CSS animation (fade in + slide down)
- ✅ Closes when clicking outside
- ✅ Profile link works
- ✅ Logout works (POST request)
- ✅ Session cleared after logout
- ✅ Mobile responsive
- ✅ No Bootstrap JS dependencies
- ✅ Pure Vue solution

**Screenshot**:
- Dropdown opened
- Mobile view
- Network tab showing POST /logout

---

## 🐛 Bug Reporting Template

Jika menemukan bug, gunakan template berikut:

```
### Bug Title
[Concise description of the bug]

### Environment
- Browser: [Chrome/Firefox/Safari/Edge]
- Version: [Browser version]
- OS: [Windows/Mac/Linux]
- Screen Size: [Desktop/Tablet/Mobile]

### User Account
- Role: [Administrator/Manager/Staff]
- Email: [account email]

### Steps to Reproduce
1. [Step 1]
2. [Step 2]
3. [Step 3]

### Expected Behavior
[What should happen]

### Actual Behavior
[What actually happened]

### Screenshots
[Attach screenshots if applicable]

### Console Errors
[Copy any errors from browser console]

### Network Errors
[Check Network tab for failed requests]

### Severity
- [ ] Critical (system unusable)
- [ ] High (major feature broken)
- [ ] Medium (minor feature issue)
- [ ] Low (cosmetic issue)
```

---

## ✅ Overall Checklist

### Auditable Trait
- [ ] Category edit works without error
- [ ] Project edit works without error
- [ ] Audit logs created successfully
- [ ] Old/new values displayed correctly
- [ ] JSON fields handled properly

### Profile Page
- [ ] Stat cards display correctly
- [ ] Layout consistent with Dashboard
- [ ] Responsive on mobile
- [ ] Profile update works
- [ ] Password change works
- [ ] Account deletion works

### Permission System
- [ ] Administrator: full access verified
- [ ] Manager: limited access verified
- [ ] Staff: view-only access verified
- [ ] Warning banners display correctly
- [ ] Lock icons display correctly
- [ ] 403 page works
- [ ] Unauthorized access blocked

### Dropdown Profile
- [ ] Opens on click
- [ ] Smooth animation
- [ ] Closes on outside click
- [ ] Profile link works
- [ ] Logout works
- [ ] Session cleared
- [ ] Mobile responsive

### General
- [ ] No console errors
- [ ] No network errors
- [ ] All pages load properly
- [ ] Flash messages display
- [ ] Forms validate correctly
- [ ] Redirects work properly

---

## 📊 Test Results Summary

### Pass Criteria:
- All critical features working: ✅
- No blocker bugs: ✅
- UI consistent across pages: ✅
- Permission system enforced: ✅
- Mobile responsive: ✅

### Sign-off:

**Tested by**: ____________________  
**Date**: ____________________  
**Status**: [ ] Approved  [ ] Rejected  
**Notes**:

---

## 🚀 Post-Testing Actions

### If All Tests Pass:
1. Update status to "Ready for Production"
2. Schedule production deployment
3. Prepare rollback plan
4. Notify stakeholders

### If Issues Found:
1. Document all bugs using template
2. Prioritize by severity
3. Assign to development team
4. Re-test after fixes
5. Repeat UAT cycle

---

## 📞 Support Contact

**Development Team**: [Email/Slack channel]  
**Project Manager**: [Name/Contact]  
**Emergency Contact**: [Phone number]

---

**Last Updated**: July 14, 2026  
**Version**: 1.0.0  
**Status**: Ready for UAT  

---

*Generated by TaskFlow Development Team*
