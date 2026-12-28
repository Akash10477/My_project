<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;

Route::get('/', [ProductController::class, 'index']);
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [RegisterController::class, 'store']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/dashboard', [AuthController::class, 'showDashboard'])->middleware('auth');

Route::get('/products/create', [ProductController::class, 'create'])->middleware('auth');
Route::post('/products', [ProductController::class, 'store'])->middleware('auth');
Route::get('/products', [ProductController::class, 'manage'])->middleware('auth');
Route::delete('/products/{product}', [ProductController::class, 'destroy'])->middleware('auth');

Route::get('/cart', [CartController::class, 'index'])->middleware('auth');
Route::post('/cart/{product}', [CartController::class, 'add'])->middleware('auth');

Route::post('/logout', [AuthController::class, 'logout']);

Route::patch('/cart/{cartItem}', [CartController::class, 'update'])->middleware('auth');
Route::delete('/cart/{cartItem}', [CartController::class, 'destroy'])->middleware('auth');