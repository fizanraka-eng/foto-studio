<?php

use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\Admin\PackageController as AdminPackageController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\GalleryPublicController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PackageCatalogController;
use App\Http\Controllers\ReviewController;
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

// Rute Terautentikasi
Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Sistem Booking / Reservasi & Riwayat Customer
    Route::get('/booking/saya', [BookingController::class, 'index'])->name('bookings.index');
    Route::get('/booking/buat', [BookingController::class, 'create'])->name('bookings.create');
    Route::redirect('/booking/create', '/booking/buat');
    Route::get('/booking/cek-slot', [BookingController::class, 'availableSlots'])->name('bookings.slots');
    Route::post('/booking', [BookingController::class, 'store'])->name('bookings.store');
    Route::get('/booking/{booking}', [BookingController::class, 'show'])->name('bookings.show');
    Route::patch('/booking/{booking}/batal', [BookingController::class, 'cancel'])->name('bookings.cancel');

    // Ulasan Pelanggan (hanya untuk booking completed milik sendiri)
    Route::post('/booking/{booking}/ulasan', [ReviewController::class, 'store'])->name('reviews.store');
});

// Panel Admin (Khusus role:admin)
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function (): void {
        Route::redirect('/', '/admin/dashboard');
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::resource('categories', AdminCategoryController::class)->except(['show']);
        Route::resource('packages', AdminPackageController::class)->except(['show']);
        Route::resource('galleries', AdminGalleryController::class)->except(['show']);

        Route::get('/bookings', [AdminBookingController::class, 'index'])->name('bookings.index');
        Route::patch('/bookings/{booking}/status', [AdminBookingController::class, 'updateStatus'])->name('bookings.status');
        Route::delete('/bookings/{booking}', [AdminBookingController::class, 'destroy'])->name('bookings.destroy');

        Route::get('/reviews', [AdminReviewController::class, 'index'])->name('reviews.index');
        Route::delete('/reviews/{review}', [AdminReviewController::class, 'destroy'])->name('reviews.destroy');
    });
