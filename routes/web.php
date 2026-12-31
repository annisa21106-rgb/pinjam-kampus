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
    Route::post('/register', [LoginController::class, 'register'])->name('register.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // === USER ===
    Route::middleware('role:user')->group(function () {
        Route::get('/dashboard', fn () => view('dashboards.user'))->name('user.dashboard');
        Route::get('/katalog', [CatalogController::class, 'index'])->name('katalog.index');

        // Pengajuan & Riwayat Peminjaman User
        Route::get('/peminjaman', [BorrowingController::class, 'index'])->name('peminjaman.index');
        Route::get('/peminjaman/create', [BorrowingController::class, 'create'])->name('peminjaman.create');
        Route::post('/peminjaman', [BorrowingController::class, 'store'])->name('peminjaman.store');

        // Upload foto kondisi awal (saat tiba di lokasi) & foto kondisi kembali (sesudah dipakai)
        Route::post('/peminjaman/{borrowing}/pickup', [BorrowingController::class, 'uploadPickupPhoto'])->name('peminjaman.pickup');
        Route::post('/peminjaman/{borrowing}/return', [BorrowingController::class, 'returnItem'])->name('peminjaman.return');
    });

    // === BUKTI, PDF & DETAIL (User pemilik & Admin) ===
    Route::get('/peminjaman/{borrowing}/bukti', [BorrowingController::class, 'receipt'])->name('peminjaman.receipt');
    Route::get('/peminjaman/{borrowing}/pdf', [BorrowingController::class, 'pdf'])->name('peminjaman.pdf');
    Route::get('/peminjaman/{borrowing}', [AdminBorrowingController::class, 'showReturn'])->name('peminjaman.show');

    // === ADMIN ===
    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
        Route::get('/dashboard', fn () => view('dashboards.admin'))->name('dashboard');

        // Kelola Item
        Route::get('/items', [AdminBorrowingController::class, 'items'])->name('items.index');
        Route::get('/items/create', [AdminBorrowingController::class, 'createItem'])->name('items.create');
        Route::post('/items', [AdminBorrowingController::class, 'storeItem'])->name('items.store');
        Route::get('/items/{item}/edit', [AdminBorrowingController::class, 'editItem'])->name('items.edit');
        Route::patch('/items/{item}', [AdminBorrowingController::class, 'updateItem'])->name('items.update');
        Route::delete('/items/{item}', [AdminBorrowingController::class, 'destroyItem'])->name('items.destroy');

        // Kelola Kategori
        Route::post('/categories', [AdminBorrowingController::class, 'storeCategory'])->name('categories.store');
        Route::delete('/categories/{category}', [AdminBorrowingController::class, 'destroyCategory'])->name('categories.destroy');

        // Verifikasi (ACC + lokasi & jam ambil, atau Tolak)
        Route::get('/verifikasi', [AdminBorrowingController::class, 'verifikasi'])->name('verifikasi.index');
        Route::post('/peminjaman/{borrowing}/approve', [AdminBorrowingController::class, 'approve'])->name('peminjaman.approve');
        Route::post('/peminjaman/{borrowing}/reject', [AdminBorrowingController::class, 'reject'])->name('peminjaman.reject');

        // Serah-terima & Pengembalian Admin
        Route::post('/peminjaman/{borrowing}/pickup', [AdminBorrowingController::class, 'confirmPickup'])->name('peminjaman.pickup');
        Route::post('/peminjaman/{borrowing}/return', [AdminBorrowingController::class, 'confirmReturn'])->name('peminjaman.return');

        // Laporan
        Route::get('/laporan', [AdminBorrowingController::class, 'report'])->name('laporan.index');
        Route::get('/laporan/export', [AdminBorrowingController::class, 'exportExcel'])->name('laporan.export');
    });
});
