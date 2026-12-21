<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\DashboardController;

// Admin routes - protected by authentication
Route::prefix('admin')
    ->as('admin.')
    ->middleware(['auth', 'role:admin|super_admin'])
    ->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
        Route::put('/profile-update/image', [ProfileController::class, 'profileUpdateImage'])->name('profile-update.image');
        Route::put('/profile-update', [ProfileController::class, 'profileUpdate'])->name('profile-update');
        Route::put('/profile-password-update', [ProfileController::class, 'changePassword'])->name('change-password');

        Route::resource('users', UserController::class)->only(['index']);
        
     
    });


