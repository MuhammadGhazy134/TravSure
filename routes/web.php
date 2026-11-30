
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;

/*
|--------------------------------------------------------------------------
| Buyer Dashboard
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('buyer.home');
});

/*
|--------------------------------------------------------------------------
| Buyer Authentication
|--------------------------------------------------------------------------
*/

Route::view('/buyer/login', 'buyer.login')
    ->name('buyer.login');

Route::get('/buyer/register', [
    RegisterController::class,
    'showRegistrationForm',
])->name('buyer.register');

Route::post('/buyer/register', [
    RegisterController::class,
    'register',
])->middleware('throttle:10,1')
    ->name('buyer.register.store');

/*
|--------------------------------------------------------------------------
| Preview Views TravSure
|--------------------------------------------------------------------------
*/

if (app()->environment('local')) {

    Route::get('/preview/{path}', function (string $path) {

        $viewName = str_replace('/', '.', $path);

        abort_unless(view()->exists($viewName), 404);

        return view($viewName);

    })->where('path', '(?:buyer|seller)/[a-z0-9/_-]+');

}