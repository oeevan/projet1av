<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\PlatformController;
use App\Http\Controllers\WishlistController;
use Illuminate\Support\Facades\Route;

Route::get('/', [GameController::class, 'index'])->name('home');

Route::get('/game/{game:slug}', [GameController::class, 'show'])
    ->name('games.show');

// Back-office réservé aux administrateurs : « auth » d'abord (invité → /login),
// puis « can:admin » (joueur connecté → 403)
Route::middleware(['auth', 'can:admin'])->group(function () {
    // games.show existe déjà (par slug), l'accueil joue le rôle de index
    Route::resource('games', GameController::class)->except(['index', 'show']);
    Route::resource('categories', CategoryController::class)->except(['show']);
    Route::resource('platforms', PlatformController::class)->except(['show']);
});

// Actions réservées aux joueurs connectés (pas besoin d'être admin)
Route::middleware('auth')->group(function () {
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist');
    Route::delete('/wishlist/{game}', [WishlistController::class, 'destroy'])->name('wishlist.destroy');
    Route::post('/wishlist/{game}', [WishlistController::class, 'store'])->name('wishlist.store');
});

Route::get('/hello', function () {
    return 'Hello WishFlix !';
});

Route::get('/hello/{name}', function (string $name) {
    return "Hello $name !";
});

// Routes d'authentification de Breeze (login, logout, register…)
require __DIR__.'/auth.php';
