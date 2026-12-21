<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\BorrowingController;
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
        Route::get('/katalog', fn () => view('placeholders.modul', ['title' => 'Katalog']))->name('katalog.index');

        // === Bagian Orang 3: Peminjaman ===
        Route::get('/peminjaman', [BorrowingController::class, 'index'])->name('peminjaman.index');
        Route::get('/peminjaman/create', [BorrowingController::class, 'create'])->name('peminjaman.create');
        Route::post('/peminjaman', [BorrowingController::class, 'store'])->name('peminjaman.store');
        Route::get('/peminjaman/{borrowing}/bukti', [BorrowingController::class, 'receipt'])->name('peminjaman.receipt');
        Route::get('/peminjaman/{borrowing}/pdf', [BorrowingController::class, 'pdf'])->name('peminjaman.pdf');
    });

    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
        Route::get('/dashboard', fn () => view('dashboards.admin'))->name('dashboard');
        Route::get('/items', fn () => view('placeholders.modul', ['title' => 'Kelola Item']))->name('items.index');
        Route::get('/verifikasi', fn () => view('placeholders.modul', ['title' => 'Verifikasi Admin']))->name('verifikasi.index');
        Route::get('/laporan', fn () => view('placeholders.modul', ['title' => 'Laporan Bulanan']))->name('laporan.index');
    });

    Route::get('/peminjaman/{id}', fn ($id) => view('placeholders.modul', ['title' => "Detail #$id"]))->name('peminjaman.show');
});
