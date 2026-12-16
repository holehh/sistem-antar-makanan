<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\TrackingController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerOrderController;
use App\Http\Controllers\XenditWebhookController;
use App\Http\Controllers\XenditPaymentController;

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminOrdersController;
use App\Http\Controllers\AdminProductListController;
use App\Http\Controllers\AdminPromoController;

use App\Http\Controllers\CourierController;

// Publik
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/semua-menu', [MenuController::class, 'index'])->name('semua-menu');

Route::get('/menu/{id}', [MenuController::class, 'show'])->name('menu.detail');

Route::get('/about', [AboutController::class, 'index'])->name('about');

Route::get('/kontak', [KontakController::class, 'index'])->name('kontak');

// Webhook Xendit (endpoint publik, autentikasi melalui callback token)
Route::post('/webhooks/xendit', [XenditWebhookController::class, 'handle'])->name('webhooks.xendit');

// Aurhentication
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');

    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.process');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');

    Route::post('/register', [AuthController::class, 'register'])->name('register.process');

});

// costuomer
Route::middleware(['auth', 'role:customer'])
    ->prefix('customer')
    ->name('customer.')
    ->group(function () {

        Route::get('/cart', [CartController::class, 'index'])->name('cart');

        Route::get('/tracking/{order}', [TrackingController::class, 'show'])->name('tracking.show');

        Route::get('/menu', [MenuController::class, 'index'])->name('menu');

        Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');

        Route::post('/keranjang/tambah', [CartController::class, 'add'])->name('cart.add');

        Route::patch('/keranjang/{id}', [CartController::class, 'update'])->name('cart.update');

        Route::delete('/keranjang/{id}', [CartController::class, 'remove'])->name('cart.remove');

        Route::delete('/keranjang', [CartController::class, 'clear'])->name('cart.clear');

        Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');

        Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

        Route::get('/pesanan', [CustomerOrderController::class, 'index'])->name('orders.index');

        Route::get('/pesanan/{order}/konfirmasi', [CustomerOrderController::class, 'show'])->name('orders.show');

        Route::post('/pesanan/{order}/bayar', [XenditPaymentController::class, 'createSession'])->name('payments.create');

        Route::post('/tracking/{order}/konfirmasi-diterima', [TrackingController::class, 'confirmReceived'])->name('tracking.confirm-received');

    });


// admin
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {

        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard.index');

        Route::get('/dashboard/orders', [AdminOrdersController::class, 'index'])->name('dashboard.show');

        Route::post('/dashboard/orders/{order}/assign-courier', [AdminOrdersController::class, 'assignCourier'])->name('orders.assign-courier');

        Route::resource('/menu', AdminProductListController::class)->except(['show']);

        Route::resource('/promos', AdminPromoController::class)->except(['show'])->names('promos');

        Route::get('/pengantaran', [AdminOrdersController::class, 'deliveryIndex'])->name('deliveries.index');

        Route::get('/pengantaran/{order}', [AdminOrdersController::class, 'deliveryDetail'])->name('deliveries.detail');

        Route::get('/bukti-pengantaran', [AdminOrdersController::class, 'deliveryProofs'])->name('deliveries.proofs');

        Route::get('/kendala-pengantaran', [AdminOrdersController::class, 'deliveryIssues'])->name('deliveries.issues');

        Route::post('/kendala-pengantaran/{issue}/selesaikan', [AdminOrdersController::class, 'resolveDeliveryIssue'])->name('deliveries.issues.resolve');

        Route::post('/dashboard/orders/{order}/mulai-persiapan', [AdminOrdersController::class, 'startPreparing'])->name('orders.start-preparing');

        Route::post('/dashboard/orders/{order}/siap-diambil', [AdminOrdersController::class, 'markReadyForPickup'])->name('orders.ready-for-pickup');

    });


// Courier
Route::prefix('courier')
    ->name('courier.')
    ->middleware(['auth', 'role:courier'])
    ->group(function () {

        Route::get('/dashboard', [CourierController::class, 'index'])->name('dashboard');

        Route::post('/pesanan/{order}/ambil', [CourierController::class, 'pickup'])->name('orders.pickup');

        Route::post('/pesanan/{order}/mulai-pengantaran', [CourierController::class, 'startDelivery'])->name('orders.start-delivery');

        Route::get('/pesanan/{order}/bukti-pengantaran', [CourierController::class, 'showDeliveryProof'])->name('orders.delivery-proof');

        Route::post('/pesanan/{order}/bukti-pengantaran', [CourierController::class, 'storeDeliveryProof'])->name('orders.delivery-proof.store');

        Route::get('/history', [CourierController::class, 'history'])->name('history');

        Route::get('/pesanan/{order}/laporkan-kendala', [CourierController::class, 'showDeliveryIssue'])->name('orders.issue');

        Route::post('/pesanan/{order}/laporkan-kendala', [CourierController::class, 'storeDeliveryIssue'])->name('orders.issue.store');

    });



// logout
Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

});
