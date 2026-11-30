<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
Route::view('/about', 'about')->name('about');
Route::view('/about/company-profile', 'about.company-profile')->name('about.profile');
Route::view('/about/vision', 'about.vision')->name('about.vision');
Route::view('/about/md-message', 'about.message')->name('about.message');
Route::view('/about/management', 'about.management')->name('about.management');
Route::view('/about/sister-concern', 'about.sister-concern')->name('about.sister-concern');
Route::view('/about/video', 'about.video')->name('about.video');
Route::view('/services', 'services')->name('services');
Route::view('/products', 'products')->name('products');
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');
Route::view('/quality', 'quality')->name('quality');
Route::view('/compliance', 'compliance')->name('compliance');
Route::view('/innovation', 'innovation')->name('innovation');
Route::view('/career', 'career')->name('career');
Route::view('/sustainability', 'sustainability')->name('sustainability');

Route::get('/contact', [ContactController::class, 'show'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('contact.store');
