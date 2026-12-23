<?php

use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\ContactController as AdminContactController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\Admin\SiteProfileController as AdminSiteProfileController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\User\ArticleController as UserArticleController;
use App\Http\Controllers\User\DashboardController as UserDashboardController;
use App\Http\Controllers\User\GalleryController as UserGalleryController;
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
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:login')
        ->name('login.post');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Segmen 2: User Login
Route::middleware(['auth', 'role:user,admin'])
    ->prefix('user')
    ->name('user.')
    ->group(function () {
        Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');
        Route::get('/profile', [UserDashboardController::class, 'editProfile'])->name('profile.edit');
        Route::put('/profile', [UserDashboardController::class, 'updateProfile'])->name('profile.update');
        Route::put('/profile/password', [UserDashboardController::class, 'updatePassword'])->name('profile.password');

        Route::resource('galleries', UserGalleryController::class)->except(['show']);
        Route::resource('articles', UserArticleController::class)->except(['show']);
    });

// Segmen 3: Admin
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::resource('users', AdminUserController::class)->except(['show']);
        Route::resource('galleries', AdminGalleryController::class)->except(['show']);
        Route::resource('articles', AdminArticleController::class)->except(['show']);
        Route::resource('categories', AdminCategoryController::class)->except(['show']);

        Route::get('/contacts', [AdminContactController::class, 'index'])->name('contacts.index');
        Route::get('/contacts/{contact}', [AdminContactController::class, 'show'])->name('contacts.show');
        Route::patch('/contacts/{contact}/toggle-read', [AdminContactController::class, 'toggleRead'])->name('contacts.toggle');
        Route::delete('/contacts/{contact}', [AdminContactController::class, 'destroy'])->name('contacts.destroy');

        Route::get('/site-profile', [AdminSiteProfileController::class, 'edit'])->name('site-profile.edit');
        Route::put('/site-profile', [AdminSiteProfileController::class, 'update'])->name('site-profile.update');
    });
