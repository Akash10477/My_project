<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/', [AuthController::class, 'showLogin']);
Route::get('/register', [AuthController::class, 'showRegister']);
