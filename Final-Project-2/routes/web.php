<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// Captcha image (selalu bisa diakses untuk halaman register)
Route::get('/captcha-image', [AuthController::class, 'captchaImage'])->name('captcha.image');

// Segmen Tamu - Auth (hanya untuk yang belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

// Logout (hanya yang sudah login)
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Segmen User Login (sementara berupa closure untuk uji redirect)
Route::middleware(['auth', 'role:user,admin'])
    ->prefix('user')
    ->name('user.')
    ->group(function () {
        Route::get('/dashboard', function () {
            return 'Halo User: ' . auth()->user()->name .
                   ' | <form method="POST" action="'.route('logout').'" style="display:inline">' .
                   csrf_field() . '<button type="submit">Logout</button></form>';
        })->name('dashboard');
    });

// Segmen Admin (khusus role admin)
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', function () {
            return 'Halo Admin: ' . auth()->user()->name .
                   ' | <form method="POST" action="'.route('logout').'" style="display:inline">' .
                   csrf_field() . '<button type="submit">Logout</button></form>';
        })->name('dashboard');
    });