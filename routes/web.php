<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\CheckoutController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::get('/checkout',  [CheckoutController::class, 'index'])->name('cehckout');
Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');
Route::get('/menu/detail', [MenuController::class, 'show'])->name('menu.show');