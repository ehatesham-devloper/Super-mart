# Role-Based Access Control - Developer Quick Reference

## 🚀 TL;DR - What Was Implemented

Your Laravel app now has **complete role-based access control** with:

- ✅ Users can ONLY access `/` (home)
- ✅ Admins can ONLY access `/dashboard` 
- ✅ Browser back button after logout shows login (not cached page)
- ✅ New users default to `role = 'user'`
- ✅ Everything automatic (no manual redirects needed)

---

## 📁 What Was Changed

### New Files (3)
```
app/Http/Middleware/IsAdmin.php      → Protects admin routes
app/Http/Middleware/IsUser.php       → Protects user routes  
app/Http/Middleware/NoCache.php      → Prevents back button caching
```

### Modified Files (4)
```
bootstrap/app.php                     → Register middleware
app/Models/User.php                   → Add helper methods
routes/web.php                        → Protect routes
app/Http/Controllers/Auth/RegisteredUserController.php → Default role
```

---

## 🔧 How to Use

### In Views (Blade Templates)
```blade
@if(Auth::user()->isAdmin())
    <!-- Show admin sections -->
    <div class="admin-panel">...</div>
@else
    <!-- Show user sections -->
    <div class="user-panel">...</div>
@endif

@if(Auth::user()->isUser())
    <!-- Show user-only content -->
@endif
```

### In Controllers
```php
if (Auth::user()->isAdmin()) {
    // Do admin action
}

if ($request->user()->isUser()) {
    // Do user action
}

// Check in middleware
if (auth()->check() && auth()->user()->isAdmin()) {
    // Allow
}
```

### In Routes
```php
// Already protected routes:
Route::get('/', ...)->middleware(['auth', 'verified', 'user']);
Route::get('/dashboard', ...)->middleware(['auth', 'verified', 'admin']);

// Add new admin routes:
Route::get('/admin/users', ...)->middleware(['auth', 'verified', 'admin']);

// Add new user routes:
Route::get('/orders', ...)->middleware(['auth', 'verified', 'user']);
```

---

## 📊 Route Access Matrix

| Route | Anonymous | User | Admin |
|-------|-----------|------|-------|
| `/login` | ✅ View | ❌ Redirect Home | ❌ Redirect Dashboard |
| `/register` | ✅ View | ✅ View | ✅ View |
| `/` | ❌ → Login | ✅ Allow | ❌ → Dashboard |
| `/dashboard` | ❌ → Login | ❌ → Home | ✅ Allow |
| `/profile` | ❌ → Login | ✅ Allow | ✅ Allow |

---

## 🔒 How Middleware Works

```
Request comes in
    ↓
auth middleware
    ├─ Is user logged in?
    ├─ NO → Redirect to login
    └─ YES → Continue
    ↓
verified middleware  
    ├─ Is email verified?
    ├─ NO → Show verification
    └─ YES → Continue
    ↓
admin middleware (IsAdmin)
    ├─ Is role == 'admin'?
    ├─ NO → Redirect to home
    └─ YES → Continue
    ↓
NoCache middleware (Global)
    ├─ Set cache headers
    └─ Return response
    ↓
Route handler (controller or closure)
    ├─ Process request
    └─ Return view/response
```

---

## 🧪 Quick Testing

### Test 1: Create Users
```bash
php artisan tinker

# Regular user
User::create([
    'name' => 'John',
    'email' => 'john@test.com',
    'password' => bcrypt('password'),
    'role' => 'user'
]);

# Admin user
User::create([
    'name' => 'Admin',
    'email' => 'admin@test.com',
    'password' => bcrypt('password'),
    'role' => 'admin'
]);

exit
```

### Test 2: Check Routes
```bash
# In browser or Postman:

# Unauthenticated - should redirect to login
GET http://localhost:8000/
GET http://localhost:8000/dashboard

# Authenticated as user
# Login first, then:
GET http://localhost:8000/              # ✅ Works
GET http://localhost:8000/dashboard     # ❌ Redirects to /

# Authenticated as admin
# Login first, then:
GET http://localhost:8000/              # ❌ Redirects to /dashboard
GET http://localhost:8000/dashboard     # ✅ Works
```

---

## 📋 Middleware Details

### IsAdmin.php
```php
// Protects: /dashboard and admin routes
// Allows: Users with role = 'admin'
// Blocks: Users with role = 'user'
// Unauthenticated: Redirects to login

// Usage:
Route::get('/dashboard', ...)->middleware('admin');
```

### IsUser.php
```php
// Protects: / (home) and user routes
// Allows: Users with role = 'user'
// Blocks: Users with role = 'admin'
// Unauthenticated: Redirects to login

// Usage:
Route::get('/', ...)->middleware('user');
```

### NoCache.php
```php
// Applied: Globally to all web routes
// Purpose: Prevent browser caching of protected pages
// Headers set:
//   - Cache-Control: no-cache, no-store, must-revalidate
//   - Pragma: no-cache
//   - Expires: 0
// Result: Back button after logout shows login, not cached page
```

