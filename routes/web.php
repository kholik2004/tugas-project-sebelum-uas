<?php

use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\FleetController as AdminFleetController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\Admin\ProfileController as AdminProfileController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\ContentController;
use App\Http\Controllers\MobilController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'page.home')->name('home');
Route::get('/profil', [ContentController::class, 'profile'])->name('profile');
Route::get('/berita', [ContentController::class, 'articles'])->name('berita');
Route::get('/berita/{article:slug}', [ContentController::class, 'article'])->name('berita.show');
Route::get('/galeri', [ContentController::class, 'gallery'])->name('galeri');
Route::get('/armada', [MobilController::class, 'index'])->name('armada');
Route::get('/armada/{mobil}', [MobilController::class, 'show'])->name('armada.show');
Route::view('/kontak', 'page.contact')->name('contact');

Route::get('/admin/login', [AdminAuthController::class, 'create'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'store'])->middleware('throttle:5,1')->name('admin.login.store');
Route::post('/admin/logout', [AdminAuthController::class, 'destroy'])->middleware('admin.session')->name('admin.logout');

Route::prefix('admin')->name('admin.')->middleware('admin.session')->group(function (): void {
    Route::get('/', AdminDashboardController::class)->name('dashboard');
    Route::resource('armada', AdminFleetController::class)->parameters(['armada' => 'mobil'])->except(['show']);
    Route::resource('artikel', AdminArticleController::class)->except(['show']);
    Route::resource('galeri', AdminGalleryController::class)->except(['show']);
    Route::resource('profil-perusahaan', AdminProfileController::class)
        ->parameters(['profil-perusahaan' => 'profil'])
        ->names('profil')
        ->except(['show']);
    Route::get('/laporan/armada.pdf', [AdminReportController::class, 'fleet'])->name('laporan.armada');
});
