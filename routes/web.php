<?php

use App\Http\Controllers\Kasir\AttendanceController;
use App\Http\Controllers\Admin\ClassScheduleController;
use App\Http\Controllers\Admin\InstructorController;
use App\Http\Controllers\Admin\StudioClassController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Owner\DashboardController as OwnerDashboardController;
use Illuminate\Support\Facades\Route;

// Halaman utama
Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

// Pengguna yang belum login
Route::middleware('guest')->group(function () {
    Route::get('/login', [
        AuthenticatedSessionController::class,
        'create'
    ])->name('login');

    Route::post('/login', [
        AuthenticatedSessionController::class,
        'store'
    ])->name('login.store');
});

// Pengguna yang sudah login
Route::middleware('auth')->group(function () {

    // Arahkan pengguna ke dashboard berdasarkan role.
    Route::get('/dashboard', function () {
        return match (auth()->user()->role?->slug) {
            'admin' => redirect()->route('admin.dashboard'),
            'kasir' => redirect()->route('kasir.dashboard'),
            'owner' => redirect()->route('owner.dashboard'),
            default => abort(403, 'Role pengguna tidak dikenali.'),
        };
    })->name('dashboard');

    // Khusus Admin
    Route::middleware('role:admin')
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', function () {
            return view('dashboard');
        })->name('dashboard');

        // Kelola Data Kelas
        Route::get('/classes', [StudioClassController::class, 'index'])
            ->name('classes.index');

        Route::post('/classes', [StudioClassController::class, 'store'])
            ->name('classes.store');

        Route::put('/classes/{studioClass}', [StudioClassController::class, 'update'])
            ->name('classes.update');

        Route::patch('/classes/{studioClass}/status', [StudioClassController::class, 'toggleStatus'])
            ->name('classes.toggle-status');

        // Kelola Data Instruktur
        Route::get('/instructors', [InstructorController::class, 'index'])
            ->name('instructors.index');

        Route::post('/instructors', [InstructorController::class, 'store'])
            ->name('instructors.store');

        Route::get('/instructors/{instructor}', [InstructorController::class, 'show'])
            ->name('instructors.show');

        Route::put('/instructors/{instructor}', [InstructorController::class, 'update'])
            ->name('instructors.update');

        Route::patch('/instructors/{instructor}/status', [InstructorController::class, 'toggleStatus'])
            ->name('instructors.toggle-status');

        // Kelola Jadwal Kelas
        Route::get('/schedules', [ClassScheduleController::class, 'index'])
            ->name('schedules.index');

        Route::post('/schedules', [ClassScheduleController::class, 'store'])
            ->name('schedules.store');

        Route::get('/schedules/{schedule}', [ClassScheduleController::class, 'show'])
            ->name('schedules.show');

        Route::put('/schedules/{schedule}', [ClassScheduleController::class, 'update'])
            ->name('schedules.update');

        Route::patch('/schedules/{schedule}/status', [ClassScheduleController::class, 'toggleStatus'])
            ->name('schedules.toggle-status');
    });

    // Khusus Kasir
    Route::middleware('role:kasir')
    ->prefix('kasir')
    ->name('kasir.')
    ->group(function () {
        Route::get('/dashboard', function () {
            return view('dashboard');
        })->name('dashboard');

        // Pencatatan Absensi
        Route::get('/attendance', [AttendanceController::class, 'index'])
            ->name('attendance.index');

        Route::post('/attendance', [AttendanceController::class, 'store'])
            ->name('attendance.store');
    });

    // Khusus Owner
    Route::middleware('role:owner')
        ->prefix('owner')
        ->name('owner.')
        ->group(function () {
            Route::get('/dashboard', [OwnerDashboardController::class, 'index'])
                ->name('dashboard');
        });

    // Logout
    Route::post('/logout', [
        AuthenticatedSessionController::class,
        'destroy'
    ])->name('logout');
});