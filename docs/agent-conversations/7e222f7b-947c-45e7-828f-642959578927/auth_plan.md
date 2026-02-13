# Authentication UI Implementation Plan

## Overview
Add login/logout functionality to secure the admin panel using Livewire components and Laravel's built-in authentication.

## Components to Create

### 1. Login Page (Livewire Component)
**File**: `app/Livewire/Auth/Login.php`
- Email/password form
- Validation
- Session-based authentication
- Redirect to `/admin` on success

**View**: `resources/views/livewire/auth/login.blade.php`
- Clean, centered login form
- Tailwind CSS styling matching admin panel
- Error display

### 2. Logout Functionality
**Route**: `POST /logout`
- Livewire action in admin layout
- Clear session
- Redirect to login

### 3. Middleware Protection
**Update**: `routes/web.php`
- Protect `/admin` routes with `auth` middleware
- Redirect unauthenticated users to `/login`

### 4. Admin Layout Updates
**File**: `resources/views/components/layouts/admin.blade.php`
- Add logout button in header
- Display authenticated user name
- Wire up Livewire logout action

## Implementation Steps

1. **Create Login Component**
   ```bash
   php artisan make:livewire Auth/Login
   ```

2. **Create Login Route**
   - `GET /login` → Login component
   - `POST /login` → handled by Livewire

3. **Update Web Routes**
   - Add `auth` middleware to admin routes
   - Define login route

4. **Update Admin Layout**
   - Add logout button with Livewire action
   - Show user email/name

5. **Test Flow**
   - Visit `/admin` → redirect to `/login`
   - Login with `admin@eldalil.com` / `password`
   - Redirect to `/admin`
   - Click logout → redirect to `/login`

## Files to Modify

- [NEW] `app/Livewire/Auth/Login.php`
- [NEW] `resources/views/livewire/auth/login.blade.php`
- [MODIFY] `routes/web.php`
- [MODIFY] `resources/views/components/layouts/admin.blade.php`

## Verification

- [ ] Unauthenticated users redirected to login
- [ ] Valid credentials grant access
- [ ] Invalid credentials show errors
- [ ] Logout clears session
- [ ] User name displayed in header
