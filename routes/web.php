<?php

use App\Http\Controllers\Buyer\TravelSearchController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\BuyerRegistrationController;
use App\Http\Controllers\Auth\LoginController;

use App\Http\Controllers\Buyer\DashboardController
    as BuyerDashboardController;

use App\Http\Controllers\Seller\SellerDashboardController;

/*
|--------------------------------------------------------------------------
| Halaman Awal TravSure
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('buyer.dashboard');
});

/*
|--------------------------------------------------------------------------
| Splash Screen
|--------------------------------------------------------------------------
*/

Route::view('/buyer/splash', 'buyer.splash')
    ->name('buyer.splash');

/*
|--------------------------------------------------------------------------
| Buyer - Melakukan Pemesanan Travel
|--------------------------------------------------------------------------
*/

Route::get('/buyer/travel', [TravelSearchController::class, 'index'])
    ->name('buyer.travel.index');

/*
|--------------------------------------------------------------------------
| Buyer - UC-01 Membuat Akun Baru
|--------------------------------------------------------------------------
*/

Route::get('/buyer/register', [
    BuyerRegistrationController::class,
    'showRegistrationForm',
])->name('buyer.register');

Route::post('/buyer/register', [
    BuyerRegistrationController::class,
    'register',
])->middleware('throttle:10,1')
    ->name('buyer.register.store');

/*
|--------------------------------------------------------------------------
| Buyer - UC-02 Melakukan Login
|--------------------------------------------------------------------------
*/

Route::get('/buyer/login', [
    LoginController::class,
    'showBuyerLogin',
])->name('buyer.login');

Route::post('/buyer/login', [
    LoginController::class,
    'loginBuyer',
])->middleware('throttle:5,1')
    ->name('buyer.login.authenticate');

Route::post('/buyer/logout', [
    LoginController::class,
    'logoutBuyer',
])->name('buyer.logout');

/*
|--------------------------------------------------------------------------
| Buyer - UC-13 Melihat Dashboard
|--------------------------------------------------------------------------
*/

Route::get('/buyer/dashboard', [
    BuyerDashboardController::class,
    'showDashboard',
])->name('buyer.dashboard');

/*
|--------------------------------------------------------------------------
| Seller - UC-02 Melakukan Login
|--------------------------------------------------------------------------
*/

Route::get('/seller/login', [
    LoginController::class,
    'showSellerLogin',
])->name('seller.login');

Route::post('/seller/login', [
    LoginController::class,
    'loginSeller',
])->middleware('throttle:5,1')
    ->name('seller.login.authenticate');

Route::post('/seller/logout', [
    LoginController::class,
    'logoutSeller',
])->name('seller.logout');

/*
|--------------------------------------------------------------------------
| Seller - UC-20 Melihat Dashboard
|--------------------------------------------------------------------------
*/

Route::get('/seller/dashboard', [
    SellerDashboardController::class,
    'showSellerDashboard',
])->name('seller.dashboard');

/*
|--------------------------------------------------------------------------
| Preview Views TravSure
|--------------------------------------------------------------------------
| Khusus development lokal.
*/

if (app()->environment('local')) {

    Route::get('/preview/{path}', function (string $path) {

        $viewName = str_replace('/', '.', $path);

        abort_unless(view()->exists($viewName), 404);

        return view($viewName);

    })->where('path', '(?:buyer|seller)/[a-z0-9/_-]+');

}
