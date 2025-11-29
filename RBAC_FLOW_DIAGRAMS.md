# Role-Based Access Control - Implementation Flow

## 🔄 Complete User Flow Diagrams

### Flow 1: User Registration → Login → Access

```
┌─────────────────────────────────────────────────────────────┐
│                    REGISTRATION FLOW                         │
└─────────────────────────────────────────────────────────────┘

Anonymous User
    ↓
Visits /register
    ↓
Fills registration form
    ↓
RegisteredUserController::store()
    ├─ Validates input
    ├─ Creates user with role = 'user' (DEFAULT)
    ├─ Hashes password
    ├─ Fires Registered event
    └─ Auth::login($user)
    ↓
Middleware: 'auth'
    ├─ ✅ User is authenticated
    ↓
Route Handler (isAdmin() ? 'dashboard' : 'home')
    ├─ User has role = 'user'
    ├─ isAdmin() returns false
    └─ ✅ Redirects to / (home)
    ↓
✅ Home Page Displayed
   [User can see home content]
```

---

### Flow 2: User Accesses Admin Panel (Blocked)

```
┌─────────────────────────────────────────────────────────────┐
│           USER TRIES TO ACCESS /dashboard                    │
└─────────────────────────────────────────────────────────────┘

User (role = 'user')
    ↓
Tries to navigate to /dashboard
    ↓
Route Handler Middleware: ['auth', 'verified', 'admin']
    ├─ 'auth' ✅ User is authenticated
    ├─ 'verified' ✅ User is verified
    └─ 'admin' (IsAdmin Middleware)
        ├─ Check: Auth::check() ✅
        ├─ Check: Auth::user()->role === 'admin'
        │         role = 'user' ❌
        └─ Return redirect()->route('home')
    ↓
🛑 REDIRECT TO HOME
    ↓
IsUser Middleware checks:
    ├─ Auth::check() ✅
    ├─ Auth::user()->role === 'admin'
    │  role = 'user' ✅ NOT admin
    └─ Proceed
    ↓
✅ Home Page Displayed
```

---

### Flow 3: Admin Accesses User Home (Blocked)

```
┌─────────────────────────────────────────────────────────────┐
│              ADMIN TRIES TO ACCESS /                        │
└─────────────────────────────────────────────────────────────┘

Admin (role = 'admin')
    ↓
Tries to navigate to /
    ↓
Route Handler Middleware: ['auth', 'verified', 'user']
    ├─ 'auth' ✅ User is authenticated
    ├─ 'verified' ✅ User is verified
    └─ 'user' (IsUser Middleware)
        ├─ Check: Auth::check() ✅
        ├─ Check: Auth::user()->role === 'admin'
        │         role = 'admin' ✅ IS admin
        └─ Return redirect()->route('dashboard')
    ↓
🛑 REDIRECT TO DASHBOARD
    ↓
IsAdmin Middleware checks:
    ├─ Auth::check() ✅
    ├─ Auth::user()->role === 'admin'
    │  role = 'admin' ✅
    └─ Proceed
    ↓
✅ Dashboard Displayed
```

---

### Flow 4: Browser Back Button (Cache Prevention)

```
┌─────────────────────────────────────────────────────────────┐
│         BROWSER BACK BUTTON AFTER LOGOUT                    │
└─────────────────────────────────────────────────────────────┘

Authenticated User
    ↓
Visits /dashboard (or any protected route)
    ↓
Response Header from NoCache Middleware:
    ├─ Cache-Control: no-cache, no-store, must-revalidate
    ├─ Pragma: no-cache
    ├─ Expires: 0
    └─ Browser: ⚠️ DO NOT CACHE THIS PAGE
    ↓
User Clicks Logout
    ↓
AuthenticatedSessionController::destroy()
    ├─ Session()->flush()
    ├─ Auth::guard('web')->logout()
    ├─ Request->session()->invalidate()
    └─ Request->session()->regenerateToken()
    ↓
✅ Session COMPLETELY DESTROYED
    ↓
User Clicks Browser Back Button
    ↓
Browser tries to show cached page
    ├─ Checks cache headers
    ├─ Finds: no-cache, must-revalidate, no-store
    └─ ❌ CANNOT USE CACHE
    ↓
Browser requests page fresh from server
    ↓
Server-side checks Auth:
    ├─ Session is GONE
    ├─ Request->user() returns NULL
    └─ Auth::check() returns FALSE
    ↓
Route Middleware: ['auth', 'verified']
    ├─ Auth::check() ❌ FALSE
    └─ Redirect to /login
    ↓
🛑 LOGIN PAGE SHOWN
   [User CANNOT bypass with back button]
```

---

### Flow 5: Smart Login Route Handler

```
┌─────────────────────────────────────────────────────────────┐
│           INTELLIGENT LOGIN ROUTE                            │
└─────────────────────────────────────────────────────────────┘

Visitor navigates to /login
    ↓
LoginController or Route Handler executes:
    
    if (auth()->check()) {
        // User is already logged in
        ├─ Check: auth()->user()->isAdmin()
        │
        ├─ If TRUE (admin):
        │   └─ return redirect()->route('dashboard')
        │       ↓
        │       🛑 Redirected to /dashboard
        │
        └─ If FALSE (user):
            └─ return redirect()->route('home')
                ↓
                🛑 Redirected to /
    } else {
        // User is NOT logged in
        └─ return view('auth.login')
            ↓
            ✅ Show Login Page
    }
```

---

## 🔐 Request Lifecycle with Middleware Stack

