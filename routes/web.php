<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\RevisorController;

// Homepage gestita dal controller
Route::get('/', [PublicController::class, 'homepage'])->name('homepage');

// Rotta protetta: solo utenti autenticati possono accedere a "crea articolo"
Route::get('/create/article', [ArticleController::class, 'create'])
    ->middleware('auth') // Protegge la route
    ->name('create.article');

// Altre rotte
Route::get('/article/index', [ArticleController::class, 'index'])->name('article.index');
Route::get('/show/article/{article}', [ArticleController::class, 'show'])->name('article.show');
Route::get('/category/{category}', [ArticleController::class, 'bycategory'])->name('bycategory');

Route::get('/revisor/index', [RevisorController::class, 'index'])->middleware('isRevisor')->name('revisor.index');

Route::patch('/accept/{article}', [RevisorController::class, 'accept'])->name('accept');


Route::patch('/reject/farticle', [RevisorController::class, 'reject'])->name('reject');

Route::get('/revisor/request', [RevisorController::class, 'becomeRevisor'])->middleware('auth')->name('become.revisor');

Route::get('/make/revisor/{user}', [RevisorController::class, 'makeRevisor'])->name('make.revisor');

Route::post('/lingua/{lang}', [PublicController::class, 'setLanguage'])->name('setLocale');

