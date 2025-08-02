<?php
use Illuminate\Support\Facades\Route;


// Public Routes
Route::get('/login', [App\Http\Controllers\AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [App\Http\Controllers\AuthController::class, 'login']);

// User Registration (accessible without login)
Route::get('/register', [App\Http\Controllers\AuthController::class, 'create'])->name('register');
Route::post('/register', [App\Http\Controllers\AuthController::class, 'store']);

Route::post('/logout', [App\Http\Controllers\AuthController::class, 'logout'])->name('logout');

// Protected Routes (requires login)
Route::middleware(['auth'])->group(function () {

    // Admin Dashboard - only for is_admin
    Route::get('/admin/dashboard', function () {
        return view('admin.index');
    })->name('admin.index')->middleware('is_admin');

    // Home
    Route::get('/', [App\Http\Controllers\BlogController::class, 'welcome'])->name('home');

    // User Dashboard (blog list)
    Route::get('/user/dashboard', function () {
        return view('blogs.list');
    })->name('blogs.index');

    // Blog Routes
    Route::get('/blogs/index', [App\Http\Controllers\BlogController::class, 'index'])->name('blogs.index');
    Route::get('/blogs/edit/{id}', [App\Http\Controllers\BlogController::class, 'edit']);
    Route::put('/blogs/update/{id}', [App\Http\Controllers\BlogController::class, 'update']);

    // Admin Routes
    Route::get('/admin/index', [App\Http\Controllers\AdminController::class, 'index'])->name('admin.index');
    Route::get('/admin/register', [App\Http\Controllers\AdminController::class, 'create']);
    Route::post('/admin/store', [App\Http\Controllers\AdminController::class, 'store']);
    Route::get('/admin/edit/{id}', [App\Http\Controllers\AdminController::class, 'edit']);
    Route::put('/admin/update/{id}', [App\Http\Controllers\AdminController::class, 'update']);
    Route::delete('/admin/delete/{id}', [App\Http\Controllers\AdminController::class, 'destroy'])->name('blogs.delete');
});
