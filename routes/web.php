<?php

use App\Http\Controllers\Admin\AdminBorrowingController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\CatalogController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    Route::middleware('role:user')->group(function () {
        Route::get('/dashboard', fn () => view('dashboards.user'))->name('user.dashboard');

        // Katalog (Orang 2)
        Route::get('/katalog', [CatalogController::class, 'index'])->name('katalog.index');

        // Peminjaman (Orang 3)
        Route::get('/peminjaman', [BorrowingController::class, 'index'])->name('peminjaman.index');
        Route::get('/peminjaman/create', [BorrowingController::class, 'create'])->name('peminjaman.create');
        Route::post('/peminjaman', [BorrowingController::class, 'store'])->name('peminjaman.store');
        Route::get('/peminjaman/{borrowing}/bukti', [BorrowingController::class, 'receipt'])->name('peminjaman.receipt');
        Route::get('/peminjaman/{borrowing}/pdf', [BorrowingController::class, 'pdf'])->name('peminjaman.pdf');
    });

    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
        Route::get('/dashboard', fn () => view('dashboards.admin'))->name('dashboard');

        // Kelola Item (Orang 4)
        Route::get('/items', [AdminBorrowingController::class, 'items'])->name('items.index');
        Route::patch('/items/{item}', [AdminBorrowingController::class, 'updateItem'])->name('items.update');

        // Verifikasi (Orang 4)
        Route::get('/verifikasi', [AdminBorrowingController::class, 'verifikasi'])->name('verifikasi.index');
        Route::post('/peminjaman/{borrowing}/approve', [AdminBorrowingController::class, 'approve'])->name('peminjaman.approve');
        Route::post('/peminjaman/{borrowing}/reject', [AdminBorrowingController::class, 'reject'])->name('peminjaman.reject');

        // Pengembalian (Orang 4)
        Route::post('/peminjaman/{borrowing}/return', [AdminBorrowingController::class, 'confirmReturn'])->name('peminjaman.return');

        // Laporan Bulanan (Orang 4)
        Route::get('/laporan', [AdminBorrowingController::class, 'report'])->name('laporan.index');
        Route::get('/laporan/export', [AdminBorrowingController::class, 'exportExcel'])->name('laporan.export');
    });

    // Detail & Pengembalian (Orang 4)
    Route::get('/peminjaman/{borrowing}', [AdminBorrowingController::class, 'showReturn'])->name('peminjaman.show');
});
