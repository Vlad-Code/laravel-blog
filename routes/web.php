<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::get('/forgot', [AuthController::class, 'forgot'])->name('forgot');
Route::post('/forgot', [PasswordResetController::class, 'sendResetLinkEmail'])
    ->name('sendResetLinkEmail');
Route::get('/reset-password/{token}', function ($token) {
    return redirect()->route('login')->with('status', 'Ссылка для сброса обработана (демо-режим).');
})->name('password.reset');
Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/articles/{article}', [ArticleController::class, 'show'])->name('articles.show');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'updatePersonalData'])->name('profile.personal_data.update');
    Route::delete('/profile/avatar', [ProfileController::class, 'deleteAvatar'])->name('profile.avatar.delete');
    Route::put('profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
});


Route::get('/register', [AuthController::class, 'register'])->name('register');
Route::post('/register', [AuthController::class, 'store'])->name('store');
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.store');

