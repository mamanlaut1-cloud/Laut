<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MedicineController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect()->route('login'));

// Auth
Route::get('/login',    [AuthController::class, 'showLogin'])->name('login');
Route::post('/login',   [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register',[AuthController::class, 'register']);
Route::post('/logout',  [AuthController::class, 'logout'])->name('logout');

// Protected
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/users',            [UserController::class, 'index'])->name('users.index');
    Route::post('/users',           [UserController::class, 'store'])->name('users.store');
    Route::put('/users/{user}',     [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}',  [UserController::class, 'destroy'])->name('users.destroy');

    Route::get('/medicines',              [MedicineController::class, 'index'])->name('medicines.index');
    Route::post('/medicines',             [MedicineController::class, 'store'])->name('medicines.store');
    Route::put('/medicines/{medicine}',   [MedicineController::class, 'update'])->name('medicines.update');
    Route::delete('/medicines/{medicine}',[MedicineController::class, 'destroy'])->name('medicines.destroy');

    Route::get('/profile',  [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile',  [ProfileController::class, 'update'])->name('profile.update');
});
