<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/about', [SiteController::class, 'about'])->name('about');
Route::view('/about/company-profile', 'about.company-profile')->name('about.profile');
Route::view('/about/vision', 'about.vision')->name('about.vision');
Route::view('/about/md-message', 'about.message')->name('about.message');
Route::view('/about/chairman-message', 'about.chairman-message')->name('about.chairman-message');
Route::view('/about/director-message', 'about.director-message')->name('about.director-message');
Route::get('/about/management', [SiteController::class, 'management'])->name('about.management');
Route::view('/about/sister-concern', 'about.sister-concern')->name('about.sister-concern');
Route::view('/about/video', 'about.video')->name('about.video');
Route::get('/services', [SiteController::class, 'services'])->name('services');
Route::get('/products', [ProductController::class, 'index'])->name('products');
Route::get('/products/{product:slug}', [ProductController::class, 'show'])->name('products.show');
Route::view('/quality', 'quality')->name('quality');
Route::view('/compliance', 'compliance')->name('compliance');
Route::get('/innovation', [SiteController::class, 'innovation'])->name('innovation');
Route::view('/career', 'career')->name('career');
Route::view('/sustainability', 'sustainability')->name('sustainability');

Route::get('/contact', [ContactController::class, 'show'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('contact.store');

Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::middleware('guest')->group(function (): void {
        Route::get('login', [Admin\AuthController::class, 'create'])->name('login');
        Route::post('login', [Admin\AuthController::class, 'store'])
            ->middleware('throttle:6,1')
            ->name('login.store');
    });

    Route::middleware('auth')->group(function (): void {
        Route::post('logout', [Admin\AuthController::class, 'destroy'])->name('logout');

        Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

        Route::get('profile', [Admin\ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('profile', [Admin\ProfileController::class, 'update'])->name('profile.update');

        Route::get('users', [Admin\UserController::class, 'index'])->name('users.index');
        Route::middleware('can:manage-admins')->group(function (): void {
            Route::get('users/create', [Admin\UserController::class, 'create'])->name('users.create');
            Route::post('users', [Admin\UserController::class, 'store'])->name('users.store');
            Route::delete('users/{user}', [Admin\UserController::class, 'destroy'])->name('users.destroy');
        });

        Route::patch('products/reorder', [Admin\ProductController::class, 'reorder'])->name('products.reorder');
        Route::resource('products', Admin\ProductController::class)->except('show');
        Route::delete('products/{product}/images/{image}', [Admin\ProductController::class, 'destroyImage'])
            ->name('products.images.destroy');

        Route::patch('services/reorder', [Admin\ServiceController::class, 'reorder'])->name('services.reorder');
        Route::resource('services', Admin\ServiceController::class)->except('show');

        Route::patch('team/reorder', [Admin\TeamMemberController::class, 'reorder'])->name('team.reorder');
        Route::resource('team', Admin\TeamMemberController::class)->except('show')->parameters(['team' => 'teamMember']);

        Route::resource('messages', Admin\ContactMessageController::class)
            ->only(['index', 'show', 'destroy'])
            ->parameters(['messages' => 'contactMessage']);
    });
});
