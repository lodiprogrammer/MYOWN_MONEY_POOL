<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CoaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AccountMutationController;
use App\Http\Controllers\GeneralLedgerController;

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

    // Quick Entry (Mobile / Simpel Double-Entry) + Account Mutation
    Route::get('account-mutation/quick', [AccountMutationController::class, 'quickCreate'])
        ->name('account-mutation.quick');
    Route::post('account-mutation/quick', [AccountMutationController::class, 'storeQuick'])
        ->name('account-mutation.quick.store');

    Route::get('account-mutation/data', [AccountMutationController::class, 'data'])
        ->name('account-mutation.data');
    Route::get('account-mutation/{accountMutation}/logs', [AccountMutationController::class, 'logs'])
        ->name('account-mutation.logs');
    Route::resource('account-mutation', AccountMutationController::class)
        ->except(['show']);

    Route::get('general-ledger', [GeneralLedgerController::class, 'index'])->name('general-ledger.index');
    Route::get('general-ledger/print', [GeneralLedgerController::class, 'print'])->name('general-ledger.print');
});
