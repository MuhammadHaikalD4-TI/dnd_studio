<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::resource('/bookings', BookingController::class);
    Route::get('/bookings-available-hours', [BookingController::class, 'availableHours'])->name('bookings.available-hours');
    Route::get('/bookings-history', [BookingController::class, 'history'])->name('bookings.history');

    Route::get('/packages/{package}', [PackageController::class, 'show'])->name('packages.show');
});

require __DIR__ . '/auth.php';
