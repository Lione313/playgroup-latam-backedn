<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductController;

Route::apiResource('products', ProductController::class);

Route::get('products/search', [ProductController::class, 'search']);
Route::patch('products/{id}/toggle', [ProductController::class, 'toggleActive']);