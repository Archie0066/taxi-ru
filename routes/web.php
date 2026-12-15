<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\AdminController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/orders/create', [OrderController::class, 'create'])->name('orders.create');
Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
Route::get('/orders/{id}', [OrderController::class, 'show'])->name('orders.show');

Route::middleware('auth:passenger')->group(function () {
    Route::get('/profile', [OrderController::class, 'profile'])->name('profile');
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
});

Route::get('/driver', [DriverController::class, 'index'])->name('driver.index');
Route::post('/driver/apply', [DriverController::class, 'apply'])->name('driver.apply');

Route::middleware('auth:passenger')->group(function () {
    Route::get('/driver/orders', [DriverController::class, 'orders'])->name('driver.orders');
    Route::post('/driver/orders/{order}/take', [DriverController::class, 'takeOrder'])->name('driver.order.take');
    Route::post('/driver/orders/{order}/complete', [DriverController::class, 'completeOrder'])->name('driver.order.complete');
    Route::post('/driver/auto-accept', [DriverController::class, 'toggleAutoAccept'])->name('driver.auto-accept');
});

Route::prefix('admin')->middleware('admin')->group(function () {
    Route::get('/orders', [AdminController::class, 'orders'])->name('admin.orders');
    Route::post('/orders/{order}/update', [AdminController::class, 'updateOrder'])->name('admin.orders.update');

    Route::get('/drivers', [AdminController::class, 'drivers'])->name('admin.drivers');
    Route::get('/drivers/{driver}/edit', [AdminController::class, 'editDriver'])->name('admin.drivers.edit');
    Route::post('/drivers/{driver}/update', [AdminController::class, 'updateDriver'])->name('admin.drivers.update');
    Route::post('/drivers/{driver}/delete', [AdminController::class, 'deleteDriver'])->name('admin.drivers.delete');
    Route::post('/drivers/{driver}/approve', [AdminController::class, 'approveDriver'])->name('admin.driver.approve');

    Route::get('/cars', [AdminController::class, 'cars'])->name('admin.cars');
    Route::post('/cars', [AdminController::class, 'storeCar'])->name('admin.cars.store');

    Route::get('/tariffs', [AdminController::class, 'tariffs'])->name('admin.tariffs');
    Route::post('/tariffs', [AdminController::class, 'storeTariff'])->name('admin.tariffs.store');
    Route::post('/tariffs/{tariff}/update', [AdminController::class, 'updateTariff'])->name('admin.tariffs.update');
    Route::post('/tariffs/{tariff}/delete', [AdminController::class, 'deleteTariff'])->name('admin.tariffs.delete');

    Route::get('/logs', [AdminController::class, 'logs'])->name('admin.logs');
});
