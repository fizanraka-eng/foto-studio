<?php

use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\Admin\PackageController as AdminPackageController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GalleryPublicController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PackageCatalogController;
use Illuminate\Support\Facades\Route;

// Halaman Publik Utama
Route::get('/', [HomeController::class, 'index'])->name('home');

// Katalog Paket Foto & Galeri Portofolio Publik
Route::get('/paket', [PackageCatalogController::class, 'index'])->name('packages.index');
Route::get('/paket/{slug}', [PackageCatalogController::class, 'show'])->name('packages.show');
Route::get('/galeri', [GalleryPublicController::class, 'index'])->name('galleries.index');

// Autentikasi (Guest)
Route::middleware('guest')->group(function (): void {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});

// Logout (Authenticated)
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Panel Admin (Khusus role:admin)
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function (): void {
        Route::resource('categories', AdminCategoryController::class)->except(['show']);
        Route::resource('packages', AdminPackageController::class)->except(['show']);
        Route::resource('galleries', AdminGalleryController::class)->except(['show']);
    });
