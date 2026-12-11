<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\KurirController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MenuController::class, 'index'])->name('menu.index');
Route::get('/menu/{menu}', [MenuController::class, 'show'])->name('menu.show');

Route::get('/dashboard', function () {
    return match (auth()->user()->role ?? 'pelanggan') {
        'admin' => redirect()->route('admin.dashboard'),
        'kurir' => redirect()->route('kurir.index'),
        default => redirect()->route('menu.index'),
    };
})->middleware('auth')->name('dashboard');

Route::middleware('auth')->group(function () {
    // Profil bawaan Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Pelanggan
    Route::get('/keranjang', [PesananController::class, 'keranjang'])->name('pesanan.keranjang');
    Route::post('/keranjang/tambah/{menu}', [PesananController::class, 'tambahKeranjang'])->name('pesanan.tambah');
    Route::delete('/keranjang/{menuId}', [PesananController::class, 'hapusKeranjang'])->name('pesanan.hapus');
    Route::post('/checkout', [PesananController::class, 'checkout'])->name('pesanan.checkout');
    Route::get('/riwayat-pesanan', [PesananController::class, 'riwayat'])->name('pesanan.riwayat');

    // Admin
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
        Route::post('/kategori', [AdminController::class, 'simpanKategori'])->name('kategori.simpan');
        Route::delete('/kategori/{kategori}', [AdminController::class, 'hapusKategori'])->name('kategori.hapus');
        Route::post('/menu', [AdminController::class, 'simpanMenu'])->name('menu.simpan');
        Route::put('/menu/{menu}', [AdminController::class, 'updateMenu'])->name('menu.update');
        Route::delete('/menu/{menu}', [AdminController::class, 'hapusMenu'])->name('menu.hapus');
        Route::patch('/pesanan/{pesanan}/status', [AdminController::class, 'updateStatusPesanan'])->name('pesanan.status');
        Route::patch('/pesanan/{pesanan}/pembayaran', [AdminController::class, 'updatePembayaran'])->name('pesanan.pembayaran');
    });

    // Kurir
    Route::prefix('kurir')->name('kurir.')->group(function () {
        Route::get('/', [KurirController::class, 'index'])->name('index');
        Route::patch('/pesanan/{pesanan}', [KurirController::class, 'updatePengiriman'])->name('pesanan.update');
    });
});

require __DIR__.'/auth.php';