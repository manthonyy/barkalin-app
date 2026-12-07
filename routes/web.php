<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OperationsController;
use Illuminate\Support\Facades\Route;

// Public user routing
Route::get('/', HomeController::class)->name('home');
Route::get('/about', AboutController::class)->name('about');
Route::get('/operations', OperationsController::class)->name('operations');
Route::get('/contact', [ContactController::class, 'show'])->name('contact');

// Admin routes (protected by auth middleware)
Route::middleware('auth')->prefix('admin')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('admin.dashboard');

    // Operations / Services
    Route::post('/operations', [AdminDashboardController::class, 'storeOperation'])
        ->name('admin.operations.store');
    Route::put('/operations/{facility}', [AdminDashboardController::class, 'updateOperation'])
        ->name('admin.operations.update');

    // Company Partners (Create & Delete)
    Route::post('/partners', [AdminDashboardController::class, 'storePartner'])
        ->name('admin.partners.store');
    Route::delete('/partners/{partner}', [AdminDashboardController::class, 'destroyPartner'])
        ->name('admin.partners.destroy');

    // Contact Information Update
    Route::put('/contact', [AdminDashboardController::class, 'updateContact'])
        ->name('admin.contact.update');
});

require __DIR__.'/auth.php';
