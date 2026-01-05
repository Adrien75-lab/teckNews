<?php

use App\Http\Controllers\Article\ArticleController;
use App\Http\Controllers\Category\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\SocialMediaController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Page d'accueil
Route::get('/', [HomeController::class, 'index'])->name('home');

// Routes pour admin ET author - ✅ Change l'ordre ici
Route::middleware(['auth', 'checkRole:admin,author', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Articles accessibles aux admins et authors
    Route::resource('/article', ArticleController::class);
});

// Routes SEULEMENT pour admin
Route::middleware(['auth', 'checkrole:admin'])->group(function () {
    Route::resource('/category', CategoryController::class);
    Route::resource('/author', UserController::class);
    Route::resource('/social', SocialMediaController::class);
    
    Route::get('/paramettre', [SettingsController::class, 'index'])->name('setting.index');
    Route::put('/modifier/paramettre', [SettingsController::class, 'update'])->name('setting.update');
});

// Routes profil pour tous les utilisateurs authentifiés
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
