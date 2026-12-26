<?php

use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index']);
Route::get('/login', [AuthController::class, 'showLoginForm']);
Route::post('/login', [AuthController::class, 'login']);
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [HomeController::class, 'index']);
    Route::get('/pos', [POSController::class, 'index']);
    Route::get('/products', [ProductController::class, 'index']);
    Route::get('/inventory', [InventoryController::class, 'index']);
    Route::get('/purchases', [PurchaseController::class, 'index']);
    Route::get('/customers', [CustomerController::class, 'index']);
    Route::get('/shifts', [ShiftController::class, 'index']);
    Route::get('/financial', [FinancialController::class, 'index']);
    Route::get('/sales-reports', [SalesReportController::class, 'index']);
});
