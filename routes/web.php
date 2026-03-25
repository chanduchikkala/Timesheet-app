<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\TimesheetController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public routes
|--------------------------------------------------------------------------
*/

Route::get('/', fn() => redirect()->route('login'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');

/*
|--------------------------------------------------------------------------
| Authenticated Employee routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Timesheet actions
    Route::post('/timesheet/check-in',  [TimesheetController::class, 'checkIn'])->name('timesheet.check-in');
    Route::post('/timesheet/check-out', [TimesheetController::class, 'checkOut'])->name('timesheet.check-out');
    Route::post('/timesheet/break-start', [TimesheetController::class, 'startBreak'])->name('timesheet.break-start');
    Route::post('/timesheet/break-end',   [TimesheetController::class, 'endBreak'])->name('timesheet.break-end');

    // Timesheet history (own)
    Route::get('/timesheets',              [TimesheetController::class, 'index'])->name('timesheets.index');
    Route::get('/timesheets/{timesheet}',  [TimesheetController::class, 'show'])->name('timesheets.show');
    Route::get('/timesheets/{timesheet}/edit', [TimesheetController::class, 'edit'])->name('timesheets.edit');
    Route::put('/timesheets/{timesheet}',  [TimesheetController::class, 'update'])->name('timesheets.update');
});

/*
|--------------------------------------------------------------------------
| Admin routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    // Admin dashboard
    Route::get('/dashboard', [DashboardController::class, 'adminDashboard'])->name('dashboard');

    // Employee management
    Route::resource('employees', EmployeeController::class);
    Route::patch('/employees/{employee}/toggle-status', [EmployeeController::class, 'toggleStatus'])
         ->name('employees.toggle-status');

    // All timesheets
    Route::get('/timesheets', [TimesheetController::class, 'adminIndex'])->name('timesheets.index');
    Route::get('/timesheets/{timesheet}/edit', [TimesheetController::class, 'adminEdit'])->name('timesheets.edit');
    Route::put('/timesheets/{timesheet}', [TimesheetController::class, 'adminUpdate'])->name('timesheets.update');
});
