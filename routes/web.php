<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});

Route::resource('/categories', CategoryController::class);
Route::resource('/menus', MenuController::class);
Route::resource('/orders', OrderController::class);