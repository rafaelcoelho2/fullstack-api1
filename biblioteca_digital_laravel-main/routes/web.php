<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\FavoriteController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('books.search');
});

Route::middleware('auth')->group(function () {
    Route::get('/buscar', [BookController::class, 'search'])->name('books.search');
    Route::get('/favoritos', [FavoriteController::class, 'index'])->name('favorites.index');
    Route::post('/favoritos', [FavoriteController::class, 'store'])->name('favorites.store');
    Route::delete('/favoritos/{book}', [FavoriteController::class, 'destroy'])->name('favorites.destroy');
});

require __DIR__.'/auth.php';