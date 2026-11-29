<?php

use App\Http\Controllers\Kasir\AttendanceController;
use App\Http\Controllers\Kasir\MemberController as KasirMemberController;
use App\Http\Controllers\Kasir\MembershipTransactionController;
use App\Http\Controllers\Kasir\PayPerClassTransactionController;
use App\Http\Controllers\Admin\ClassRateController;
use App\Http\Controllers\Admin\ClassScheduleController;
use App\Http\Controllers\Admin\InstructorCompensationRuleController;
use App\Http\Controllers\Admin\InstructorController;
use App\Http\Controllers\Admin\MemberController as AdminMemberController;
use App\Http\Controllers\Admin\MembershipPackageController;
use App\Http\Controllers\Admin\StudioClassController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Owner\DashboardController as OwnerDashboardController;
use App\Http\Controllers\Owner\ReportController as OwnerReportController;
use App\Http\Controllers\ProfileController;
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

        // Kelola Data Member
        Route::get('/members', [AdminMemberController::class, 'index'])
            ->name('members.index');

        Route::post('/members', [AdminMemberController::class, 'store'])
            ->name('members.store');

        Route::get('/members/{member}', [AdminMemberController::class, 'show'])
            ->name('members.show');

        Route::put('/members/{member}', [AdminMemberController::class, 'update'])
            ->name('members.update');

        Route::patch('/members/{member}/status', [AdminMemberController::class, 'toggleStatus'])
            ->name('members.toggle-status');

        // Kelola Paket Membership
        Route::get('/packages', [MembershipPackageController::class, 'index'])
            ->name('packages.index');

        Route::post('/packages', [MembershipPackageController::class, 'store'])
            ->name('packages.store');

        Route::get('/packages/{package}', [MembershipPackageController::class, 'show'])
            ->name('packages.show');

        Route::put('/packages/{package}', [MembershipPackageController::class, 'update'])
            ->name('packages.update');

        Route::patch('/packages/{package}/status', [MembershipPackageController::class, 'toggleStatus'])
            ->name('packages.toggle-status');

        // Kelola Tarif Pay-Per-Class
        Route::get('/rates', [ClassRateController::class, 'index'])
            ->name('rates.index');

        Route::post('/rates', [ClassRateController::class, 'store'])
            ->name('rates.store');

        Route::get('/rates/{rate}', [ClassRateController::class, 'show'])
            ->name('rates.show');

        Route::put('/rates/{rate}', [ClassRateController::class, 'update'])
            ->name('rates.update');

        Route::patch('/rates/{rate}/status', [ClassRateController::class, 'toggleStatus'])
            ->name('rates.toggle-status');

        // Kelola Aturan Honor Instruktur
        Route::get('/compensation-rules', [InstructorCompensationRuleController::class, 'index'])
            ->name('compensation-rules.index');

        Route::post('/compensation-rules', [InstructorCompensationRuleController::class, 'store'])
            ->name('compensation-rules.store');

        Route::get('/compensation-rules/{rule}', [InstructorCompensationRuleController::class, 'show'])
            ->name('compensation-rules.show');

        Route::put('/compensation-rules/{rule}', [InstructorCompensationRuleController::class, 'update'])
            ->name('compensation-rules.update');

        Route::patch('/compensation-rules/{rule}/status', [InstructorCompensationRuleController::class, 'toggleStatus'])
            ->name('compensation-rules.toggle-status');

        // Kelola Pengguna
        Route::get('/users', [AdminUserController::class, 'index'])
            ->name('users.index');

        Route::post('/users', [AdminUserController::class, 'store'])
            ->name('users.store');

        Route::get('/users/{user}', [AdminUserController::class, 'show'])
            ->name('users.show');

        Route::put('/users/{user}', [AdminUserController::class, 'update'])
            ->name('users.update');

        Route::patch('/users/{user}/password', [AdminUserController::class, 'resetPassword'])
            ->name('users.reset-password');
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

        // Data Member (Kasir)
        Route::get('/members', [KasirMemberController::class, 'index'])
            ->name('members.index');

        Route::post('/members', [KasirMemberController::class, 'store'])
            ->name('members.store');

        Route::get('/members/{member}', [KasirMemberController::class, 'show'])
            ->name('members.show');

        Route::put('/members/{member}', [KasirMemberController::class, 'update'])
            ->name('members.update');

        // Transaksi Membership
        Route::get('/transactions/membership', [MembershipTransactionController::class, 'index'])
            ->name('transactions.membership.index');

        Route::post('/transactions/membership', [MembershipTransactionController::class, 'store'])
            ->name('transactions.membership.store');

        Route::get('/transactions/membership/{transaction}', [MembershipTransactionController::class, 'show'])
            ->name('transactions.membership.show');

        Route::patch('/transactions/membership/{transaction}/confirm', [MembershipTransactionController::class, 'confirmPayment'])
            ->name('transactions.membership.confirm');

        // Transaksi Pay-Per-Class
        Route::get('/transactions/ppc', [PayPerClassTransactionController::class, 'index'])
            ->name('transactions.ppc.index');

        Route::post('/transactions/ppc', [PayPerClassTransactionController::class, 'store'])
            ->name('transactions.ppc.store');

        Route::get('/transactions/ppc/{transaction}', [PayPerClassTransactionController::class, 'show'])
            ->name('transactions.ppc.show');

        Route::patch('/transactions/ppc/{transaction}/confirm', [PayPerClassTransactionController::class, 'confirmPayment'])
            ->name('transactions.ppc.confirm');
    });

    // Khusus Owner
    Route::middleware('role:owner')
        ->prefix('owner')
        ->name('owner.')
        ->group(function () {
            Route::get('/dashboard', [OwnerDashboardController::class, 'index'])
                ->name('dashboard');

            Route::get('/reports', [OwnerReportController::class, 'index'])
                ->name('reports.index');
        });

    // Profil Akun (Semua Role Terautentikasi)
    Route::get('/profile', [ProfileController::class, 'show'])
        ->name('profile.show');

    Route::put('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])
        ->name('profile.password');

    // Logout
    Route::post('/logout', [
        AuthenticatedSessionController::class,
        'destroy'
    ])->name('logout');
});