<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DutyLogController;
use App\Http\Controllers\FineController;
use App\Http\Controllers\MbgScheduleController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\ScheduleController;
use Illuminate\Support\Facades\Route;

// Authentication (Guest)
Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('register', [AuthController::class, 'register'])->name('register.submit');
});

// Authentication (Auth)
Route::post('logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Halaman Siswa & Public (Read-Only: Dashboard Jadwal, Anggota, Denda Kas, MBG, Cetak)
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::get('schedules/print', [ScheduleController::class, 'print'])->name('schedules.print');
Route::get('members', [MemberController::class, 'index'])->name('members.index');
Route::get('fines', [FineController::class, 'index'])->name('fines.index');
Route::get('fines/print', [FineController::class, 'print'])->name('fines.print');

// MBG Read Routes
Route::prefix('mbg')->name('mbg.')->group(function () {
    Route::get('/', [MbgScheduleController::class, 'index'])->name('index');
    Route::get('/print', [MbgScheduleController::class, 'print'])->name('print');
});

// Halaman Admin & Aksi Kelola Sistem (HANYA UNTUK AKUN ADMINISTRATOR)
Route::middleware(['auth', 'admin'])->group(function () {
    // Admin Panel & Web Settings
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('index');
        Route::put('/settings', [AdminController::class, 'updateSettings'])->name('settings.update');
        Route::post('/reset-roster', [AdminController::class, 'resetRoster'])->name('reset-roster');
    });

    // Members Management Mutations
    Route::post('members', [MemberController::class, 'store'])->name('members.store');
    Route::put('members/{member}', [MemberController::class, 'update'])->name('members.update');
    Route::delete('members/{member}', [MemberController::class, 'destroy'])->name('members.destroy');
    Route::patch('members/{member}/toggle-status', [MemberController::class, 'toggleStatus'])->name('members.toggle-status');

    // Schedules Management Mutations
    Route::post('schedules', [ScheduleController::class, 'store'])->name('schedules.store');
    Route::put('schedules/{schedule}', [ScheduleController::class, 'update'])->name('schedules.update');
    Route::delete('schedules/{schedule}', [ScheduleController::class, 'destroy'])->name('schedules.destroy');
    Route::post('schedules/generate', [ScheduleController::class, 'generate'])->name('schedules.generate');

    // Duty Logs Verification Mutations
    Route::post('duty-logs/{schedule}/toggle', [DutyLogController::class, 'toggle'])->name('duty-logs.toggle');
    Route::post('duty-logs/bulk-complete', [DutyLogController::class, 'bulkComplete'])->name('duty-logs.bulk-complete');

    // Fines Management Mutations
    Route::post('fines', [FineController::class, 'store'])->name('fines.store');
    Route::put('fines/{fine}', [FineController::class, 'update'])->name('fines.update');
    Route::patch('fines/{fine}/toggle-pay', [FineController::class, 'togglePay'])->name('fines.toggle-pay');
    Route::delete('fines/{fine}', [FineController::class, 'destroy'])->name('fines.destroy');

    // MBG Management Mutations
    Route::prefix('mbg')->name('mbg.')->group(function () {
        Route::post('/schedules', [MbgScheduleController::class, 'store'])->name('schedules.store');
        Route::delete('/schedules/{mbgSchedule}', [MbgScheduleController::class, 'destroy'])->name('schedules.destroy');
        Route::post('/generate', [MbgScheduleController::class, 'generate'])->name('generate');
        Route::post('/duty/{mbgSchedule}/toggle', [MbgScheduleController::class, 'toggleDuty'])->name('duty.toggle');
        Route::post('/menu/update', [MbgScheduleController::class, 'updateTodayMenu'])->name('menu.update');
    });
});
