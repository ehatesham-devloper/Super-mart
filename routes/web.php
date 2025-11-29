<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\homeController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Home route - for regular users only
Route::get('/', [homeController::class, 'index'])
    ->middleware(['auth', 'verified', 'user'])
    ->name('home');

// Login route - redirect if already logged in
Route::get('/login', function () {
    // If user is already logged in, redirect based on role
    if (auth()->check()) {
        return auth()->user()->isAdmin() 
            ? redirect()->route('dashboard') 
            : redirect()->route('home');
    }
    return view('auth.login');
})->name('login');

// Dashboard - Admin only
Route::get('/dashboard', function () {
    return view('admin.layouts.dashboard');
})->middleware(['auth', 'verified', 'admin'])->name('dashboard');

// Profile routes - authenticated users only (both admin and user)
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'verified', 'admin'])
    ->group(function () {

        // Route::resource('categories', CategoryController::class);
         Route::get('categories', [CategoryController::class, 'index'])
            ->name('categories.index');

        // Show create form
        Route::get('categories/create', [CategoryController::class, 'create'])
            ->name('categories.create');

        // Store category
        Route::post('categories', [CategoryController::class, 'store'])
            ->name('categories.store');

        // Show category details
        Route::get('categories/{id}', [CategoryController::class, 'show'])
            ->name('categories.show');

        // Show edit form
        Route::get('categories/{id}/edit', [CategoryController::class, 'edit'])
            ->name('categories.edit');

        // Update category
        Route::put('categories/{id}', [CategoryController::class, 'update'])
            ->name('categories.update');

        // Delete category
        Route::delete('categories/{id}', [CategoryController::class, 'destroy'])
            ->name('categories.destroy');

    });

require __DIR__.'/auth.php';
