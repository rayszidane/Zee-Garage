<?php

use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\CompanyProfileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\GarageCrudController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GarageController;
use Illuminate\Support\Facades\Route;

/**
 * Halaman Publik Company Profile "Zee Garage"
 */
Route::get('/', [GarageController::class, 'home'])->name('home');
Route::get('/about', [GarageController::class, 'about'])->name('about');
Route::get('/lokasi', [GarageController::class, 'index'])->name('lokasi.index');
Route::get('/lokasi/{id}', [GarageController::class, 'show'])->name('lokasi.show');
Route::get('/artikel/{slug}', [GarageController::class, 'articleShow'])->name('article.show');
Route::get('/contact', [GarageController::class, 'contact'])->name('contact');
Route::post('/contact', [GarageController::class, 'contactSend'])->name('contact.send');

/**
 * Authentication Manual (Session + Hash, tanpa Breeze/UI/Jetstream/Fortify)
 */
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/**
 * Panel Administrator (Dilindungi Middleware admin.auth)
 */
Route::prefix('admin')
    ->name('admin.')
    ->middleware('admin.auth')
    ->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // CRUD Data Cabang / Lokasi + Export PDF
        Route::get('/garages/export-pdf', [GarageCrudController::class, 'exportPdf'])->name('garages.export-pdf');
        Route::resource('garages', GarageCrudController::class)->except(['show']);

        // CRUD Artikel / Berita
        Route::resource('articles', ArticleController::class)->except(['show']);

        // CRUD Profil Perusahaan
        Route::get('/profile', [CompanyProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [CompanyProfileController::class, 'update'])->name('profile.update');

        // CRUD Produk / Layanan
        Route::resource('services', ServiceController::class)->except(['show']);

        // CRUD Galeri
        Route::resource('galleries', GalleryController::class)->except(['show']);
    });
