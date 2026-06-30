<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\TanamanController as FrontendTanamanController;
use App\Http\Controllers\Backend\DashboardController;
use App\Http\Controllers\Backend\TanamanController as BackendTanamanController;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES (Halaman yang dapat diakses tanpa login)
|--------------------------------------------------------------------------
*/

// Homepage
Route::get('/', [HomeController::class, 'index'])->name('home');

// Halaman daftar tanaman
Route::get('/tanaman', [FrontendTanamanController::class, 'index'])->name('tanaman.daftar');

// Detail tanaman
Route::get('/tanaman/{tanamanKebun}', [FrontendTanamanController::class, 'show'])->name('tanaman.detail');

/*
|--------------------------------------------------------------------------
| AUTHENTICATION ROUTES (Login/Logout)
|--------------------------------------------------------------------------
*/

// Halaman login
Route::get('/login', [LoginController::class, 'showLogin'])->name('login');

// Proses login
Route::post('/login', [LoginController::class, 'login'])->name('login.process');

// Proses logout (hanya untuk yang sudah login)
Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES (Halaman yang hanya bisa diakses setelah login)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth.manual'])->prefix('admin')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Export PDF
    Route::get('/tanaman/export/pdf', [BackendTanamanController::class, 'exportPDF'])->name('tanaman.export.pdf');

    // Resource routes untuk CRUD tanaman
    Route::resource('tanaman', BackendTanamanController::class, [
        'names' => [
            'index' => 'tanaman.index',
            'create' => 'tanaman.create',
            'store' => 'tanaman.store',
            'show' => 'tanaman.show',
            'edit' => 'tanaman.edit',
            'update' => 'tanaman.update',
            'destroy' => 'tanaman.destroy',
        ],
    ]);
});
