
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Middleware\AdminOnly;
use App\Http\Controllers\CategoryAttributeController;


Route::get('/', [ProductController::class, 'index']);
Route::get('/product/{product}', [ProductController::class, 'show']);

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [RegisterController::class, 'store']);
Route::post('/login', [AuthController::class, 'login']);


Route::middleware(['auth', AdminOnly::class])->group(function () {


    Route::get('/dashboard', [AuthController::class, 'showDashboard']);

    Route::get('/products', [ProductController::class, 'manage']);
    Route::get('/products/create', [ProductController::class, 'create']);
    Route::post('/products', [ProductController::class, 'store']);
    Route::delete('/products/{product}', [ProductController::class, 'destroy']);
    Route::get('/products/{product}/edit', [ProductController::class, 'edit']);
    Route::put('/products/{product}', [ProductController::class, 'update']);

   
    Route::get('/categories', [CategoryController::class, 'index']);
    Route::post('/categories', [CategoryController::class, 'store']);
    Route::patch('/categories/{category}', [CategoryController::class, 'update']);
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy']);

    Route::get('/categories/{category}/attributes', [CategoryAttributeController::class, 'index']);
Route::post('/categories/{category}/attributes', [CategoryAttributeController::class, 'store']);
Route::delete('/attributes/{attribute}', [CategoryAttributeController::class, 'destroy']);
Route::get('/categories/{category}/fields', [CategoryAttributeController::class, 'list']);

});


Route::get('/cart', [CartController::class, 'index'])->middleware('auth');
Route::post('/cart/{product}', [CartController::class, 'add'])->middleware('auth');
Route::patch('/cart/{cartItem}', [CartController::class, 'update'])->middleware('auth');
Route::delete('/cart/{cartItem}', [CartController::class, 'destroy'])->middleware('auth');


Route::post('/logout', [AuthController::class, 'logout']);
