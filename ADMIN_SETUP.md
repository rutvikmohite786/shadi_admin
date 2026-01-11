# Shadi Admin Panel Setup Guide

## Overview
This is the admin panel for the Shadi matrimony application, built with Laravel 12 and AdminLTE 4.0 theme.

## Features Implemented
- ✅ AdminLTE 4.0 theme integration
- ✅ Admin login page with authentication
- ✅ Dashboard with statistics
- ✅ Spatie Laravel Permission for role management
- ✅ Role-based access control (RBAC)
- ✅ Responsive sidebar with menu items
- ✅ User profile dropdown with logout

## Database Configuration

### Step 1: Configure .env file
Update the `.env` file in `shadi_admin` project to connect to the same database as `shadi` project:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=shadi
DB_USERNAME=root
DB_PASSWORD=your_password
```

### Step 2: Run Migrations in Shadi Project
The permission tables migration has been created in the `shadi` project:

```bash
cd C:\wamp64\www\shadi
php artisan migrate
```

### Step 3: Seed Admin Users and Roles
Run the role permission seeder:

```bash
cd C:\wamp64\www\shadi
php artisan db:seed --class=RolePermissionSeeder
```

This will create:
- **Roles**: super-admin, admin, moderator
- **Permissions**: 20 different permissions for managing the system
- **Super Admin User**: 
  - Email: `superadmin@shadi.com`
  - Password: `password`
- **Admin User**: 
  - Email: `admin@shadi.com`
  - Password: `password`

## Running the Admin Panel

### Start the Server
```bash
cd C:\wamp64\www\shadi_admin
php artisan serve --port=8001
```

### Access the Admin Panel
- URL: `http://127.0.0.1:8001/admin/login`
- Login with super admin credentials above

## Project Structure

```
shadi_admin/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── Auth/
│   │       │   └── AdminLoginController.php
│   │       └── AdminDashboardController.php
│   └── Models/
│       └── User.php (with HasRoles trait)
├── resources/
│   └── views/
│       ├── auth/
│       │   ├── login.blade.php
│       │   └── forgot-password.blade.php
│       ├── layouts/
│       │   ├── admin.blade.php
│       │   └── partials/
│       │       ├── header.blade.php
│       │       ├── sidebar.blade.php
│       │       └── footer.blade.php
│       └── admin/
│           └── dashboard.blade.php
├── public/
│   └── AdminLTE-4.0.0-rc4/  (AdminLTE theme files)
└── routes/
    └── web.php

shadi/ (Main Project)
├── database/
│   ├── migrations/
│   │   └── 2025_01_07_000001_create_permission_tables.php
│   └── seeders/
│       └── RolePermissionSeeder.php
└── app/
    └── Models/
        └── User.php (updated with HasRoles trait)
```

## Available Routes

### Authentication Routes
- `GET /admin/login` - Show login form
- `POST /admin/login` - Process login
- `POST /admin/logout` - Logout
- `GET /admin/password/reset` - Forgot password form

### Admin Routes (Authenticated)
- `GET /admin/dashboard` - Admin dashboard

## Roles & Permissions

### Super Admin
- Has all permissions
- Full access to the system

### Admin
- View, create, edit users
- Verify users
- Approve/reject photos
- View plans, banners, master data
- View reports

### Moderator
- View users
- Approve/reject photos
- View reports

## Permissions List
1. view users
2. create users
3. edit users
4. delete users
5. verify users
6. view photos
7. approve photos
8. reject photos
9. view plans
10. create plans
11. edit plans
12. delete plans
13. view banners
14. create banners
15. edit banners
16. delete banners
17. view master data
18. edit master data
19. view reports
20. manage settings

## Using Permissions in Code

### In Controllers
```php
// Check if user has permission
if (auth()->user()->can('edit users')) {
    // User can edit users
}

// Check if user has role
if (auth()->user()->hasRole('admin')) {
    // User is admin
}
```

### In Blade Templates
```blade
@can('edit users')
    <a href="#">Edit User</a>
@endcan

@role('admin')
    <a href="#">Admin Only Link</a>
@endrole
```

### In Routes
```php
Route::middleware(['auth', 'permission:edit users'])->group(function () {
    Route::put('users/{user}', [UserController::class, 'update']);
});
```

## Next Steps

1. **Configure .env** file with database credentials
2. **Run migrations** in shadi project
3. **Run seeder** to create admin users and roles
4. **Start the server** and test login
5. **Build additional admin features** (user management, photo moderation, etc.)

## Security Notes
- Change default admin passwords in production
- Use strong passwords
- Enable HTTPS in production
- Keep Laravel and packages updated
- Review and adjust permissions as needed

## Support
For issues or questions, refer to:
- [Laravel Documentation](https://laravel.com/docs)
- [Spatie Permission Docs](https://spatie.be/docs/laravel-permission)
- [AdminLTE Documentation](https://adminlte.io/docs)

