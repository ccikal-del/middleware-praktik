<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\HomeController;

// ✅ HARUS DI ATAS
Auth::routes();

// OPTIONAL HOME
Route::get('/home', [HomeController::class, 'index'])->name('home');

// 🔐 ROUTE YANG BUTUH LOGIN
Route::middleware(['auth'])->group(function () {

    // ✅ ADMIN ONLY
    Route::middleware(['role:admin'])->group(function () {
        Route::get('/admin', [AdminController::class, 'index']);
        Route::get('/admin/secret', [AdminController::class, 'secret']);
    });

    // ✅ USER
    Route::get('/user', [UserController::class, 'index']);

    Route::middleware(['auth', 'age'])->group(function () {
    Route::get('/user', [UserController::class, 'index']);

    Route::middleware(['auth', 'throttle:5,1'])->group(function () {
    Route::get('/user', [UserController::class, 'index']);

    Route::middleware(['cors'])->group(function () {
    Route::get('/test', function () {
        return response()->json(['message' => 'CORS OK']);
    });
});
});
});
});
