<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Modules\Geography\Http\Controllers\Api\ProvinceController;
use Modules\Catalog\Http\Controllers\Api\CategoryController;
use Modules\Catalog\Http\Controllers\Api\SubCategoryController;
use Modules\Catalog\Http\Controllers\Api\MerchantController;
use Modules\Catalog\Http\Controllers\Api\ProductController;
use Modules\Recruitment\Http\Controllers\Api\JobController;
use Modules\Recruitment\Http\Controllers\Api\JobApplicationController;
use Modules\Sales\Http\Controllers\Api\OrderController;
use Modules\Sales\Http\Controllers\Api\OrderItemController;
use Modules\Sales\Http\Controllers\Api\TransactionController;

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Geography API Routes
Route::prefix('v1')->group(function () {
    Route::apiResource('provinces', ProvinceController::class);
});

// Catalog API Routes
Route::prefix('v1')->group(function () {
    Route::apiResource('categories', CategoryController::class);
    Route::apiResource('sub-categories', SubCategoryController::class);
    Route::apiResource('merchants', MerchantController::class);
    Route::apiResource('products', ProductController::class);
});

// Recruitment API Routes
Route::prefix('v1')->group(function () {
    Route::apiResource('jobs', JobController::class);
    Route::apiResource('job-applications', JobApplicationController::class);
});

// Sales API Routes
Route::prefix('v1')->group(function () {
    Route::apiResource('orders', OrderController::class);
    Route::apiResource('order-items', OrderItemController::class);
    Route::apiResource('transactions', TransactionController::class);
});
