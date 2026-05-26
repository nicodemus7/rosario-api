<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentLoanController;
use App\Http\Controllers\PaymentInterestLoanController;
use App\Http\Controllers\PaymentOrderController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\API\AuthController;

Route::post('/register', [AuthController::class, 'register'])->middleware('web');
Route::post('/login', [AuthController::class, 'login'])->middleware('web');
Route::middleware(['web', 'auth:sanctum'])->group(function () {
    Route::get('/user', [AuthController::class, 'user']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/clients', [ClientController::class, 'index']);
    Route::post('/clients', [ClientController::class, 'store']);
    Route::put('/clients/{id}', [ClientController::class, 'update']);
    Route::delete('/clients/{id}', [ClientController::class, 'delete']);

    Route::get('/loans', [LoanController::class, 'index']);
    Route::post('/loans', [LoanController::class, 'store']);
    Route::get('/loans/{id}', [LoanController::class, 'show']);
    Route::put('/loans/{id}', [LoanController::class, 'update']);
    Route::delete('/loans/{id}', [LoanController::class, 'delete']);
    Route::get('/loans-proceed-to-melt/{id}', [LoanController::class, 'proceedToMelt']);

    Route::get('/orders', [OrderController::class, 'index']);
    Route::post('/orders', [OrderController::class, 'store']);
    Route::get('/orders/{id}', [OrderController::class, 'show']);
    Route::put('/orders/{id}', [OrderController::class, 'update']);
    Route::delete('/orders/{id}', [OrderController::class, 'delete']);
    Route::get('/orders-cancel/{id}', [OrderController::class, 'delete']);

    Route::post('/loan-payments', [PaymentLoanController::class, 'store']);
    Route::post('/loan-interest-payments', [PaymentInterestLoanController::class, 'store']);

    Route::get('/order-payments', [PaymentOrderController::class, 'index']);
    Route::post('/order-payments', [PaymentOrderController::class, 'store']);
    Route::put('/order-payments/{id}', [PaymentOrderController::class, 'update']);
    Route::delete('/order-payments/{id}', [PaymentOrderController::class, 'delete']);
    Route::get('/resume', [DashboardController::class, 'resume']);
    Route::get('/resume-income-and-expenses', [DashboardController::class, 'resumeIncomeAndExpenses']);
    Route::post('/dashboard-histories', [DashboardController::class, 'store']);
});
