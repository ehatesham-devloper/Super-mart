# Role-Based Access Control (RBAC) Testing Guide

## 🎯 Implementation Summary

Your Laravel application now has **complete role-based access control** with three layers of protection:

### 1. **Middleware Protection**
- `IsAdmin` - Only allows users with role = 'admin'
- `IsUser` - Only allows users with role = 'user'
- `NoCache` - Prevents browser caching to stop back button bypasses

### 2. **Route Protection**
- `/` (home) - Requires `['auth', 'verified', 'user']`
- `/dashboard` - Requires `['auth', 'verified', 'admin']`
- `/login` - Smart redirect if already logged in

### 3. **Smart Redirects**
- After registration: users → home, admins → dashboard
- After login: users → home, admins → dashboard
- Unauthenticated access → login page
- Cross-role access → automatic redirect to appropriate area

---

## 📋 Testing Checklist

### ✅ Test 1: Registration & Default Role

**Steps:**
1. Go to `http://localhost:8000/register`
2. Fill in the registration form:
   - Name: `John User`
   - Email: `user@test.com`
   - Password: `password123`
   - Confirm Password: `password123`
3. Click Register

**Expected Result:**
- ✅ User created with `role = 'user'` (default)
- ✅ Automatically logged in
- ✅ Redirected to `/` (home page)
- ✅ Can see home page content

---

### ✅ Test 2: User Cannot Access Admin Dashboard

**Steps:**
1. Log in as the user from Test 1
2. Manually navigate to `http://localhost:8000/dashboard`

**Expected Result:**
- ✅ **NOT** shown dashboard
- ✅ **AUTOMATICALLY REDIRECTED** to `/` (home page)
- ✅ IsUser middleware blocks admin-role access

---

### ✅ Test 3: Admin Cannot Access User Home Page

**Steps (require database access):**
1. In database, manually change user's role to `'admin'`
   - Or use: `UPDATE users SET role = 'admin' WHERE email = 'admin@test.com';`
2. Logout and login as that admin user
3. After login, you should be on `/dashboard`
4. Manually navigate to `http://localhost:8000/`

**Expected Result:**
- ✅ **NOT** shown home page
- ✅ **AUTOMATICALLY REDIRECTED** to `/dashboard`
- ✅ IsAdmin middleware blocks regular-role access

---

### ✅ Test 4: Browser Back Button (Cache Prevention)

**Steps:**
1. Log in as any user
2. Check browser Developer Tools (F12 → Network tab)
3. Note the response headers include cache-control headers
4. Logout
5. Click browser **Back Button**

**Expected Result:**
- ✅ **NOT** returned to authenticated page with cached content
- ✅ Forced to re-authenticate or see login page
- ✅ NoCache middleware sets proper headers:
  - `Cache-Control: no-cache, no-store, must-revalidate`
  - `Pragma: no-cache`
  - `Expires: 0`

---

### ✅ Test 5: Login Page Auto-Redirect

**Steps:**
1. Log in as a regular user (role = 'user')
2. While still logged in, navigate to `http://localhost:8000/login`

**Expected Result:**
- ✅ **NOT** shown login page
- ✅ **AUTOMATICALLY REDIRECTED** to `/` (home)
- ✅ Smart middleware prevents re-login

**Then:**
1. Logout
2. Log in as admin (role = 'admin')
3. While still logged in, navigate to `http://localhost:8000/login`

**Expected Result:**
- ✅ **NOT** shown login page
- ✅ **AUTOMATICALLY REDIRECTED** to `/dashboard`
- ✅ Smart middleware respects admin role

---

### ✅ Test 6: Session Invalidation on Logout

**Steps:**
1. Log in as any user
2. Click **Logout**
3. Notice the session cookie is deleted
4. Try to manually access `/dashboard` or `/`

**Expected Result:**
- ✅ Redirected to `/login`
- ✅ Session completely invalidated
- ✅ Cannot access protected routes

---

### ✅ Test 7: Profile Routes (Both Roles Can Access)

**Steps (as regular user):**
1. Log in with role = 'user'
2. Navigate to `http://localhost:8000/profile`

**Expected Result:**
- ✅ Can access and edit profile
- ✅ No redirection

