<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/', fn() => redirect()->route('login'));

Route::controller(AuthController::class)->group(function(){

    Route::get('/login', 'showLogin')->name('login');
    Route::post('/login', 'login')->name('login.post');

    Route::get('/register', 'showRegister')->name('register');
    Route::post('/register', 'register')->name('register.post');

    Route::get('/forgot-password', 'showForgot')->name('password.request');
    Route::post('/forgot-password', 'forgot')->name('password.email');

    Route::get('/reset-password', 'showReset')->name('password.reset.form');
    Route::post('/reset-password', 'reset')->name('password.update');

    Route::get('/logout', 'logout')->name('logout');
});

Route::get('/dashboard', function () {

    if (!session('user_id')) {
        return redirect()->route('login')->with('error','Silahkan login dulu');
    }

    return view('dashboard.index');

})->name('dashboard');