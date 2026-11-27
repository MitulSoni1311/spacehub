<?php

use App\Enums\Permission;
use App\Http\Controllers\Admin\RolePermissionController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\AvailabilityController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\UtilizationController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    Route::get('/', DashboardController::class)
        ->middleware('permission:'.Permission::DashboardView->value)
        ->name('dashboard');

    Route::get('/rooms', [RoomController::class, 'index'])
        ->middleware('permission:'.Permission::RoomsView->value)
        ->name('rooms.index');

    Route::middleware('permission:'.Permission::BookingsView->value)->group(function (): void {
        Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
        Route::post('/bookings/day-view', [BookingController::class, 'filterDayView'])->name('bookings.filter');
        Route::post('/bookings/day-view/reset', [BookingController::class, 'resetDayView'])->name('bookings.filter.reset');
    });

    Route::middleware('permission:'.Permission::BookingsCreate->value)->group(function (): void {
        Route::get('/bookings/create', [BookingController::class, 'create'])->name('bookings.create');
        Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
    });

    Route::post('/bookings/{booking}/cancel', [BookingController::class, 'cancel'])
        ->middleware('permission:'.Permission::BookingsCancel->value)
        ->name('bookings.cancel');

    Route::middleware('permission:'.Permission::AvailabilityView->value)->group(function (): void {
        Route::get('/availability', [AvailabilityController::class, 'index'])->name('availability.index');
        Route::post('/availability/search', [AvailabilityController::class, 'search'])->name('availability.search');
    });

    Route::get('/utilization', UtilizationController::class)
        ->middleware('permission:'.Permission::UtilizationView->value)
        ->name('utilization.index');

    Route::middleware('permission:'.Permission::AdminManageRoles->value)->prefix('admin')->name('admin.')->group(function (): void {
        Route::get('/roles', [RolePermissionController::class, 'edit'])->name('roles.edit');
        Route::put('/roles/staff', [RolePermissionController::class, 'update'])->name('roles.update');
    });
});
