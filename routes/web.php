<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthTestController;

Route::get('/register-test', [AuthTestController::class, 'showRegister']);
Route::post('/register-test', [AuthTestController::class, 'register']);

Route::get('/login-test', [AuthTestController::class, 'showLogin']);
Route::post('/login-test', [AuthTestController::class, 'login']);
