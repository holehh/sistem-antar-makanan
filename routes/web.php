<?php

use App\Http\Controllers\AdminMenuController;
use App\Http\Controllers\AdminProductListController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\TrackingController;

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminOrdersController;
use App\Http\Controllers\AdminDatatableController; //sory ini lupa namanya bukan menu hehe


// LANDING PAGE
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/semua-menu', [MenuController::class, 'index'])->name('semua-menu');
Route::get('/menu/', [MenuController::class, 'show'])->name('menu.show');
Route::get('/cart', [CartController::class, 'index'])->name('cart');
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::get('/kontak', [KontakController::class, 'index'])->name('kontak');
Route::get('/tracking', [TrackingController::class, 'index'])->name('tracking');

// ADMIN

// ADMIN
Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])
    ->name('dashboard.index');

Route::get('/admin/dashboard/orders', [AdminOrdersController::class, 'index'])
    ->name('dashboard.show');

// DATATABLE
Route::get('/admin/datatable', [AdminDatatableController::class, 'index'])
    ->name('admin.datatable');

// CRUD MENU
Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('menu', AdminProductListController::class)
        ->except(['show']);
});
