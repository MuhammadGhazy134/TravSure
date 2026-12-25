<?php

use App\Http\Controllers\Auth\BuyerRegistrationController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Buyer\BookingController;
use App\Http\Controllers\Buyer\DashboardController as BuyerDashboardController;
use App\Http\Controllers\Buyer\DriverTrackingController;
use App\Http\Controllers\Buyer\MyBookingController;
use App\Http\Controllers\Buyer\PaymentController;
use App\Http\Controllers\Buyer\RescheduleController;
use App\Http\Controllers\Buyer\SyaratKetentuanController;
use App\Http\Controllers\Buyer\TravelSearchController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProsesPermintaanPembukaanCaraPembayaran;
use App\Http\Controllers\ProsesPermintaanPembukaanCaraPemesanan;
use App\Http\Controllers\ProsesPermintaanPembukaanCaraReschedule;
use App\Http\Controllers\ProsesPermintaanPembukaanTampilanPusatBantuan;
use App\Http\Controllers\ProsesPilihanSaluranKontak;
use App\Http\Controllers\Seller\OrderController as SellerOrderController;
use App\Http\Controllers\Seller\SellerDashboardController;
use App\Http\Controllers\TestimoniController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman Awal TravSure
|--------------------------------------------------------------------------
*/

## Dikerjakan oleh Muhammad Ghazy (134)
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
| Buyer - Pusat Bantuan, Cara Pemesanan/Reschedule/Pembayaran,
|         Menghubungi Customer Service
| Dikerjakan oleh: Raffly Faizal Altariq - 5026241158
|--------------------------------------------------------------------------
*/

Route::get('/buyer/faq', [
    ProsesPermintaanPembukaanTampilanPusatBantuan::class,
    'memprosesTampilanPusatBantuan',
])->name('buyer.faq');

Route::get('/buyer/faq/pemesanan', [
    ProsesPermintaanPembukaanCaraPemesanan::class,
    'memprosesTampilanPusatBantuanCaraPemesanan',
])->name('buyer.faq.pemesanan');

Route::get('/buyer/faq/reschedule', [
    ProsesPermintaanPembukaanCaraReschedule::class,
    'memprosesTampilanPusatBantuanCaraReschedule',
])->name('buyer.faq.reschedule');

Route::get('/buyer/faq/pembayaran', [
    ProsesPermintaanPembukaanCaraPembayaran::class,
    'memprosesTampilanPusatBantuanCaraPembayaran',
])->name('buyer.faq.pembayaran');

// Kontak CS dipindah ke halaman Pusat Bantuan, jadi /buyer/help lama di-redirect.
Route::redirect('/buyer/help', '/buyer/faq');

Route::get('/buyer/help/whatsapp', [
    ProsesPilihanSaluranKontak::class,
    'memprosesSaluranKontakWhatsapp',
])->name('buyer.help.whatsapp');

Route::get('/buyer/help/email', [
    ProsesPilihanSaluranKontak::class,
    'memprosesSaluranKontakEmail',
])->name('buyer.help.email');

Route::get('/buyer/help/telepon', [
    ProsesPilihanSaluranKontak::class,
    'memprosesSaluranKontakTelepon',
])->name('buyer.help.telepon');

/*
|--------------------------------------------------------------------------
| Buyer & Seller - Melihat Notifikasi
| Dikerjakan oleh: Raffly Faizal Altariq - 5026241158
|--------------------------------------------------------------------------
*/

Route::get('/buyer/notifications', [
    NotificationController::class,
    'teruskanPermintaanAmbilDaftarNotifikasi',
])->defaults('aktor', 'buyer')->name('buyer.notifications');

Route::get('/seller/notifications', [
    NotificationController::class,
    'teruskanPermintaanAmbilDaftarNotifikasi',
])->defaults('aktor', 'seller')->name('seller.notifications');

/*
|--------------------------------------------------------------------------
| Buyer - Melakukan Pemesanan Travel
|--------------------------------------------------------------------------
*/

## Dikerjakan oleh Muhammad Ghazy (134)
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
| Buyer - Reschedule, Melacak Perjalanan & Menghubungi Driver
|--------------------------------------------------------------------------
*/

