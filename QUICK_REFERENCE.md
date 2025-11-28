# 🎯 Super Mart Admin - Quick Reference Card

## 📍 File Locations

### Core Admin Files
```
resources/views/admin/layouts/
  ├── admin.blade.php        ← Master layout (all admin pages extend this)
  ├── sidebar.blade.php       ← Navigation sidebar
  ├── header.blade.php        ← Top navbar
  ├── footer.blade.php        ← Footer
  └── dashboard.blade.php     ← Dashboard page
```

### Authentication Files
```
resources/views/auth/
  ├── login.blade.php         ← Login page
  ├── register.blade.php      ← Registration page
  ├── forgot-password.blade.php
  ├── reset-password.blade.php
  ├── confirm-password.blade.php
  └── verify-email.blade.php
```

### Guest Layout
```
resources/views/layouts/guest.blade.php ← Auth pages wrapper
```

### Profile
```
resources/views/profile/
  ├── edit.blade.php          ← Profile edit page
  └── partials/               ← Profile forms
```

---

## 🔗 Route Mapping

```
GET  /                        → welcome page (public)
GET  /login                   → login form (guest only)
POST /login                   → authenticate user
GET  /register                → registration form (guest only)
POST /register                → create new user
GET  /forgot-password         → password reset request
POST /forgot-password         → send reset link
GET  /reset-password/{token}  → password reset form
POST /reset-password          → update password
GET  /dashboard               → admin dashboard (auth+verified)
GET  /profile                 → edit profile (auth)
PATCH /profile                → update profile (auth)
DELETE /profile               → delete account (auth)
POST /logout                  → log out user (auth)
```

---

## 🎨 UI Components

### Color-Coded Stat Cards
```blade
<div class="col-xl-3 col-md-6 mb-4">
    <div class="card border-left-primary shadow h-100 py-2">
        <div class="card-body">
            <div class="text-primary text-uppercase mb-1 small font-weight-bold">Label</div>
            <div class="h3 mb-0 font-weight-bold text-gray-800">Value</div>
        </div>
    </div>
</div>
```

### Chart Example
```blade
<canvas id="myChart" height="80"></canvas>

<script>
const ctx = document.getElementById('myChart').getContext('2d');
new Chart(ctx, {
    type: 'line',
    data: { /* ... */ },
    options: { /* ... */ }
});
</script>
```

### Bootstrap Button Styles
```blade
<button class="btn btn-primary">Primary</button>
<button class="btn btn-success">Success</button>
<button class="btn btn-danger">Danger</button>
<button class="btn btn-warning">Warning</button>
<button class="btn btn-secondary">Secondary</button>
```

### Alert Styles
```blade
<div class="alert alert-success">Success message</div>
<div class="alert alert-danger">Error message</div>
<div class="alert alert-warning">Warning message</div>
<div class="alert alert-info">Info message</div>
```

---

## 🔐 Common Laravel Blade Directives

```blade
@auth
    <!-- Shown if user is authenticated -->
@endauth

@guest
    <!-- Shown if user is not authenticated -->
@endguest

@if (Auth::user()->is_admin)
    <!-- Admin only content -->
@endif

{{ Auth::user()->name }}           ← Get current user name
{{ Auth::user()->email }}          ← Get current user email
{{ route('dashboard') }}           ← Generate route URL
{{ csrf_token() }}                 ← Get CSRF token

@foreach ($items as $item)
    {{ $item->name }}
@endforeach

@include('path.to.partial')        ← Include another view
@extends('path.to.layout')         ← Extend layout
@section('content')                ← Define section
@yield('content')                  ← Output section
```

---

## 🚀 Creating New Admin Pages

### Step 1: Create the route (in `routes/web.php`)
```php
Route::middleware('auth')->group(function () {
    Route::get('/admin/users', [UserController::class, 'index'])->name('users.index');
});
```

### Step 2: Create the view (in `resources/views/admin/pages/users/index.blade.php`)
```blade
@extends('admin.layouts.app')

@section('title', 'Users Management')

@section('content')

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Users</h1>
    <a href="{{ route('users.create') }}" class="btn btn-primary">Add User</a>
</div>

<div class="card shadow mb-4">
    <div class="card-body">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                <tr>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>
                        <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-primary">Edit</a>
                        <form method="POST" action="{{ route('users.destroy', $user) }}" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection
```

### Step 3: Create the Controller (in `app/Http/Controllers/Admin/UserController.php`)
```php
<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::all();
        return view('admin.pages.users.index', compact('users'));
    }
}
```

---

## 🔑 Form Components

### Input Group with Icon
```blade
<div class="mb-3">
    <label for="email" class="form-label">Email</label>
    <div class="input-group">
        <span class="input-group-text"><i class="fas fa-envelope"></i></span>
        <input id="email" class="form-control" type="email" name="email" required>
    </div>
</div>
```

