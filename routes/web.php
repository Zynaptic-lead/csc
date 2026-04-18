<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\StaffController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('landing');
});

Route::get('/login', [AuthController::class, 'showLogin']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/profile-setup', [AuthController::class, 'showProfileSetup']);
Route::post('/update-profile', [AuthController::class, 'updateProfile']);
Route::get('/dashboard', [StaffController::class, 'dashboard']);
Route::get('/logout', [AuthController::class, 'logout']);