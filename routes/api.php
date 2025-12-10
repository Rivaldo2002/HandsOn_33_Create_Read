<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/product');
Route::get('/product/{id}');
Route::post('/product', [ProductController::class, 'store']);