### Form with Validation
```blade
<form method="POST" action="{{ route('store') }}" class="needs-validation" novalidate>
    @csrf
    
    <div class="mb-3">
        <label for="name" class="form-label">Name</label>
        <input id="name" class="form-control @error('name') is-invalid @enderror" 
               type="text" name="name" value="{{ old('name') }}" required>
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    
    <button type="submit" class="btn btn-primary">Submit</button>
</form>
```

---

## 📊 Common CRUD Operations

### Create Record
```php
User::create([
    'name' => $request->name,
    'email' => $request->email,
    'password' => bcrypt($request->password),
]);
```

### Read Records
```php
$users = User::all();           // All users
$user = User::find($id);        // Single user
$user = User::where('email', $email)->first();
```

### Update Record
```php
$user->update([
    'name' => $request->name,
    'email' => $request->email,
]);
```

### Delete Record
```php
$user->delete();
User::destroy($id);
```

### Pagination
```php
$users = User::paginate(15);
```

---

## 🧪 Authentication Checks

```blade
<!-- Check if user is logged in -->
@auth
    <p>Welcome, {{ Auth::user()->name }}!</p>
@endauth

<!-- Check if user is NOT logged in -->
@guest
    <p><a href="{{ route('login') }}">Please login</a></p>
@endguest
```

---

## 📱 Responsive Grid

```blade
<!-- 4 columns on desktop, 2 on tablet, 1 on mobile -->
<div class="row">
    <div class="col-xl-3 col-md-6 mb-4">Content 1</div>
    <div class="col-xl-3 col-md-6 mb-4">Content 2</div>
    <div class="col-xl-3 col-md-6 mb-4">Content 3</div>
    <div class="col-xl-3 col-md-6 mb-4">Content 4</div>
</div>
```

---

## 🎯 Icon Reference (Font Awesome)

```blade
<i class="fas fa-dashboard"></i>        ← Dashboard
<i class="fas fa-users"></i>            ← Users
<i class="fas fa-box"></i>              ← Products
<i class="fas fa-shopping-bag"></i>     ← Orders
<i class="fas fa-cogs"></i>             ← Settings
<i class="fas fa-user"></i>             ← Profile
<i class="fas fa-sign-out-alt"></i>     ← Logout
<i class="fas fa-edit"></i>             ← Edit
<i class="fas fa-trash"></i>            ← Delete
<i class="fas fa-plus"></i>             ← Add
<i class="fas fa-search"></i>           ← Search
<i class="fas fa-check"></i>            ← Success
<i class="fas fa-times"></i>            ← Cancel
<i class="fas fa-warning"></i>          ← Warning
<i class="fas fa-info-circle"></i>      ← Info
```

---

## 💾 Common Artisan Commands

```bash
# Create Controller
php artisan make:controller Admin/ProductController

# Create Model with Migration
php artisan make:model Product -m

# Run Migrations
php artisan migrate

# Create Test User (tinker)
php artisan tinker
> \App\Models\User::create(['name' => 'Admin', 'email' => 'admin@test.com', 'password' => bcrypt('password'), 'email_verified_at' => now()]);

# Clear Caches
php artisan cache:clear
php artisan config:cache
```

---

## 🔍 Debugging Tips

```php
// Log to storage/logs/laravel.log
Log::info('Message', $data);

// Dump and die
dd($variable);

// Dump without die
dump($variable);

// Get current user
Auth::user();

// Check if authenticated
Auth::check();

// Get authenticated user ID
Auth::id();
```

---

## 📚 Important Classes

```php
// Models
App\Models\User

// Controllers
App\Http\Controllers\ProfileController
App\Http\Controllers\Auth\*

// Middleware
auth          ← Check if authenticated
verified      ← Check if email verified
guest         ← Check if NOT authenticated
```

---

## 🎨 CSS Class Cheatsheet

| Class | Purpose |
|-------|---------|
| `.btn` | Button base |
| `.btn-primary` | Primary button |
| `.card` | Card component |
| `.table` | Table component |
| `.alert` | Alert box |
| `.form-control` | Form input |
| `.container-fluid` | Full width container |
| `.row` | Grid row |
| `.col-*` | Grid column |
| `.text-center` | Center text |
| `.mb-4` | Margin bottom |
| `.d-flex` | Flexbox container |
| `.justify-content-between` | Space between flex items |
| `.align-items-center` | Center items vertically |

---

## 🚨 Error Handling

```blade
@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@error('field_name')
    <span class="invalid-feedback">{{ $message }}</span>
@enderror
```

---

## ⚡ Performance Tips

1. Use eager loading: `User::with('posts')->get()`
2. Use pagination: `User::paginate(15)`
3. Cache queries: `Cache::remember('users', 3600, function() { return User::all(); })`
4. Use CDN for static files
5. Minify CSS/JS in production

---

## 📞 Quick Support

**Getting 404 on routes?**
```bash
php artisan route:clear
php artisan route:cache
```

**CSS/JS not updating?**
```bash
npm run build
php artisan cache:clear
```

**Database issues?**
```bash
php artisan migrate:refresh
```

---

**Print this guide and keep it handy!** 🖨️

