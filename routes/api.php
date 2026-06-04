<?php
namespace App\Http\Controllers\Api;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\RekeningController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Api\TransaksiController;
use App\Http\Controllers\ItemRutinController;
use App\Http\Controllers\AnggaranController;
use App\Http\Controllers\WishlistController;
use App\Models\FirebaseMapping;
use App\Http\Controllers\Api\AuthController;

Route::prefix('v1')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

    Route::middleware('api.token')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/me', [AuthController::class, 'me']);

        Route::get('/transaksi', [TransaksiController::class, 'index']);
        Route::post('/transaksi', [TransaksiController::class, 'store']);
        Route::get('/transaksi/{jenis}/{id}', [TransaksiController::class, 'show']);
        Route::put('/transaksi/{jenis}/{id}', [TransaksiController::class, 'update']);
        Route::delete('/transaksi/{jenis}/{id}', [TransaksiController::class, 'destroy']);

        Route::get('/rekening', [RekeningController::class, 'index']);
        Route::post('/rekening', [RekeningController::class, 'store']);
        Route::get('/rekening/{id}', [RekeningController::class, 'show']);
        Route::put('/rekening/{id}', [RekeningController::class, 'update']);
        Route::delete('/rekening/{id}', [RekeningController::class, 'destroy']);
    });
});

Route::get('/users', [UserController::class, 'index']);
Route::post('/users', [UserController::class, 'store']);
Route::get('/users/{id}', [UserController::class, 'show']);
Route::put('/users/{id}', [UserController::class, 'update']);
Route::delete('/users/{id}', [UserController::class, 'destroy']);


// WISHLIST / TARGET (API)
Route::post('/target', [WishlistController::class, 'store']);
Route::get('/target/{id}', [WishlistController::class, 'show']);
Route::put('/target/{id}', [WishlistController::class, 'update']);
Route::delete('/target/{id}', [WishlistController::class, 'destroy']);

// ITEM RUTIN (API)
Route::get('/item-rutin', [ItemRutinController::class, 'index']);
Route::post('/item-rutin', [ItemRutinController::class, 'store']);
Route::get('/item-rutin/{id}', [ItemRutinController::class, 'show']);
Route::put('/item-rutin/{id}', [ItemRutinController::class, 'update']);
Route::delete('/item-rutin/{id}', [ItemRutinController::class, 'destroy']);

// ANGGARAN (API)
Route::get('/anggaran', [AnggaranController::class, 'index']);
Route::post('/anggaran', [AnggaranController::class, 'store']);
Route::get('/anggaran/{id}', [AnggaranController::class, 'show']);
Route::put('/anggaran/{id}', [AnggaranController::class, 'update']);
Route::delete('/anggaran/{id}', [AnggaranController::class, 'destroy']);

// TEST MAPPING (API DEBUG)
Route::get('/test-mapping', function () {
    return FirebaseMapping::create([
        'type' => 'wallet',
        'mongo_id' => 'ACC013',
        'firebase_id' => 'TEST123',
        'user_id' => 'USR012'
    ]);
});