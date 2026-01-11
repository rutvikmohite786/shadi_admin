# Shadi Admin Panel - Quick Start Guide

## ✅ Setup Complete!

Your admin panel is ready to use with **3 roles**: Super Admin, Admin, and User.

---

## 🎯 Created Roles & Permissions

### 1. **Super Admin** (Full Access)
- Has ALL 20 permissions
- Complete control over the system

### 2. **Admin** (Most Access)
Permissions:
- ✅ View, Create, Edit, Verify Users
- ✅ Approve/Reject Photos
- ✅ Manage Plans (view, create, edit)
- ✅ Manage Banners (view, create, edit)
- ✅ View & Edit Master Data
- ✅ View Reports
- ❌ Cannot delete users, plans, banners
- ❌ Cannot manage settings

### 3. **User** (Regular App User)
- No admin panel permissions
- Regular matrimony app user role
- Can only access user-facing features

---

## 👥 Test Accounts Created

### Super Admin
- **Email:** `superadmin@shadi.com`
- **Password:** `password`
- **Access:** Full admin panel access

### Admin
- **Email:** `admin@shadi.com`
- **Password:** `password`
- **Access:** Most admin features

### Regular User
- **Email:** `user@shadi.com`
- **Password:** `password`
- **Access:** Matrimony app only (no admin panel)

---

## 🚀 How to Start

### 1. Start Admin Panel Server
```bash
cd C:\wamp64\www\shadi_admin
php artisan serve --port=8001
```

### 2. Access Admin Panel
Open browser: **http://127.0.0.1:8001/admin/login**

### 3. Login
Use any of the test accounts above

---

## 📋 Available Permissions

1. **User Management**
   - view users
   - create users
   - edit users
   - delete users
   - verify users

2. **Photo Management**
   - view photos
   - approve photos
   - reject photos

3. **Subscription Plans**
   - view plans
   - create plans
   - edit plans
   - delete plans

4. **Banners**
   - view banners
   - create banners
   - edit banners
   - delete banners

5. **Master Data**
   - view master data
   - edit master data

6. **Reports & Settings**
   - view reports
   - manage settings

---

## 🛠️ Using Roles & Permissions

### In Controllers
```php
// Check permission
if (auth()->user()->can('edit users')) {
    // User can edit users
}

// Check role
if (auth()->user()->hasRole('super-admin')) {
    // User is super admin
}

// Check any role
if (auth()->user()->hasAnyRole(['admin', 'super-admin'])) {
    // User is admin or super admin
}
```

### In Blade Views
```blade
@can('edit users')
    <button>Edit User</button>
@endcan

@role('super-admin')
    <a href="#">Super Admin Only</a>
@endrole

@hasanyrole('admin|super-admin')
    <a href="#">Admin Features</a>
@endhasanyrole
```

### In Routes
```php
// Single permission
Route::middleware(['auth', 'permission:edit users'])->group(function () {
    // Routes
});

// Multiple permissions (all required)
Route::middleware(['auth', 'permission:edit users,delete users'])->group(function () {
    // Routes
});

// Role based
Route::middleware(['auth', 'role:super-admin'])->group(function () {
    // Routes
});
```

---

## 🔐 Assigning Roles to Users

### Via Code
```php
use App\Models\User;

$user = User::find(1);
$user->assignRole('admin');

// Or multiple roles
$user->assignRole(['admin', 'editor']);

// Remove role
$user->removeRole('admin');

// Sync roles (remove all and add these)
$user->syncRoles(['admin']);
```

### Via Tinker
```bash
php artisan tinker
```
```php
$user = User::where('email', 'someone@example.com')->first();
$user->assignRole('admin');
```

---

## 📌 Important Notes

1. **Super Admin** has all permissions automatically
2. **Admin** can manage most things but cannot delete critical data
3. **User** role is for regular matrimony app users (no admin access)
4. Admin login checks if user has 'admin' or 'super-admin' role
5. Regular users cannot access admin panel

---

## 🔄 Seeding Data

If you need to re-run the seeder:

```bash
# Clear and reseed (WARNING: Deletes existing roles/permissions)
cd C:\wamp64\www\shadi
php artisan migrate:fresh --seed
php artisan db:seed --class=RolePermissionSeeder

# Or just add new data
php artisan db:seed --class=RolePermissionSeeder
```

---

## 📞 Login Flow

1. User goes to `/admin/login`
2. Enters email & password
3. System checks credentials
4. **If user has 'admin' or 'super-admin' role** → Redirects to dashboard
5. **If user has only 'user' role** → Shows error "You do not have admin access"
6. Dashboard shows statistics and menu based on permissions

---

## 🎨 Admin Panel Features

- ✅ Beautiful AdminLTE 4.0 design
- ✅ Responsive sidebar
- ✅ Role-based menu items
- ✅ User statistics dashboard
- ✅ Secure authentication
- ✅ Remember me functionality
- ✅ Password reset (forgot password)
- ✅ User profile dropdown
- ✅ Logout functionality

---

## 🚧 Next Steps

1. Build user management pages
2. Create photo moderation interface
3. Add subscription plan management
4. Implement banner management
5. Create master data CRUD pages
6. Add reports section
7. Build settings page

---

## 🔒 Production Checklist

Before deploying to production:

- [ ] Change all default passwords
- [ ] Use strong passwords (16+ characters)
- [ ] Enable HTTPS
- [ ] Set up proper database backups
- [ ] Configure proper email settings
- [ ] Review and adjust permissions
- [ ] Remove or secure test accounts
- [ ] Set up proper logging
- [ ] Configure rate limiting
- [ ] Enable CSRF protection (already enabled)

---

**Your admin panel is ready! Start building amazing features! 🚀**