```
HTTP REQUEST
    ↓
Global Middleware
    ├─ EncryptCookies
    ├─ StartSession
    ├─ ValidatePostSize
    └─ ConvertEmptyStringsToNull
    ↓
Route-specific Middleware Stack
    ├─ 'auth' (Authenticate middleware)
    │   ├─ if (!Auth::check()) return redirect('/login')
    │   └─ ✅ User is authenticated
    ├─ 'verified' (EnsureEmailIsVerified middleware)
    │   ├─ if (!Auth::user()->hasVerifiedEmail()) return email verification view
    │   └─ ✅ User is verified
    ├─ 'user' or 'admin' (Custom Role Middleware)
    │   ├─ IsUser: if role === 'admin' redirect to dashboard
    │   ├─ IsAdmin: if role !== 'admin' redirect to home
    │   └─ ✅ Role check passed
    └─ NoCache Middleware (Applied Globally)
        ├─ Set Cache-Control headers
        ├─ Set Pragma headers
        ├─ Set Expires headers
        └─ ✅ Cache prevention active
    ↓
Controller/Route Handler
    ├─ Processes request
    └─ Returns response
    ↓
Response sent with:
    ├─ Cache-Control: no-cache, no-store, must-revalidate
    ├─ Pragma: no-cache
    ├─ Expires: 0
    ├─ Set-Cookie: (session, CSRF token)
    └─ ✅ Protected from caching
    ↓
Browser receives response
    ├─ Sees cache headers
    ├─ Does NOT cache the page
    ├─ Stores session cookie
    └─ ✅ Ready for next request
```

---

## 📊 Middleware Comparison

| Middleware | Purpose | Checks | Action |
|-----------|---------|--------|--------|
| **auth** | Standard Laravel auth | `Auth::check()` | Redirect to login if false |
| **verified** | Email verification | `$user->hasVerifiedEmail()` | Show verification view if false |
| **admin** (IsAdmin) | Role validation | `$user->role === 'admin'` | Redirect to home if false |
| **user** (IsUser) | Role validation | `$user->role !== 'admin'` | Redirect to dashboard if true |
| **NoCache** | Cache prevention | HTTP headers | Force fresh request on back button |

---

## 🎯 Route Protection Summary

### Route: GET `/` (Home Page)

```php
Route::get('/', [homeController::class, 'index'])
    ->middleware(['auth', 'verified', 'user'])
    ->name('home');
```

**Protection:**
1. Must be authenticated (auth)
2. Must have verified email (verified)
3. Must NOT be admin (user)
4. Response includes NoCache headers (global)

**Access:**
- ✅ Regular users (role = 'user')
- ❌ Anonymous users → redirect to login
- ❌ Admins → redirect to dashboard

---

### Route: GET `/dashboard` (Admin Dashboard)

```php
Route::get('/dashboard', function () {
    return view('admin.layouts.dashboard');
})->middleware(['auth', 'verified', 'admin'])->name('dashboard');
```

**Protection:**
1. Must be authenticated (auth)
2. Must have verified email (verified)
3. Must be admin (admin)
4. Response includes NoCache headers (global)

**Access:**
- ✅ Admins (role = 'admin')
- ❌ Anonymous users → redirect to login
- ❌ Regular users → redirect to home

---

### Route: GET `/login` (Login Page)

```php
Route::get('/login', function () {
    if (auth()->check()) {
        return auth()->user()->isAdmin() 
            ? redirect()->route('dashboard') 
            : redirect()->route('home');
    }
    return view('auth.login');
})->name('login');
```

**Protection:**
1. Smart redirect if already logged in
2. Response includes NoCache headers (global)

**Access:**
- ✅ Anonymous users
- ✅ Logged-in users (auto-redirects to dashboard/home)

---

### Routes: Profile Routes

```php
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
```

**Protection:**
1. Must be authenticated (auth)
2. Must have verified email (verified)
3. NO role restriction (both user and admin)
4. Response includes NoCache headers (global)

**Access:**
- ✅ Regular users (role = 'user')
- ✅ Admins (role = 'admin')
- ❌ Anonymous users → redirect to login

---

## 🚀 Quick Test Commands

### Test 1: Create test users in Tinker
```bash
php artisan tinker

# Create regular user
User::create(['name' => 'John User', 'email' => 'user@test.com', 'password' => Hash::make('password'), 'role' => 'user']);

# Create admin user
User::create(['name' => 'Admin User', 'email' => 'admin@test.com', 'password' => Hash::make('password'), 'role' => 'admin']);

exit
```

### Test 2: Check user roles
```bash
php artisan tinker

User::all()->map(fn($u) => ['name' => $u->name, 'role' => $u->role]);
```

### Test 3: Update user role
```bash
php artisan tinker

$user = User::find(1);
$user->update(['role' => 'admin']);
```

---

## ✅ Security Checklist

- ✅ Users cannot access /dashboard
- ✅ Admins cannot access /
- ✅ Anonymous users cannot access protected routes
- ✅ Browser back button after logout shows login
- ✅ Session invalidated on logout
- ✅ CSRF token regenerated on logout
- ✅ Cache headers prevent page caching
- ✅ Already-logged-in users cannot see login page
- ✅ All responses include security headers
- ✅ Roles enforced at middleware level (cannot be bypassed)

---

## 🎓 Learning Resources

**How it works together:**

1. **User registers** → Gets 'user' role by default
2. **User logs in** → AuthenticatedSessionController redirects based on role
3. **User accesses page** → Middleware checks role and redirects if needed
4. **User logs out** → Session destroyed, token regenerated
5. **User clicks back button** → NoCache headers prevent cached page display
6. **New request is made** → Auth check fails, redirect to login

Everything is protected at MULTIPLE levels, making it very secure! 🛡️
