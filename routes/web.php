<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DutyLogController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\ScheduleController;
use Illuminate\Support\Facades\Route;

// Dashboard
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Members Management
Route::resource('members', MemberController::class)->except(['create', 'show', 'edit']);
Route::patch('members/{member}/toggle-status', [MemberController::class, 'toggleStatus'])->name('members.toggle-status');

// Schedules Management
Route::post('schedules', [ScheduleController::class, 'store'])->name('schedules.store');
Route::put('schedules/{schedule}', [ScheduleController::class, 'update'])->name('schedules.update');
Route::delete('schedules/{schedule}', [ScheduleController::class, 'destroy'])->name('schedules.destroy');
Route::post('schedules/generate', [ScheduleController::class, 'generate'])->name('schedules.generate');
Route::get('schedules/print', [ScheduleController::class, 'print'])->name('schedules.print');

// Duty Logs Management
Route::post('duty-logs/{schedule}/toggle', [DutyLogController::class, 'toggle'])->name('duty-logs.toggle');
Route::post('duty-logs/bulk-complete', [DutyLogController::class, 'bulkComplete'])->name('duty-logs.bulk-complete');
