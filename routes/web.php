<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\PatientController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('dashboard'));

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::resource('departments', DepartmentController::class);
    Route::get('/departments/{department}/patients', [DepartmentController::class, 'patients'])
        ->name('departments.patients');

    Route::resource('patients', PatientController::class);
});

require __DIR__.'/auth.php';
