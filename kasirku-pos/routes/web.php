<?php

use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\ResetPasswordController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| Guest Routes
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    // LOGIN
    Route::get('/login', [LoginController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'login'])
        ->name('login.process');


    // FORGOT PASSWORD
    Route::get('/forgot-password', [
        ForgotPasswordController::class,
        'showForgotPassword'
    ])->name('password.request');

    Route::post('/forgot-password', [
        ForgotPasswordController::class,
        'sendResetLink'
    ])->name('password.email');


    // RESET PASSWORD
    Route::get('/reset-password/{token}', [
        ResetPasswordController::class,
        'showResetPassword'
    ])->name('password.reset');

    Route::post('/reset-password', [
        ResetPasswordController::class,
        'resetPassword'
    ])->name('password.update');


    //DASHBOARD
    Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');

});


/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    // DASHBOARD
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // PRODUCTS
    Route::resource('products', ProductController::class)
        ->except(['show']);

    // LOGOUT
    Route::post('/logout', [LoginController::class, 'logout'])
        ->name('logout');

});