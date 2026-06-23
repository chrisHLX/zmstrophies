<?php

use App\Http\Controllers\CatalogueController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\CatalogueController as AdminCatalogueController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Sitemap
Route::get('/sitemap.xml', function () {
    $catalogues = \App\Models\Catalogue::orderBy('sort_order')->get();
    return response()
        ->view('sitemap', compact('catalogues'))
        ->header('Content-Type', 'application/xml');
})->name('sitemap');

// Public
Route::get('/',                         [HomeController::class, 'index'])->name('home');
Route::get('/our-catalogues',           [CatalogueController::class, 'index'])->name('catalogues.index');
Route::get('/our-catalogues/{slug}',    [CatalogueController::class, 'show'])->name('catalogues.show');
Route::get('/about',                    fn() => view('about'))->name('about');
Route::get('/contact',                  [ContactController::class, 'index'])->name('contact');
Route::post('/contact',                 [ContactController::class, 'store'])->name('contact.store');

// Auth (Breeze)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin (authenticated)
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/catalogues',                   [AdminCatalogueController::class, 'index'])->name('catalogues.index');
    Route::get('/catalogues/{catalogue}/edit',  [AdminCatalogueController::class, 'edit'])->name('catalogues.edit');
    Route::post('/catalogues/{catalogue}',      [AdminCatalogueController::class, 'update'])->name('catalogues.update');
    Route::delete('/catalogues/{catalogue}',    [AdminCatalogueController::class, 'destroy'])->name('catalogues.destroy');
});

require __DIR__.'/auth.php';
