<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CoaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Guest routes
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('login.store');
});

/*
|--------------------------------------------------------------------------
| Authenticated routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    // Root redirect
    Route::get('/', fn () => redirect()->route('dashboard'));

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Logout
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/password', [ProfileController::class, 'updatePassword'])->name('password.update');

    // -----------------------------------------------------------------
    // COA — urutan PENTING:
    // 1. coa/data   (harus di atas resource, biar tidak tertangkap {coa})
    // 2. coa/{coa}/logs
    // 3. resource coa (tanpa show)
    // -----------------------------------------------------------------
    Route::get('coa/data', [CoaController::class, 'data'])->name('coa.data');
    Route::get('coa/{coa}/logs', [CoaController::class, 'logs'])->name('coa.logs');

    Route::resource('coa', CoaController::class)->except(['show']);
});
