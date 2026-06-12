<?php
// routes/web.php

use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HostelBlockController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RoomAllocationController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VisitorController;
use Illuminate\Support\Facades\Route;

require __DIR__.'/auth.php';

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Staff can view and create only
    Route::resource('students', StudentController::class)->only(['index', 'show', 'create', 'store']);
    Route::resource('blocks', HostelBlockController::class)->only(['index', 'show']);
    Route::resource('rooms', RoomController::class)->only(['index', 'show']);
    Route::resource('payments', PaymentController::class)->only(['index', 'show', 'create', 'store']);
    Route::resource('complaints', ComplaintController::class)->only(['index', 'show', 'create', 'store']);
    Route::resource('visitors', VisitorController::class)->only(['index', 'show', 'create', 'store']);
    Route::patch('visitors/{visitor}/checkout', [VisitorController::class, 'checkout'])->name('visitors.checkout');

    // Reports (all authenticated users)
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('index');
        Route::get('/occupancy', [ReportController::class, 'occupancy'])->name('occupancy');
        Route::get('/payments', [ReportController::class, 'payments'])->name('payments');
        Route::get('/complaints', [ReportController::class, 'complaints'])->name('complaints');
    });

    // Admin-only routes
    Route::middleware(['admin'])->group(function () {
        Route::resource('users', UserController::class)->except(['show']);
        Route::resource('students', StudentController::class)->only(['edit', 'update', 'destroy']);
        Route::resource('blocks', HostelBlockController::class)->only(['create', 'store', 'edit', 'update', 'destroy']);
        Route::resource('rooms', RoomController::class)->only(['create', 'store', 'edit', 'update', 'destroy']);
        Route::resource('allocations', RoomAllocationController::class);
        Route::resource('payments', PaymentController::class)->only(['edit', 'update', 'destroy']);
        Route::resource('complaints', ComplaintController::class)->only(['edit', 'update', 'destroy']);
        Route::resource('visitors', VisitorController::class)->only(['edit', 'update', 'destroy']);
    });
});