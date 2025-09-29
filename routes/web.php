<?php

use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\NewsController;
use App\Http\Controllers\Frontend\ContactController;
use App\Http\Controllers\Frontend\PpdbController;
use App\Http\Controllers\Frontend\FaqController;
use App\Http\Controllers\Frontend\GalleryController;
use App\Http\Controllers\Frontend\SchoolProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

// News Routes
Route::get('/news', [NewsController::class, 'index'])->name('news.index');
Route::get('/news/{slug}', [NewsController::class, 'show'])->name('news.show');

// School Profile Route
Route::get('/profile', [SchoolProfileController::class, 'index'])->name('profile.index');

// FAQ Route
Route::get('/faq', [FaqController::class, 'index'])->name('faq.index');

// Contact Routes
Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

// PPDB Route
Route::get('/ppdb', [PpdbController::class, 'index'])->name('ppdb.index');

// Gallery Route
Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery.index');

// 3D Explore Route
Route::get('/3d-explore', function () {
    return view('three.explore');
})->name('explore.3d');