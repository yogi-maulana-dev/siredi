<!-- ========================================
     KONFIGURASI ROUTES (SALIN KE routes/web.php)
     ======================================== -->

<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| TAMBAHKAN ROUTE BERIKUT KE FILE routes/web.php ANDA
|
*/

use App\Http\Controllers\HomeController;

// ===== RUTE HALAMAN PUBLIK =====

Route::get('/', [HomeController::class, 'index'])->name('home');

// ===== RUTE HALAMAN E-BOOK =====
Route::get('/ebook', function () {
    return view('ebook');
})->name('ebook');

// ===== RUTE HALAMAN ABOUT =====
Route::get('/about', function () {
    return view('about');
})->name('about');

// ===== RUTE LAINNYA (EXISTING) =====
// ... rute lainnya tetap seperti sebelumnya ...
