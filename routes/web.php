<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BukuController;

Route::get('/', function () {
    return view('front/home/index');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::middleware(['auth.custom'])->group(function () {
    Route::get('/dashboard', function(){
        return view('back/dashboard/index');
    })->name('dashboard');
    
    Route::resource('users', UserController::class);
    Route::resource('buku', BukuController::class);
});