<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;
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

        // Products routes
        Route::get('products', [ProductController::class, 'index'])
            ->name('products.index');

        Route::get('products/create', [ProductController::class, 'create'])
            ->name('products.create');

        Route::post('products', [ProductController::class, 'store'])
            ->name('products.store');

        // Delete product image - MUST be before generic {id} routes
        Route::delete('products/images/{id}', [ProductController::class, 'deleteImage'])
            ->name('products.deleteImage');

        Route::get('products/{id}/edit', [ProductController::class, 'edit'])
            ->name('products.edit');

        Route::put('products/{id}', [ProductController::class, 'update'])
            ->name('products.update');

        Route::delete('products/{id}', [ProductController::class, 'destroy'])
            ->name('products.destroy');


            Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
Route::get('/orders/{id}', [OrderController::class, 'show'])->name('orders.show');
Route::post('/orders/{id}/status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');
Route::post('/orders/{id}/payment-status', [OrderController::class, 'updatePaymentStatus'])->name('orders.updatePaymentStatus');

    });

require __DIR__.'/auth.php';
