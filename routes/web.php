<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\ArticleController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('home');
});

Route::get('/home', [ArticleController::class, 'show_all'])->name('home');

Route::get('/category/{cat}', [ArticleController::class, 'show_by_category'])->name('category');

Route::get('/writers', [ArticleController::class, 'show_writers'])->name('writers');

Route::get('/show/{id}', [ArticleController::class, 'show'])->name('show');

Route::get('/show/writers/{id}', [ArticleController::class, 'show_articles'])->name('show.writers');

Route::get('/about', [AboutController::class, 'about'])->name('about');