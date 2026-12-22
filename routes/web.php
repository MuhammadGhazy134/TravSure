<?php

use App\Http\Controllers\Auth\BuyerRegistrationController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Buyer\BookingController;
use App\Http\Controllers\Buyer\DashboardController as BuyerDashboardController;
use App\Http\Controllers\Buyer\MyBookingController;
use App\Http\Controllers\Buyer\PaymentController;
use App\Http\Controllers\Buyer\SyaratKetentuanController;
use App\Http\Controllers\Buyer\TravelSearchController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\Seller\SellerDashboardController;
use App\Http\Controllers\TestimoniController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\NotificationController;

/*
|--------------------------------------------------------------------------
| Halaman Awal TravSure
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('buyer.dashboard');
});


Route::view('/buyer/login', 'buyer.login')->name('buyer.login');
Route::get('/buyer/faq', [FaqController::class, 'index'])
    ->name('buyer.faq');
Route::get('/buyer/help', [FaqController::class, 'help'])
    ->name('buyer.help');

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

Route::get('/buyer/travel', [TravelSearchController::class, 'cariJadwal'])
    ->name('buyer.travel.index');

Route::middleware('auth:buyer')
    ->prefix('buyer')
    ->name('buyer.')
    ->group(function (): void {
        Route::get('/booking/{jadwal}/detail', [TravelSearchController::class, 'detailJadwal'])
            ->name('booking.detail');

        Route::get('/booking/{jadwal}/seats', [BookingController::class, 'pilihKursi'])
            ->name('booking.seats');

        Route::post('/booking/{jadwal}/seats', [BookingController::class, 'simpanKursiTerpilih'])
            ->name('booking.seats.store');

        Route::get('/booking/{jadwal}/passenger', [BookingController::class, 'passenger'])
            ->name('booking.passenger');

        Route::post('/booking/{jadwal}', [BookingController::class, 'simpanPemesanan'])
            ->name('booking.store');

        Route::get('/booking/{pemesanan}/payment', [BookingController::class, 'halamanPembayaran'])
            ->name('booking.payment');

        Route::post('/booking/{pemesanan}/payment', [PaymentController::class, 'prosesPembayaran'])
            ->name('booking.pay');

        Route::get('/booking/{pemesanan}/success', [PaymentController::class, 'success'])
            ->name('booking.success');

        Route::get('/bookings', [MyBookingController::class, 'index'])
            ->name('bookings.index');
    });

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
| Buyer - Melihat Notifikasi Buyer
|--------------------------------------------------------------------------
*/

Route::middleware('auth:buyer')->group(function (): void {
    Route::get('/buyer/notifications', [
        NotificationController::class,
        'buyerIndex',
    ])->name('buyer.notifications');
});

/*
|--------------------------------------------------------------------------
| Seller - Melihat Notifikasi Seller
|--------------------------------------------------------------------------
*/

Route::middleware('auth:seller')->group(function (): void {
    Route::get('/seller/notifications', [
        NotificationController::class,
        'sellerIndex',
    ])->name('seller.notifications');
});

/*
|--------------------------------------------------------------------------
| Buyer - Melihat Testimoni & Memberikan Testimoni (Rafi)
|--------------------------------------------------------------------------
*/

Route::get('/testimoni', [
    TestimoniController::class,
    'tampilkanTestimoni',
])->name('buyer.testimoni.index');

Route::middleware('auth:buyer')->group(function (): void {
    Route::get('/testimoni/tulis', [
        TestimoniController::class,
        'aktifkanKolomPengisian',
    ])->name('buyer.testimoni.create');

    Route::post('/testimoni', [
        TestimoniController::class,
        'simpanTestimoni',
    ])->name('buyer.testimoni.store');
});

/*
|--------------------------------------------------------------------------
| Buyer - Melihat Syarat dan Ketentuan (Rafi)
|--------------------------------------------------------------------------
*/

Route::get('/syarat-ketentuan', [
    SyaratKetentuanController::class,
    'tampilkanSyaratKetentuan',
])->name('buyer.syarat-ketentuan');

/*
|--------------------------------------------------------------------------
| Seller - Mengelola Testimoni (Rafi)
|--------------------------------------------------------------------------
*/

Route::get('/seller/testimoni', [
    TestimoniController::class,
    'getAllTestimoni',
])->name('seller.testimoni.index');

Route::get('/seller/testimoni/{id}', [
    TestimoniController::class,
    'getDetailTestimoni',
])->whereNumber('id')->name('seller.testimoni.show');

Route::post('/seller/testimoni/{id}/draft', [
    FeedbackController::class,
    'saveDraft',
])->whereNumber('id')->name('seller.testimoni.draft');

Route::post('/seller/testimoni/{id}/feedback', [
    FeedbackController::class,
    'submitFeedback',
])->whereNumber('id')->name('seller.testimoni.feedback');

// Link lama /preview/... di halaman lain diarahkan ke halaman yang sudah dinamis.
Route::redirect('/preview/buyer/reviews/index', '/testimoni');
Route::redirect('/preview/buyer/reviews/write', '/testimoni/tulis');
Route::redirect('/preview/buyer/terms/index', '/syarat-ketentuan');
Route::redirect('/preview/seller/reviews/index', '/seller/testimoni');
Route::redirect('/preview/seller/reviews/detail', '/seller/testimoni');
Route::redirect('/preview/buyer/notifications/index', '/buyer/notifications');
Route::redirect('/preview/seller/notifications/index', '/seller/notifications');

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