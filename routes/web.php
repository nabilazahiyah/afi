<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RekeningController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\ItemRutinController;
use App\Http\Controllers\AnggaranController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\PengaturanController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\BantuanController;
use App\Http\Controllers\WishlistController;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/rekening/tambah', [RekeningController::class, 'store'])->name('rekening.store');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

Route::post('/transaksi/tambah', [TransaksiController::class, 'store'])->name('transaksi.store');
Route::get('/rekening/{id}/transaksi', [RekeningController::class, 'detail'])->name('rekening.detail');

Route::get('/rekening/{id}/edit', [RekeningController::class, 'edit'])->name('rekening.edit');
Route::put('/rekening/{id}', [RekeningController::class, 'update'])->name('rekening.update');
Route::delete('/rekening/{id}', [RekeningController::class, 'destroy'])->name('rekening.destroy');

Route::post('/target', [WishlistController::class, 'store'])->name('target.store');
Route::get('/target/{id}', [WishlistController::class, 'show'])->name('target.show');
Route::put('/target/{id}', [WishlistController::class, 'update'])->name('target.update');
Route::delete('/target/{id}', [WishlistController::class, 'destroy'])->name('target.destroy');

Route::middleware('auth')->group(function () {
    Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
});Route::get('/dompet', [RekeningController::class, 'index'])->name('dompet.index');

Route::get('/pengeluaran-rutin', [ItemRutinController::class, 'index'])->name('itemrutin.index');
Route::post('/pengeluaran-rutin', [ItemRutinController::class, 'store'])->name('itemrutin.store');
Route::get('/pengeluaran-rutin/{id}', [ItemRutinController::class, 'show'])->name('itemrutin.show');
Route::put('/pengeluaran-rutin/{id}', [ItemRutinController::class, 'update'])->name('itemrutin.update');
Route::delete('/pengeluaran-rutin/{id}', [ItemRutinController::class, 'destroy'])->name('itemrutin.destroy');

Route::get('/anggaran', [AnggaranController::class, 'index'])->name('anggaran.index');
Route::post('/anggaran', [AnggaranController::class, 'store'])->name('anggaran.store');
Route::get('/anggaran/{id}', [AnggaranController::class, 'show'])->name('anggaran.show');
Route::put('/anggaran/{id}', [AnggaranController::class, 'update'])->name('anggaran.update');
Route::delete('/anggaran/{id}', [AnggaranController::class, 'destroy'])->name('anggaran.destroy');

Route::get('/notifikasi', [NotifikasiController::class, 'index'])->name('notifikasi.index');

Route::get('/pengaturan', [PengaturanController::class, 'index'])->name('pengaturan.index');
Route::post('/pengaturan/profile', [PengaturanController::class, 'updateProfile'])->name('pengaturan.profile');
Route::post('/pengaturan/password', [PengaturanController::class, 'updatePassword'])->name('pengaturan.password');
Route::post('/pengaturan/logout', [PengaturanController::class, 'logout'])->name('pengaturan.logout');

Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');

Route::get('/bantuan', [BantuanController::class, 'index'])->name('bantuan.index');