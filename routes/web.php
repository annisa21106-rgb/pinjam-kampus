<?php

use App\Http\Controllers\Admin\AdminBorrowingController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {
    Route::prefix('admin')
        ->name('admin.')
        ->middleware('role:admin')
        ->group(function () {
            Route::get('/items', [AdminBorrowingController::class, 'items'])->name('items.index');
            Route::patch('/items/{item}', [AdminBorrowingController::class, 'updateItem'])->name('items.update');
            Route::get('/verifikasi', [AdminBorrowingController::class, 'verifikasi'])->name('verifikasi.index');
            Route::post('/peminjaman/{borrowing}/approve', [AdminBorrowingController::class, 'approve'])->name('peminjaman.approve');
            Route::post('/peminjaman/{borrowing}/reject', [AdminBorrowingController::class, 'reject'])->name('peminjaman.reject');
            Route::post('/peminjaman/{borrowing}/return', [AdminBorrowingController::class, 'confirmReturn'])->name('peminjaman.return');
            Route::get('/laporan', [AdminBorrowingController::class, 'report'])->name('laporan.index');
            Route::get('/laporan/export', [AdminBorrowingController::class, 'exportExcel'])->name('laporan.export');
        });

    Route::get('/peminjaman/{borrowing}', [AdminBorrowingController::class, 'showReturn'])->name('peminjaman.show');
});
