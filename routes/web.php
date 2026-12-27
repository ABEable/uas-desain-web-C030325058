<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\TourPackageController as AdminTourPackageController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PublicTourPackageController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/paket-wisata', [PublicTourPackageController::class, 'index'])->name('packages.index');
Route::get('/paket-wisata/{tourPackage:slug}', [PublicTourPackageController::class, 'show'])->name('packages.show');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->name('login.store');
});

Route::post('/logout', [AuthController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin,editor'])
    ->group(function (): void {
        Route::get('/', DashboardController::class)->name('dashboard');
        Route::resource('paket-wisata', AdminTourPackageController::class)
            ->parameters(['paket-wisata' => 'tourPackage'])
            ->except(['show'])
            ->names('packages');

        Route::resource('users', UserController::class)
            ->except(['show'])
            ->middleware('role:admin');
    });
