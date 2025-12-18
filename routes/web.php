<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\LanguageController;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/services', [PageController::class, 'services'])->name('services');
Route::get('/team', [PageController::class, 'team'])->name('team');
Route::get('/career', [PageController::class, 'career'])->name('career');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::get('/news', [NewsController::class, 'index'])->name('news.index');
Route::get('/news/{slug}', [NewsController::class, 'show'])->name('news.show');

Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
Route::post('/language/switch', [LanguageController::class, 'switch'])->name('language.switch');

Route::prefix('subsidiari')->group(function () {
    Route::get('/dicci-flux', [PageController::class, 'dicciFlux'])->name('subsidiaries.flux');
    Route::get('/dicci-impact', [PageController::class, 'dicciImpact'])->name('subsidiaries.impact');
    Route::get('/dicci-hub', [PageController::class, 'dicciHub'])->name('subsidiaries.hub');
    Route::get('/dicci-empyre', [PageController::class, 'dicciEmpyre'])->name('subsidiaries.empyre');
});

Route::prefix('produk')->group(function () {
    Route::get('/jus-arabic-gold', [PageController::class, 'productJusArabicGold'])->name('products.jus-arabic-gold');
    Route::get('/arabic-gold-massage', [PageController::class, 'productArabicGoldMassage'])->name('products.arabic-gold-massage');
    Route::get('/kurma-mariami', [PageController::class, 'productKurmaMariami'])->name('products.kurma-mariami');
});
