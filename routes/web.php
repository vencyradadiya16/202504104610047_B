<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('expenses', \App\Http\Controllers\ExpenseController::class)->middleware('auth');

// Auth routes
Route::get('/register', [\App\Http\Controllers\Auth\RegisterController::class, 'register'])->name('register');
Route::post('/register', [\App\Http\Controllers\Auth\RegisterController::class, 'store'])->name('register.store');
Route::get('/login', [\App\Http\Controllers\AuthController::class, 'login'])->name('login');
Route::post('/login', [\App\Http\Controllers\AuthController::class, 'store'])->name('login.store');
Route::post('/logout', function () {
    Auth::logout();
    return redirect('/login');
})->name('logout');

// Admin users CRUD (protect with middleware if needed)
Route::resource('users', \App\Http\Controllers\UserController::class)->middleware('auth');
