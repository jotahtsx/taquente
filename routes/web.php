<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/editoria/{slug}', fn ($slug) => $slug)->name('categories.show');
Route::get('/noticia/{slug}', fn ($slug) => $slug)->name('posts.show');
