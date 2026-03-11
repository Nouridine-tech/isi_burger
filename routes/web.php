<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\BurgerController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OrderItemController;
use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Route;

/*
|-----------------------------------------------------------------------------
--------------------------------------------------
|Catalogue client
|-----------------------------------------------------------------------------
---------------------------------------------------
 */

Route::get('/', function () {
    return redirect()->route('burgers.index');
});

/*
|-----------------------------------------------------------------------------
--------------------------------------------------
|Resource CRUD
|-----------------------------------------------------------------------------
---------------------------------------------------
 */

Route::resource('burgers', BurgerController::class);
Route::resource('orders', OrderController::class);
Route::resource('order-items', OrderItemController::class);
Route::resource('payments', PaymentController::class);
Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard');

Route::get('/welcom', function () {
    return view('welcome');
});