## Dikerjakan oleh Muhammad Ghazy (134)
Route::middleware('auth:buyer')
    ->prefix('buyer')
    ->name('buyer.')
    ->group(function (): void {
        Route::get('/reschedule/{pemesanan}', [
            RescheduleController::class,
            'bukaFormulirReschedule',
        ])->name('reschedule.create');

        Route::post('/reschedule/{pemesanan}/ketersediaan', [
            RescheduleController::class,
            'kirimKriteriaJadwalBaru',
        ])->name('reschedule.search');

        Route::post('/reschedule/{pemesanan}/biaya', [
            RescheduleController::class,
            'tampilkanDetailBiayaReschedule',
        ])->name('reschedule.price');

        Route::post('/reschedule/{pemesanan}/konfirmasi', [
            RescheduleController::class,
            'tampilkanKonfirmasiReschedule',
        ])->name('reschedule.confirm');

        Route::post('/reschedule/{pemesanan}', [
            RescheduleController::class,
            'simpanPengajuanReschedule',
        ])->name('reschedule.store');

        Route::get('/reschedule/hasil/{reschedule}/berhasil', [
            RescheduleController::class,
            'tampilkanRescheduleBerhasil',
        ])->name('reschedule.success');

        Route::get('/reschedule/hasil/{reschedule}/ditolak', [
            RescheduleController::class,
            'tampilkanRescheduleDitolak',
        ])->name('reschedule.rejected');

        Route::get('/tracking', [
            DriverTrackingController::class,
            'tampilkanDaftarPerjalanan',
        ])->name('tracking.index');

        Route::get('/tracking/{pemesanan}', [
            DriverTrackingController::class,
            'tampilkanHalamanPantauDriver',
        ])->whereNumber('pemesanan')->name('tracking.show');

        Route::post('/tracking/{pemesanan}/hubungi', [
            DriverTrackingController::class,
            'prosesMenghubungiDriver',
        ])->whereNumber('pemesanan')->name('tracking.hubungi');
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
| Seller - UC-16 Mengelola Pesanan
|--------------------------------------------------------------------------
*/

## Dikerjakan oleh Muhammad Ghazy (134)
Route::middleware('auth:seller')
    ->prefix('seller')
    ->name('seller.')
    ->group(function (): void {
        Route::get('/orders', [
            SellerOrderController::class,
            'teruskanPermintaanDaftarPesanan',
        ])->name('orders.index');

        Route::get('/orders/{pemesanan}', [
            SellerOrderController::class,
            'teruskanPermintaanDetailPesanan',
        ])->name('orders.show');
    });

// Link preview lama diarahkan ke halaman pesanan seller yang sudah dinamis.
Route::redirect('/preview/seller/orders/index', '/seller/orders');
Route::redirect('/preview/seller/orders/detail', '/seller/orders');

/*
|--------------------------------------------------------------------------
| Buyer - Melihat Testimoni & Memberikan Testimoni
| 5026241150_Muhammad Rafi Aryandono_Melihat Testimoni
| 5026241150_Muhammad Rafi Aryandono_Memberikan Testimoni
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
| Buyer - Melihat Syarat dan Ketentuan
| 5026241150_Muhammad Rafi Aryandono_Melihat Syarat dan Ketentuan
|--------------------------------------------------------------------------
*/

Route::get('/syarat-ketentuan', [
    SyaratKetentuanController::class,
    'tampilkanSyaratKetentuan',
])->name('buyer.syarat-ketentuan');

/*
|--------------------------------------------------------------------------
| Seller - Mengelola Testimoni
| 5026241150_Muhammad Rafi Aryandono_Mengelola Testimoni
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

// Link preview lama alur reschedule diarahkan ke halaman Pesanan Saya.
## Dikerjakan oleh Muhammad Ghazy (134)
Route::redirect('/preview/buyer/reschedule/index', '/buyer/bookings');
Route::redirect('/preview/buyer/reschedule/choose-date', '/buyer/bookings');
Route::redirect('/preview/buyer/reschedule/select-schedule', '/buyer/bookings');
Route::redirect('/preview/buyer/reschedule/price-detail', '/buyer/bookings');
Route::redirect('/preview/buyer/reschedule/confirmation', '/buyer/bookings');
Route::redirect('/preview/buyer/reschedule/pending', '/buyer/bookings');
Route::redirect('/preview/buyer/reschedule/success', '/buyer/bookings');
Route::redirect('/preview/buyer/reschedule/rejected', '/buyer/bookings');

// Link lama /preview/buyer/faq, /preview/buyer/help, dan /preview/.../notifications
// diarahkan ke halaman yang sudah dinamis.
// Dikerjakan oleh: Raffly Faizal Altariq - 5026241158
Route::redirect('/preview/buyer/faq/index', '/buyer/faq');
Route::redirect('/preview/buyer/help/index', '/buyer/faq');
Route::redirect('/preview/buyer/faq/booking', '/buyer/faq/pemesanan');
Route::redirect('/preview/buyer/faq/reschedule', '/buyer/faq/reschedule');
Route::redirect('/preview/buyer/notifications/index', '/buyer/notifications');
Route::redirect('/preview/seller/notifications/index', '/seller/notifications');

// Link preview lama tracking diarahkan ke halaman tracking dinamis.
## Dikerjakan oleh Muhammad Ghazy (134)
Route::redirect('/preview/buyer/tracking/index', '/buyer/tracking');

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
