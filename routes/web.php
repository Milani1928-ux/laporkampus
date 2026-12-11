<?php

use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ComplaintManagementController;
use App\Http\Controllers\Pelapor\ComplaintController as PelaporComplaintController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\StaffDashboardController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route(Auth::user()->dashboardRoute());
    }

    return view('welcome');
})->name('home');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.authenticate');

    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::middleware('role:admin')
        ->prefix('admin')
        ->name('admin.')
        ->group(function (): void {
            Route::get('/dashboard', [StaffDashboardController::class, 'admin'])->name('dashboard');
            Route::resource('categories', AdminCategoryController::class)->except(['show']);
            Route::patch('users/{user}/toggle-status', [AdminUserController::class, 'toggleStatus'])->name('users.toggle-status');
            Route::patch('users/{user}/reset-password', [AdminUserController::class, 'resetPassword'])->name('users.reset-password');
            Route::resource('users', AdminUserController::class)->except(['show']);
        });

    Route::middleware('role:petugas')
        ->prefix('petugas')
        ->name('petugas.')
        ->group(function (): void {
            Route::get('/dashboard', [StaffDashboardController::class, 'petugas'])->name('dashboard');
        });

    Route::middleware('role:admin,petugas')->group(function (): void {
        Route::get('/complaints', [ComplaintManagementController::class, 'index'])->name('complaints.index');
        Route::get('/complaints/{complaint}', [ComplaintManagementController::class, 'show'])->name('complaints.show');
        Route::patch('/complaints/{complaint}/status', [ComplaintManagementController::class, 'updateStatus'])->name('complaints.status');
        Route::post('/complaints/{complaint}/respond', [ComplaintManagementController::class, 'respond'])->name('complaints.respond');

        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/export-pdf', [ReportController::class, 'exportPdf'])->name('reports.export-pdf');
    });

    Route::middleware('role:pelapor')
        ->prefix('pelapor')
        ->name('pelapor.')
        ->group(function (): void {
            Route::get('/dashboard', [PelaporComplaintController::class, 'dashboard'])->name('dashboard');
            Route::get('/complaints/create', [PelaporComplaintController::class, 'create'])->name('complaints.create');
            Route::post('/complaints', [PelaporComplaintController::class, 'store'])->name('complaints.store');
            Route::get('/complaints/{complaint}', [PelaporComplaintController::class, 'show'])->name('complaints.show');
            Route::post('/complaints/{complaint}/reply', [PelaporComplaintController::class, 'reply'])->name('complaints.reply');
            Route::get('/complaints/{complaint}/print', [PelaporComplaintController::class, 'print'])->name('complaints.print');
        });
});
