<?php

use App\Http\Controllers\Auth\LoginController;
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
        Route::get('/peminjaman', fn () => view('placeholders.modul', ['title' => 'Pengajuan Saya']))->name('peminjaman.index');
        Route::get('/peminjaman/create', fn () => view('placeholders.modul', ['title' => 'Form Pinjam']))->name('peminjaman.create');
    });

    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
        Route::get('/dashboard', fn () => view('dashboards.admin'))->name('dashboard');
        Route::get('/items', fn () => view('placeholders.modul', ['title' => 'Kelola Item']))->name('items.index');
        Route::get('/verifikasi', fn () => view('placeholders.modul', ['title' => 'Verifikasi Admin']))->name('verifikasi.index');
        Route::get('/laporan', fn () => view('placeholders.modul', ['title' => 'Laporan Bulanan']))->name('laporan.index');
    });

    Route::get('/peminjaman/{id}', fn ($id) => view('placeholders.modul', ['title' => "Detail #$id"]))->name('peminjaman.show');
});
