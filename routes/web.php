<?php

use App\Http\Controllers\AkunController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductionController;
use App\Http\Controllers\RekapController;
use Illuminate\Support\Facades\Route;

// Auth routes (harus di LUAR middleware auth)
require __DIR__.'/auth.php';

// Redirect root ke dashboard
Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile
    Route::get('/profile', function () {
        return view('profile.edit');
    })->name('profile.edit');

    // Order CRUD
    Route::prefix('order')->name('order.')->group(function () {
        Route::get('/',                   [OrderController::class, 'index'])->name('index');
        Route::get('/create',             [OrderController::class, 'create'])->name('create');
        Route::post('/',                  [OrderController::class, 'store'])->name('store');
        Route::get('/{order}/edit',       [OrderController::class, 'edit'])->name('edit');
        Route::put('/{order}',            [OrderController::class, 'update'])->name('update');
        Route::delete('/{order}',         [OrderController::class, 'destroy'])->name('destroy');
        Route::get('/{order}/track',      [OrderController::class, 'track'])->name('track');
        Route::patch('/{order}/status',   [OrderController::class, 'updateStatus'])->name('updateStatus');
        Route::get('/{order}/manage',     [OrderController::class, 'manage'])->name('manage');
    });

    // Production (pekerja)
    Route::get('/production/{order}/edit',     [ProductionController::class, 'edit'])->name('production.edit');
    Route::patch('/production/{order}/update', [ProductionController::class, 'update'])->name('production.update');
    Route::get('/dashboard/check-update', [DashboardController::class, 'checkUpdate'])->name('dashboard.check');

    // Rekap Bulanan
    Route::get('/rekap', [RekapController::class, 'index'])->name('rekap.index');

    // Kelola Akun (admin only)
    Route::prefix('akun')->name('akun.')->group(function () {
        Route::get('/',              [AkunController::class, 'index'])->name('index');
        Route::post('/',             [AkunController::class, 'store'])->name('store');
        Route::put('/{user}',        [AkunController::class, 'update'])->name('update');
        Route::delete('/{user}',     [AkunController::class, 'destroy'])->name('destroy');
    });
});