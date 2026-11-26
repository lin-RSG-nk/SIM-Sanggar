<?php

use App\Http\Controllers\Kasir\AttendanceController;
use App\Http\Controllers\Admin\StudioClassController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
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
            Route::get('/dashboard', function () {
                return view('dashboard');
            })->name('dashboard');
        });

    // Logout
    Route::post('/logout', [
        AuthenticatedSessionController::class,
        'destroy'
    ])->name('logout');
});