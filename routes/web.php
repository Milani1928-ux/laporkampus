<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Pelapor\ComplaintController as PelaporComplaintController;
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
            Route::view('/dashboard', 'admin.dashboard')->name('dashboard');
        });

    Route::middleware('role:petugas')
        ->prefix('petugas')
        ->name('petugas.')
        ->group(function (): void {
            Route::view('/dashboard', 'petugas.dashboard')->name('dashboard');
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
