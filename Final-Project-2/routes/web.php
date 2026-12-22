<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

// Segmen 1: User Tamu (Publik)
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/profil', [PublicController::class, 'profile'])->name('profile');
Route::get('/gallery', [PublicController::class, 'galleries'])->name('gallery.index');
Route::get('/gallery/{gallery:slug}', [PublicController::class, 'showGallery'])->name('gallery.show');
Route::get('/artikel', [PublicController::class, 'articles'])->name('article.index');
Route::get('/artikel/{article:slug}', [PublicController::class, 'showArticle'])->name('article.show');
Route::get('/contact', [PublicController::class, 'contact'])->name('contact');
Route::post('/contact', [PublicController::class, 'storeContact'])
    ->middleware('throttle:10,1')
    ->name('contact.store');

// Captcha image (selalu bisa diakses untuk halaman register)
Route::get('/captcha-image', [AuthController::class, 'captchaImage'])->name('captcha.image');

// Auth (hanya untuk yang belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Segmen 2: User Login (sementara berupa closure)
Route::middleware(['auth', 'role:user,admin'])
    ->prefix('user')
    ->name('user.')
    ->group(function () {
        Route::get('/dashboard', function () {
            return 'Halo User: '.auth()->user()->name.
                   ' | <form method="POST" action="'.route('logout').'" style="display:inline">'.
                   csrf_field().'<button type="submit">Logout</button></form>';
        })->name('dashboard');
    });

// Segmen 3: Admin (sementara berupa closure)
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', function () {
            return 'Halo Admin: '.auth()->user()->name.
                   ' | <form method="POST" action="'.route('logout').'" style="display:inline">'.
                   csrf_field().'<button type="submit">Logout</button></form>';
        })->name('dashboard');
    });
