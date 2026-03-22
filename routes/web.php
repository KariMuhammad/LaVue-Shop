<?php

use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;

use App\Http\Controllers\Admin\{AdminAuthController, AdminController};

Route::inertia('/', 'Welcome', [
    'canRegister' => Features::enabled(Features::registration()),
])->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');
});

// Admin Routes
Route::middleware(['check.admin.auth'])->prefix('admin')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'ShowLoginForm'])->name('admin.login');
    Route::post('/login', [AdminAuthController::class, 'StoreLoginForm'])->name('admin.login.store');

    Route::get('/register', [AdminAuthController::class, 'ShowRegisterForm'])->name('admin.register');
    Route::post('/register', [AdminAuthController::class, 'StoreRegisterForm'])->name('admin.register.store');

    Route::get('/logout', [AdminAuthController::class, 'LogoutAction'])->name('admin.logout');
});

Route::middleware(['auth', 'check.admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, "index"])->name("admin.dashboard");
});
// End

require __DIR__.'/settings.php';
