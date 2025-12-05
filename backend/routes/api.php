<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SaleController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');

Route::apiResource('products', ProductController::class)->middleware('auth:sanctum');
Route::get('products/recommendations', [ProductController::class, 'recommendations'])->middleware('auth:sanctum');
Route::get('products/search', [ProductController::class, 'search'])->middleware('auth:sanctum');

Route::apiResource('categories', CategoryController::class)->middleware('auth:sanctum');

Route::get('sales', [SaleController::class, 'index'])->middleware('auth:sanctum');
Route::post('sales', [SaleController::class, 'store'])->middleware('auth:sanctum');

Route::get('dashboard', [DashboardController::class, 'index'])->middleware('auth:sanctum');