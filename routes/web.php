
<?php

use App\Http\Controllers\AdminMenuController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\TrackingController;
use App\Http\Controllers\AdminDashboardController;


// LANDING PAGE
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/semua-menu', [MenuController::class, 'index'])->name('semua-menu');
Route::get('/menu/', [MenuController::class, 'show'])->name('menu.show');
Route::get('/cart', [CartController::class, 'index'])->name('cart');
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::get('/kontak', [KontakController::class, 'index'])->name('kontak');
Route::get('/tracking', [TrackingController::class, 'index'])->name('tracking');

Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard.index');
Route::get('/admin/dashboard/orders', [AdminDashboardController::class, 'show'])->name('dashboard.show');
Route::get('/admin/menu', [AdminMenuController::class, 'index'])->name('admin.menu');
