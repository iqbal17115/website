<?php

use App\Http\Controllers\Backend\CategoryController;
use App\Http\Controllers\Backend\CertificateClientController;
use App\Http\Controllers\Backend\ProductController as BackendProductController;
use App\Http\Controllers\Backend\SettingController;
use App\Http\Controllers\Backend\SliderController;
use App\Http\Controllers\Backend\TeamController as BackendTeamController;
use App\Http\Controllers\Frontend\TeamController;
use App\Http\Controllers\Frontend\AboutController;
use App\Http\Controllers\Frontend\ClientController;
use App\Http\Controllers\Frontend\ContactController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\NewsLetterController;
use App\Http\Controllers\Frontend\ProductController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', HomeController::class)->name('home');


Route::get('about-us', AboutController::class)->name('about-us');

Route::controller(ProductController::class)->group(function () {
    Route::get('products/{name}', 'list')->name('products.list');
    Route::get('product-details/{name}', 'show')->name('product.details');
});

Route::get('team', TeamController::class)->name('team');

Route::get('contact', ContactController::class)->name('contact');

Route::get('news-letter', NewsLetterController::class)->name('news-letter');

Route::get('client', ClientController::class)->name('client');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::prefix("admin")->middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::controller(SliderController::class)->group(function () {
        Route::get('sliders', 'index')->name('sliders.index');
        Route::get('sliders/create', 'create')->name('sliders.create');
        Route::post('sliders', 'store')->name('sliders.store');
        Route::get('sliders/{slider}', 'show')->name('sliders.show');
        Route::get('sliders/{slider}/edit', 'edit')->name('sliders.edit');
        Route::put('sliders/{slider}', 'update')->name('sliders.update');
        Route::delete('sliders/{slider}', 'destroy')->name('sliders.destroy');
    });

    Route::controller(CategoryController::class)->group(function () {
        Route::get('categories', 'index')->name('categories.index');
        Route::get('categories/create', 'create')->name('categories.create');
        Route::post('categories', 'store')->name('categories.store');
        Route::get('categories/{category}', 'show')->name('categories.show');
        Route::get('categories/{category}/edit', 'edit')->name('categories.edit');
        Route::put('categories/{category}', 'update')->name('categories.update');
        Route::delete('categories/{category}', 'destroy')->name('categories.destroy');
    });

    /**
     * Setting
     */
    Route::controller(SettingController::class)->group(function () {
        Route::get('setting', 'index')->name('setting.index');
        Route::post('setting/store', 'store')->name('setting.store');
    });

    /**
     * Team
     */
    Route::controller(BackendTeamController::class)->group(function () {
        Route::get('teams', 'index')->name('teams.index');
        Route::get('teams/create', 'create')->name('teams.create');
        Route::post('teams', 'store')->name('teams.store');
        Route::get('teams/{team}', 'show')->name('teams.show');
        Route::get('teams/{team}/edit', 'edit')->name('teams.edit');
        Route::put('teams/{team}', 'update')->name('teams.update');
        Route::delete('teams/{team}', 'destroy')->name('teams.destroy');
    });

    /**
     * Product
     */
    Route::controller(BackendProductController::class)->group(function () {
        Route::get('products', 'index')->name('products.index');
        Route::get('products/create', 'create')->name('products.create');
        Route::post('products', 'store')->name('products.store');
        Route::get('products/{product}', 'show')->name('products.show');
        Route::get('products/{product}/edit', 'edit')->name('products.edit');
        Route::put('products/{product}', 'update')->name('products.update');
        Route::delete('products/{product}', 'destroy')->name('products.destroy');
    });

    /**
     * Certificate/Client
     */
    Route::controller(CertificateClientController::class)->group(function () {
        Route::get('/certificate_clients', 'index')->name('certificate_clients.index');
        Route::get('/certificate_clients/create', 'create')->name('certificate_clients.create');
        Route::post('/certificate_clients', 'store')->name('certificate_clients.store');
        Route::get('/certificate_clients/{certificateClient}', 'show')->name('certificate_clients.show');
        Route::get('/certificate_clients/{certificateClient}/edit', 'edit')->name('certificate_clients.edit');
        Route::put('/certificate_clients/{certificateClient}', 'update')->name('certificate_clients.update');
        Route::delete('/certificate_clients/{certificateClient}', 'destroy')->name('certificate_clients.destroy');
    });
});

require __DIR__ . '/auth.php';
