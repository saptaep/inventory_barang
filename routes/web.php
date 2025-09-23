<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SahamController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\PostinganController;
use App\Http\Controllers\PemesananController;
use App\Http\Controllers\TransaksiProdukController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RegisteredUserController;
use App\Http\Controllers\LaporanController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/
// // Test route untuk debugging
// Route::get('/test-admin', function () {
//     return 'Test route berhasil diakses';
// });

// // Test route dengan middleware auth saja
// Route::get('/test-auth', function () {
//     return 'Test auth route berhasil diakses';
// })->middleware('auth');

// // Test route dengan middleware admin menggunakan class langsung
// Route::get('/test-admin-only', function () {
//     return 'Test admin route berhasil diakses';
// })->middleware(\App\Http\Middleware\AdminMiddleware::class);

// Admin routes
Route::prefix('admin')
    ->middleware(['auth', \App\Http\Middleware\AdminMiddleware::class, 'verified'])
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'adminIndex'])->name('admin.dashboard');

        // CRUD user
        Route::resource('users', \App\Http\Controllers\Admin\UserController::class)->names([
            'index' => 'admin.users.index',
            'create' => 'admin.users.create',
            'store' => 'admin.users.store',
            'show' => 'admin.users.show',
            'edit' => 'admin.users.edit',
            'update' => 'admin.users.update',
            'destroy' => 'admin.users.destroy'
        ]);

        // Activity log
        Route::get('/logs', [\App\Http\Controllers\Admin\ActivityLogController::class, 'index'])->name('admin.logs');
        Route::delete('/logs/{id}', [\App\Http\Controllers\Admin\ActivityLogController::class, 'destroy'])->name('admin.logs.destroy');
        Route::post('/logs/bulk-delete', [\App\Http\Controllers\Admin\ActivityLogController::class, 'bulkDestroy'])->name('admin.logs.bulkDestroy');
        Route::get('/transaksi/{transactionId}/detail', [\App\Http\Controllers\Admin\ActivityLogController::class, 'getTransactionDetail']);

        // Transaksi routes
        Route::get('/transaksi', [\App\Http\Controllers\Admin\TransaksiController::class, 'index'])->name('admin.transaksi.index');
        Route::get('/transaksi/{transactionId}/detail', [\App\Http\Controllers\Admin\TransaksiController::class, 'getTransactionDetail']);

        // Admin versions of existing routes
        // Route::get('/transaksi', [\App\Http\Controllers\TransaksiProdukController::class, 'adminIndex'])->name('admin.transaksi.index');
        // Route::get('/transaksi/create', [\App\Http\Controllers\TransaksiProdukController::class, 'adminCreate'])->name('admin.transaksi.create');
        // Route::post('/transaksi/store', [\App\Http\Controllers\TransaksiProdukController::class, 'adminStore'])->name('admin.transaksi.store');

        Route::get('/produk', [\App\Http\Controllers\ProdukController::class, 'adminIndex'])->name('admin.produk.index');
        Route::get('/produk/create', [\App\Http\Controllers\ProdukController::class, 'adminCreate'])->name('admin.produk.create');
        Route::post('/produk', [\App\Http\Controllers\ProdukController::class, 'adminStore'])->name('admin.produk.store');
        Route::get('/produk/{id}/edit', [\App\Http\Controllers\ProdukController::class, 'adminEdit'])->name('admin.produk.edit');
        Route::put('/produk/{id}', [\App\Http\Controllers\ProdukController::class, 'adminUpdate'])->name('admin.produk.update');
        Route::delete('/produk/{id}', [\App\Http\Controllers\ProdukController::class, 'adminDestroy'])->name('admin.produk.destroy');
        Route::get('/produk/export', [\App\Http\Controllers\ProdukController::class, 'adminExport'])->name('admin.produk.export');
        Route::post('/produk/import', [\App\Http\Controllers\ProdukController::class, 'adminImport'])->name('admin.produk.import');
        Route::post('/produk/reset', [\App\Http\Controllers\ProdukController::class, 'adminReset'])->name('admin.produk.reset');

        Route::get('/pemesanan', [\App\Http\Controllers\PemesananController::class, 'adminIndex'])->name('admin.pemesanan.index');
        Route::get('/pemesanan/{no_transaksi}/edit', [\App\Http\Controllers\PemesananController::class, 'adminEdit'])->name('admin.pemesanan.edit');
        Route::put('/pemesanan/{no_transaksi}', [\App\Http\Controllers\PemesananController::class, 'adminUpdate'])->name('admin.pemesanan.update');
        Route::delete('/pemesanan/{no_transaksi}', [\App\Http\Controllers\PemesananController::class, 'adminDestroy'])->name('admin.pemesanan.destroy');
        Route::post('/pemesanan/reset', [\App\Http\Controllers\PemesananController::class, 'adminReset'])->name('admin.pemesanan.reset');

        Route::get('/laporan-produk', [\App\Http\Controllers\LaporanController::class, 'adminLaporanProduk'])->name('admin.laporan.produk');
        Route::get('/laporan-produk/cetak', [\App\Http\Controllers\LaporanController::class, 'adminCetakPdf'])->name('admin.laporan.cetak');
        Route::delete('/laporan-produk/reset-riwayat', [\App\Http\Controllers\LaporanController::class, 'adminResetRiwayat'])->name('admin.laporan.resetRiwayat');
    });

