# User Management System - Setup Guide

## What Has Been Created

✅ **Yajra DataTables Package** - Installed successfully
✅ **Database Migration** - `2026_01_08_174432_add_additional_fields_to_users_table.php`
✅ **User Model** - Updated with new fields (phone, avatar, address, date_of_birth, is_active, is_verified)
✅ **UserController** - Complete with all CRUD operations
✅ **Views** - Index view with DataTable and Edit view for user management
✅ **Routes** - All necessary routes added to web.php
✅ **Sidebar** - Updated with Users menu link
✅ **Uploads Directory** - Created for avatar storage

## New Database Fields Added to Users Table

- `phone` - nullable string
- `avatar` - nullable string (file path)
- `address` - nullable text
- `date_of_birth` - nullable date
- `is_active` - boolean (default: true)
- `is_verified` - boolean (default: false)

## Features Implemented

### 1. User List (DataTable)
- **URL**: `/admin/users`
- Server-side pagination
- Searchable columns (name, email, phone)
- Sortable columns
- Real-time status badges (Active/Inactive, Verified/Not Verified)
- Action buttons (Edit, Toggle Active, Verify)

### 2. User Edit
- **URL**: `/admin/users/{id}/edit`
- Edit user information (name, email, phone, address, date of birth)
- Upload/change user avatar with preview
- Update password (optional)
- Status display (Active/Inactive, Verified/Not Verified)

### 3. Toggle Active Status
- **URL**: `/admin/users/{id}/toggle-active`
- AJAX-based status toggle
- Activates or deactivates users
- SweetAlert confirmation dialog

### 4. Verify User
- **URL**: `/admin/users/{id}/verify`
- AJAX-based verification
- Marks users as verified
- SweetAlert confirmation dialog

## Setup Instructions

### Step 1: Start MySQL Server (WAMP)

1. Open WAMP Control Panel
2. Make sure MySQL service is running (should be green)
3. If not running, click "Start All Services"

### Step 2: Run Migration

Open terminal in the project directory and run:

```bash
cd C:\wamp64\www\shadi_admin
php artisan migrate
```

This will add the new fields to your users table.

### Step 3: (Optional) Create Test Users

If you don't have users in your database, you can create a test user using tinker:

```bash
php artisan tinker
```

Then run:

```php
User::create([
    'name' => 'Test User',
    'email' => 'test@example.com',
    'password' => bcrypt('password123'),
    'phone' => '1234567890',
    'is_active' => true,
    'is_verified' => false
]);
```

Type `exit` to leave tinker.

### Step 4: Access the User Management

1. Start your Laravel server (if not already running):
   ```bash
   php artisan serve
   ```

2. Login to admin panel: `http://localhost:8000/admin/login`

3. Navigate to Users section from the sidebar

## Routes Overview

| Method | URL | Controller Method | Description |
|--------|-----|-------------------|-------------|
| GET | `/admin/users` | `index` | Display users list with DataTable |
| GET | `/admin/users/{id}/edit` | `edit` | Show edit form for specific user |
| PUT | `/admin/users/{id}` | `update` | Update user information |
| POST | `/admin/users/{id}/toggle-active` | `toggleActive` | Toggle user active/inactive status |
| POST | `/admin/users/{id}/verify` | `verify` | Verify user account |

## File Structure

```
app/
├── Http/
│   └── Controllers/
│       └── UserController.php
├── Models/
│   └── User.php (Updated)

database/
└── migrations/
    └── 2026_01_08_174432_add_additional_fields_to_users_table.php

resources/
└── views/
    └── admin/
        └── users/
            ├── index.blade.php
            └── edit.blade.php

public/
└── uploads/
    └── avatars/ (for user avatars)

routes/
└── web.php (Updated)
```

## Technologies Used

- **Backend**: Laravel 12
- **Frontend**: AdminLTE 4.0, Bootstrap 5
- **DataTables**: Yajra Laravel DataTables v12.6
- **Icons**: Bootstrap Icons, Font Awesome 6
- **Alerts**: SweetAlert2
- **JavaScript**: jQuery

## DataTable Features

- ✅ Server-side processing
- ✅ Pagination (10 records per page)
- ✅ Sorting on columns
- ✅ Global search
- ✅ Loading spinner
- ✅ Responsive design
- ✅ Auto-refresh after actions

## Security Features

- CSRF protection on all forms and AJAX requests
- Form validation on user update
- Password hashing
- File upload validation (images only, max 2MB)
- Authentication middleware on all routes

## Avatar Upload

- Supported formats: JPEG, PNG, JPG, GIF
- Maximum size: 2MB
- Storage location: `public/uploads/avatars/`
- Preview before upload
- Old avatar automatically deleted on update

## Troubleshooting

### Issue: "No connection could be made"

**Solution**: Make sure your WAMP MySQL service is running. Check your `.env` file for correct database credentials.

### Issue: "Target class [UserController] does not exist"

**Solution**: Run `composer dump-autoload` to refresh the autoloader.

### Issue: DataTable not loading

**Solution**: 
1. Check browser console for JavaScript errors
2. Verify jQuery is loaded before DataTables
3. Check if the AJAX URL is correct
4. Ensure CSRF token is included in AJAX requests

### Issue: Avatar upload not working

**Solution**: 
1. Check if `public/uploads/avatars/` directory exists and is writable
2. Verify `php.ini` settings: `upload_max_filesize` and `post_max_size`
3. Check file permissions on Windows

## Next Steps

After completing the setup:

1. ✅ Run the migration
2. ✅ Create test users (if needed)
3. ✅ Access the users management page
4. ✅ Test all features (edit, toggle active, verify)
5. ✅ Customize the DataTable columns as needed
6. ✅ Add additional validation rules if required

## Need Help?

If you encounter any issues:
1. Check the Laravel logs: `storage/logs/laravel.log`
2. Enable debug mode in `.env`: `APP_DEBUG=true`
3. Clear cache: `php artisan cache:clear` and `php artisan config:clear`

---

**Created**: January 8, 2026
**Laravel Version**: 12.0
**AdminLTE Version**: 4.0-rc4




