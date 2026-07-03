<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\StaffDataController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/staff-data', [StaffDataController::class, 'index'])->name('staff-data.index');
    Route::get('/staff-data/create', [StaffDataController::class, 'create'])->name('staff-data.create');
    Route::post('/staff-data', [StaffDataController::class, 'store'])->name('staff-data.store');

    Route::get('/shop/{module}', [ShopController::class, 'index'])->name('shop.module.index');
    Route::get('/shop/{module}/create', [ShopController::class, 'create'])->name('shop.module.create');
    Route::post('/shop/{module}', [ShopController::class, 'store'])->name('shop.module.store');

    Route::redirect('/sales-orders', '/shop/sales-orders')->name('shop.sales-orders.index');
    Route::redirect('/invoices', '/shop/invoices')->name('shop.invoices.index');
    Route::redirect('/products', '/shop/products')->name('shop.products.index');
    Route::redirect('/customers', '/shop/customers')->name('shop.customers.index');
    Route::redirect('/suppliers', '/shop/suppliers')->name('shop.suppliers.index');
    Route::redirect('/payments', '/shop/payments')->name('shop.payments.index');
    Route::redirect('/stocks', '/shop/stocks')->name('shop.stocks.index');
    Route::redirect('/reports', '/shop/reports')->name('shop.reports.index');
});