// Halaman utama (harus login untuk mengakses konten)
Route::get('/', function () {
    return view('welcome');
})->middleware('guest')->name('home'); // Pastikan hanya tamu yang bisa melihat halaman ini

Route::get('/login', function () {
    return view('auth.login');
})->middleware('guest')->name('login');

// // Route untuk halaman registrasi
// Route::get('/register', [RegisteredUserController::class, 'create'])
//     ->middleware('guest') // Hanya dapat diakses oleh pengguna yang belum login
//     ->name('register');

// // Route untuk proses penyimpanan data registrasi
// Route::post('/register', [RegisteredUserController::class, 'store'])
//     ->middleware('guest') // Hanya dapat diakses oleh pengguna yang belum login
//     ->name('register.store');


// Route untuk halaman dashboard (dilindungi middleware auth)
Route::middleware(['auth', 'verified', \App\Http\Middleware\RedirectIfAdmin::class])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

// // Route resource untuk Saham
// Route::resource('saham', SahamController::class);

// route untuk pdf
Route::get('/produk/cetak-pdf', [ProdukController::class, 'cetakPdf'])->name('produk.cetak');

Route::get('/pemesanan/cetak-pdf', [PemesananController::class, 'cetakPdf'])->name('pemesanan.cetak');

Route::get('/laporan-produk/cetak', [LaporanController::class, 'cetakPdf'])->name('laporan.cetak');
Route::get('/laporan-produk', [LaporanController::class, 'laporanProduk'])->name('laporan.produk');
Route::delete('/laporan-produk/reset-riwayat', [LaporanController::class, 'resetRiwayat'])->name('laporan.resetRiwayat');

// Route resource untuk Produk
Route::resource('produk', ProdukController::class);

// // Route untuk Postingan
// Route::prefix('postingan')->middleware('auth')->group(function () {
//     Route::get('/', [PostinganController::class, 'index'])->name('postingan.index');
//     Route::get('/create', [PostinganController::class, 'create'])->name('postingan.create');
//     Route::post('/', [PostinganController::class, 'store'])->name('postingan.store');
//     Route::delete('/{id}', [PostinganController::class, 'destroy'])->name('postingan.destroy');
//     Route::get('/postingan/{id}/edit', [PostinganController::class, 'edit'])->name('postingan.edit');
//     Route::put('/postingan/{id}', [PostinganController::class, 'update'])->name('postingan.update');
// });
// Route untuk Pemesanan Produk
Route::prefix('pemesanan')->middleware('auth')->group(function () {
    Route::get('pemesanan', [PemesananController::class, 'index'])->name('pemesanan.index');
    // Route::get('pemesanan/create', [PemesananController::class, 'create'])->name('pemesanan.create');
    // Route::post('pemesanan', [PemesananController::class, 'store'])->name('pemesanan.store');
    Route::get('pemesanan/{no_transaksi}/edit', [PemesananController::class, 'edit'])->name('pemesanan.edit');
    Route::put('pemesanan/{no_transaksi}', [PemesananController::class, 'update'])->name('pemesanan.update');
    Route::delete('pemesanan/{no_transaksi}', [PemesananController::class, 'destroy'])->name('pemesanan.destroy');
    Route::post('/reset', [PemesananController::class, 'reset'])->name('pemesanan.reset');
    // ✅ Struk per transaksi
    // Route::get('/pemesanan/struk/{no_transaksi}', [PemesananController::class, 'struk'])->name('pemesanan.struk');

    // // ✅ Cetak PDF struk per transaksi
    // Route::get('/pemesanan/struk/{no_transaksi}/pdf', [PemesananController::class, 'cetakStrukPdf'])->name('pemesanan.cetakStrukPdf');
});
// Route Transaksi Produk
Route::prefix('transaksi')->middleware('auth')->group(function () {
    Route::get('/', [TransaksiProdukController::class, 'index'])->name('transaksi.index');
    Route::get('/create', [TransaksiProdukController::class, 'create'])->name('transaksi.create');
    Route::post('/store', [TransaksiProdukController::class, 'store'])->name('transaksi.store');
    Route::get('/struk/{no_transaksi}', [TransaksiProdukController::class, 'struk'])->name('transaksi.struk');
});




// Route::post('/produk/import', [ProdukController::class, 'import'])->name('produk.import');



// Route untuk logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
