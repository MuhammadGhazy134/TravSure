<?php
use App\Http\Controllers\Buyer\SyaratKetentuanController;
use App\Http\Controllers\Buyer\TestimoniController as BuyerTestimoniController;
use App\Http\Controllers\Seller\TestimoniController as SellerTestimoniController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('buyer.home');
});

Route::view('/buyer/login', 'buyer.login')->name('buyer.login');
/*
|--------------------------------------------------------------------------
| Testimoni & Syarat Ketentuan (Rafi)
|--------------------------------------------------------------------------
*/
// Buyer
Route::get('/testimoni', [BuyerTestimoniController::class, 'index'])->name('buyer.testimoni.index');
Route::get('/testimoni/tulis', [BuyerTestimoniController::class, 'create'])->name('buyer.testimoni.create');
Route::post('/testimoni', [BuyerTestimoniController::class, 'store'])->name('buyer.testimoni.store');
Route::get('/syarat-ketentuan', SyaratKetentuanController::class)->name('buyer.syarat-ketentuan');

// Seller
Route::prefix('seller/testimoni')->name('seller.testimoni.')->group(function () {
    Route::get('/', [SellerTestimoniController::class, 'index'])->name('index');
    Route::get('/{id}', [SellerTestimoniController::class, 'show'])->whereNumber('id')->name('show');
    Route::patch('/{id}/verifikasi', [SellerTestimoniController::class, 'verifikasi'])->whereNumber('id')->name('verifikasi');
    Route::post('/{id}/tanggapan', [SellerTestimoniController::class, 'tanggapi'])->whereNumber('id')->name('tanggapi');
});

// Link lama /preview/... di halaman lain diarahkan ke halaman yang sudah pakai database
Route::redirect('/preview/buyer/reviews/index', '/testimoni');
Route::redirect('/preview/buyer/reviews/write', '/testimoni/tulis');
Route::redirect('/preview/buyer/terms/index', '/syarat-ketentuan');
Route::redirect('/preview/seller/reviews/index', '/seller/testimoni');
Route::redirect('/preview/seller/reviews/detail', '/seller/testimoni');
// === Akhir Testimoni & Syarat Ketentuan ===

/*
|--------------------------------------------------------------------------
| Preview Views TravSure
|--------------------------------------------------------------------------
| Khusus development lokal untuk melihat tampilan Buyer dan Seller.
| Hapus route ini sebelum deployment production.
*/

if (app()->environment('local')) {
    Route::get('/preview/{path}', function (string $path) {
        $viewName = str_replace('/', '.', $path);

        abort_unless(view()->exists($viewName), 404);

        return view($viewName);
    })
    ->where('path', '(?:buyer|seller)/[a-z0-9/_-]+');
}
