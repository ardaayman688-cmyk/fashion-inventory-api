<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReportController;

Route::post('/register', [AuthController::class,'register']);
Route::post('/login', [AuthController::class,'login']);
Route::middleware('auth:api')->group(function () {
    Route::get('/profile',
        [AuthController::class,'profile']
    );
    Route::post('/logout',
        [AuthController::class,'logout']
    );
    Route::get('/dashboard',
        [DashboardController::class,'index']
    );
    Route::apiResource(
        'categories',
        CategoryController::class
    );
    Route::apiResource(
        'suppliers',
        SupplierController::class
    );
    Route::apiResource(
        'customers',
        CustomerController::class
    );
    Route::get('/customers/{id}/orders',
        [CustomerController::class,'orders']
    );
    Route::get('/products/discounted',
        [ProductController::class,'discounted']
    );
    Route::get('/products/low-stock',
        [ProductController::class,'lowStock']
    );
    Route::get('/products/out-of-stock',
        [ProductController::class,'outOfStock']
    );
    Route::get('/products/trashed',
        [ProductController::class,'trashed']
    );
    Route::put('/products/{id}/restore',
        [ProductController::class,'restore']
    );
    Route::apiResource(
        'products',
        ProductController::class
    );
    Route::post('/orders',
        [OrderController::class,'store']
    );
    Route::get('/orders',
        [OrderController::class,'index']
    );
    Route::get('/orders/{id}',
        [OrderController::class,'show']
    );
    Route::put('/orders/{id}/status',
        [OrderController::class,'updateStatus']
    );
    Route::put('/orders/{id}/payment-status',
        [OrderController::class,'updatePaymentStatus']
    );
    Route::put('/orders/{id}/cancel',
        [OrderController::class,'cancel']
    );
    Route::delete('/orders/{id}',
        [OrderController::class,'destroy']
    );
    Route::get('/reports/low-stock',
        [ReportController::class,'lowStock']
    );
    Route::get('/reports/out-of-stock',
        [ReportController::class,'outOfStock']
    );
    Route::get('/reports/discounted-products',
        [ReportController::class,'discountedProducts']
    );
    Route::get('/reports/orders',
        [ReportController::class,'orders']
    );
    Route::get('/reports/revenue',
        [ReportController::class,'revenue']
    );
    Route::get('/reports/best-selling-products',
        [ReportController::class,'bestSellingProducts']
    );
});