**Steps (as admin):**
1. Log in with role = 'admin'
2. Navigate to `http://localhost:8000/profile`

**Expected Result:**
- ✅ Can access and edit profile
- ✅ No redirection
- ✅ Profile routes allow both roles

---

## 🔧 Quick Database Setup for Admin Testing

If you need to create an admin user for testing:

### Option 1: Using Tinker (Interactive)
```bash
php artisan tinker

# Create admin user
User::create([
    'name' => 'Admin User',
    'email' => 'admin@test.com',
    'password' => Hash::make('password123'),
    'role' => 'admin'
]);

exit
```

### Option 2: Direct Database Query
```sql
INSERT INTO users (name, email, password, role, created_at, updated_at) 
VALUES (
    'Admin User',
    'admin@test.com',
    '$2y$12$...(hashed password)',
    'admin',
    NOW(),
    NOW()
);
```

---

## 🛡️ Security Features Implemented

| Feature | Location | Purpose |
|---------|----------|---------|
| **IsAdmin Middleware** | `app/Http/Middleware/IsAdmin.php` | Protects admin routes |
| **IsUser Middleware** | `app/Http/Middleware/IsUser.php` | Protects user routes |
| **NoCache Middleware** | `app/Http/Middleware/NoCache.php` | Prevents back button bypass |
| **Role-Based Redirect** | `bootstrap/app.php` | Middleware registration |
| **Smart Login** | `routes/web.php` | Auto-redirect if logged in |
| **Registration Default** | `RegisteredUserController` | New users get 'user' role |
| **Login Redirect** | `AuthenticatedSessionController` | Redirects based on role |

---

## 📊 Access Control Matrix

| Route | Anonymous | User | Admin | Result |
|-------|-----------|------|-------|--------|
| `/login` | ✅ View | ❌ Redirect Home | ❌ Redirect Dashboard | Smart redirect |
| `/register` | ✅ View | ❌ (Breeze auth) | ❌ (Breeze auth) | Open for new users |
| `/` (home) | ❌ Redirect Login | ✅ Allow | ❌ Redirect Dashboard | User only |
| `/dashboard` | ❌ Redirect Login | ❌ Redirect Home | ✅ Allow | Admin only |
| `/profile` | ❌ Redirect Login | ✅ Allow | ✅ Allow | Both roles |

---

## 🐛 Troubleshooting

### Issue: Always redirected to login
- **Cause**: Not authenticated
- **Solution**: Register or login first

### Issue: Can't access admin dashboard after login
- **Cause**: User role is 'user', not 'admin'
- **Solution**: Update user's role in database to 'admin'

### Issue: Back button shows cached page
- **Cause**: NoCache middleware not applied
- **Solution**: Verify `bootstrap/app.php` has NoCache in web routes

### Issue: Profile page not accessible
- **Cause**: Requires both 'auth' and 'verified' middleware
- **Solution**: Confirm email to get verified status (development: already verified)

---

## 🎯 Next Steps

1. **Test all scenarios** from the checklist above
2. **Update navigation views** to show/hide admin items based on role
3. **Add role checks in controllers** for sensitive operations
4. **Create admin panel sidebar** that only admins can see
5. **Set up role seeding** in `DatabaseSeeder.php` for quick testing

---

## 📝 Code References

### User Model Helpers
```php
// Check if user is admin
if (Auth::user()->isAdmin()) { ... }

// Check if user is regular user
if (Auth::user()->isUser()) { ... }
```

### View Authorization
```blade
@if(Auth::user()->isAdmin())
    <!-- Show admin panel -->
@endif

@if(Auth::user()->isUser())
    <!-- Show user section -->
@endif
```

### Controller Authorization
```php
if ($user->isAdmin()) {
    // Admin action
}

if ($user->isUser()) {
    // User action
}
```

---

## ✅ Completion Status

- ✅ Middleware created and registered
- ✅ Routes protected with role-based access
- ✅ Smart redirects implemented
- ✅ Cache headers set to prevent back button bypass
- ✅ Registration defaults to 'user' role
- ✅ Session management secure
- ✅ Profile routes allow both roles

**Ready for testing!** 🚀
