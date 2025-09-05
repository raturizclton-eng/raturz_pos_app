<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OrderItemController;
use App\Http\Controllers\PesananController;

Route::get('/', function () {
    return redirect()->route('menus.index');
});

// Resource routes
Route::resource('menus', MenuController::class);
Route::resource('orders', OrderController::class);
Route::resource('order-items', OrderItemController::class);
Route::resource('pesanan', PesananController::class);