---

## 💾 Database

### Users Table (existing)
```sql
CREATE TABLE users (
    id BIGINT PRIMARY KEY,
    name VARCHAR,
    email VARCHAR UNIQUE,
    password VARCHAR,
    role ENUM('user', 'admin') DEFAULT 'user',  -- Added by migration
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```

### User Model Fillable
```php
protected $fillable = [
    'name',
    'email',
    'password',
    'role',  // Already added
];
```

---

## 🎯 Common Scenarios

### Scenario 1: Add New Admin-Only Route
```php
// In routes/web.php
Route::get('/admin/users', [AdminController::class, 'users'])
    ->middleware(['auth', 'verified', 'admin'])
    ->name('admin.users');

// Access in controller:
if (auth()->user()->isAdmin()) {
    // Show users
}
```

### Scenario 2: Add New User-Only Route
```php
// In routes/web.php
Route::get('/orders', [OrderController::class, 'index'])
    ->middleware(['auth', 'verified', 'user'])
    ->name('orders');
```

### Scenario 3: Both Roles Can Access
```php
// In routes/web.php (like /profile)
Route::get('/settings', [SettingsController::class, 'show'])
    ->middleware(['auth', 'verified'])
    ->name('settings');
    // No 'admin' or 'user' middleware = both can access
```

### Scenario 4: Check in View
```blade
@auth
    @if(Auth::user()->isAdmin())
        <a href="/dashboard">Admin Panel</a>
    @else
        <a href="/">My Home</a>
    @endif
@else
    <a href="/login">Login</a>
@endauth
```

### Scenario 5: Check in Controller
```php
public function store(Request $request)
{
    if (auth()->user()->isAdmin()) {
        // Admin action
        return response()->json(['admin' => true]);
    }
    
    if (auth()->user()->isUser()) {
        // User action
        return response()->json(['user' => true]);
    }
}
```

---

## 🔐 Security Notes

1. **Middleware is enforced** - Can't be bypassed by clever URLs
2. **Database-backed** - Role stored securely in database
3. **Session-based** - Role checked on every request
4. **Cache-disabled** - Back button can't bypass auth
5. **Token regeneration** - Logout invalidates all tokens
6. **Default to user** - Safer than defaulting to admin

---

## ⚙️ Configuration Files

### bootstrap/app.php
```php
// Middleware aliases
'admin' => IsAdmin::class,
'user' => IsUser::class,

// Applied to web routes
->withMiddleware(function (Middleware $middleware) {
    $middleware->web(append: [
        NoCache::class,
    ]);
})
```

### routes/web.php
```php
Route::get('/', ...)->middleware(['auth', 'verified', 'user']);
Route::get('/dashboard', ...)->middleware(['auth', 'verified', 'admin']);
Route::get('/login', [route handler]);  // Smart redirect
```

---

## 📝 Helper Methods Added to User Model

```php
// app/Models/User.php

public function isAdmin(): bool
{
    return $this->role === 'admin';
}

public function isUser(): bool
{
    return $this->role === 'user';
}
```

### Usage
```php
Auth::user()->isAdmin()      // true if admin
Auth::user()->isUser()       // true if regular user
$user->isAdmin()             // same
$request->user()->isAdmin()  // same
auth()->user()->isUser()     // same
```

---

## 🚨 Troubleshooting

| Issue | Solution |
|-------|----------|
| Can't access routes | Clear cache: `php artisan optimize:clear` |
| Role not defaulting | Check RegisteredUserController has `'role' => 'user'` |
| Back button shows page | Clear browser cache (Ctrl+Shift+Delete) |
| Middleware not working | Restart server: `php artisan serve` |
| Admin can't login | Verify role is exactly `'admin'` in database |
| Bearer token issues | Regenerate with: `php artisan key:generate` |

---

## 📖 Related Files

- `RBAC_TESTING_GUIDE.md` - Comprehensive test scenarios
- `RBAC_FLOW_DIAGRAMS.md` - Visual flow diagrams
- `RBAC_IMPLEMENTATION_CHECKLIST.md` - Implementation tracking

---

## 🎓 What Each Component Does

| Component | Location | Does |
|-----------|----------|------|
| IsAdmin | `app/Http/Middleware/` | Checks role === 'admin' |
| IsUser | `app/Http/Middleware/` | Checks role !== 'admin' |
| NoCache | `app/Http/Middleware/` | Prevents page caching |
| isAdmin() | User model | Returns boolean |
| isUser() | User model | Returns boolean |
| middleware() | routes | Applies to route |

---

## ✨ That's It!

Your app is now fully protected with role-based access control. All routing and redirects are automatic. You just need to:

1. ✅ Use the middleware in routes
2. ✅ Use the helper methods in views
3. ✅ Create users with appropriate roles

Everything else is handled automatically! 🎉
