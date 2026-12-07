<?php

use App\Http\Controllers\ItemController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RackController;
use App\Http\Controllers\StockController;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Route;

// LANDING PAGE
Route::view('/', 'welcome')->name('home');

// SEMUA HALAMAN INTERNAL
Route::middleware('auth')->group(function () {

    // Redirect berdasarkan role
    Route::get('/dashboard', [LoginController::class, 'dashboard'])
        ->name('dashboard');

    // =========================
    // ADMIN GUDANG
    // =========================
    Route::middleware(RoleMiddleware::class.':admin_gudang')
        ->group(function () {

            Route::view('/dashboard/admin-gudang', 'dashboard-gudang')
                ->name('gudang.dashboard');

            // MASTER RAK
            Route::get(
                '/dashboard/admin-gudang/master-rak',
                [RackController::class, 'index']
            )->name('gudang.rak.index');

            Route::get(
                '/dashboard/admin-gudang/master-rak/create',
                [RackController::class, 'create']
            )->name('gudang.rak.create');

            Route::post(
                '/dashboard/admin-gudang/master-rak',
                [RackController::class, 'store']
            )->name('gudang.rak.store');

            Route::get(
                '/dashboard/admin-gudang/master-rak/{rack}/edit',
                [RackController::class, 'edit']
            )->whereNumber('rack')
                ->name('gudang.rak.edit');

            Route::put(
                '/dashboard/admin-gudang/master-rak/{rack}',
                [RackController::class, 'update']
            )->whereNumber('rack')
                ->name('gudang.rak.update');

            Route::delete(
                '/dashboard/admin-gudang/master-rak/{rack}',
                [RackController::class, 'destroy']
            )->whereNumber('rack')
                ->name('gudang.rak.destroy');

            // MASTER DATA BARANG
            Route::get('/dashboard/admin-gudang/master-barang',
                [ItemController::class, 'index'])
                ->name('gudang.barang.index');

            Route::get('/dashboard/admin-gudang/master-barang/create',
                [ItemController::class, 'create'])
                ->name('gudang.barang.create');

            Route::post('/dashboard/admin-gudang/master-barang',
                [ItemController::class, 'store'])
                ->name('gudang.barang.store');

            // DETAIL BARANG
            Route::get(
                '/dashboard/admin-gudang/master-barang/{item}',
                [ItemController::class, 'show']
            )->whereNumber('item')->name('gudang.barang.show');

            // EDIT BARANG
            Route::get(
                '/dashboard/admin-gudang/master-barang/{item}/edit',
                [ItemController::class, 'edit']
            )->whereNumber('item')->name('gudang.barang.edit');

            // UPDATE BARANG
            Route::put(
                '/dashboard/admin-gudang/master-barang/{item}',
                [ItemController::class, 'update']
            )->whereNumber('item')->name('gudang.barang.update');

            // HAPUS BARANG
            Route::delete(
                '/dashboard/admin-gudang/master-barang/{item}',
                [ItemController::class, 'destroy']
            )->whereNumber('item')->name('gudang.barang.destroy');

            // STOK PER LOKASI
            Route::get(
                '/dashboard/admin-gudang/stok-per-lokasi',
                [StockController::class, 'index']
            )->name('gudang.stok.index');

            Route::get(
                '/dashboard/admin-gudang/stok-per-lokasi/{item}',
                [StockController::class, 'show']
            )->whereNumber('item')
                ->name('gudang.stok.show');

        });

    // =========================
    // ADMIN BENGKEL
    // =========================
    Route::middleware(RoleMiddleware::class.':admin_bengkel')
        ->group(function () {

            Route::view('/dashboard/admin-bengkel', 'dashboard-bengkel')
                ->name('bengkel.dashboard');

        });

    // =========================
    // OWNER
    // =========================
    Route::middleware(RoleMiddleware::class.':owner')
        ->group(function () {

            Route::view('/dashboard/owner', 'dashboard-owner')
                ->name('owner.dashboard');

        });

});

require __DIR__.'/settings.php';
