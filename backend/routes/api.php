<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\StationController;
use App\Http\Controllers\API\FuelController;
use App\Http\Controllers\API\SalesController;
use App\Http\Controllers\API\InventoryController;
use App\Http\Controllers\API\EmployeeController;
use App\Http\Controllers\API\CustomerController;
use App\Http\Controllers\API\SupplierController;
use App\Http\Controllers\API\PurchaseController;
use App\Http\Controllers\API\ReportsController;
use App\Http\Controllers\API\AccountingController;

Route::post('login', [AuthController::class, 'login']);
Route::post('register', [AuthController::class, 'register']);

Route::middleware(['auth:sanctum'])->prefix('api')->name('api.')->group(function () {
    Route::get('me', [AuthController::class, 'me']);
    Route::post('logout', [AuthController::class, 'logout']);

    Route::apiResource('stations', StationController::class);
    Route::apiResource('fuels', FuelController::class);
    Route::apiResource('sales', SalesController::class);
    Route::apiResource('inventory', InventoryController::class);
    Route::apiResource('employees', EmployeeController::class);
    Route::apiResource('customers', CustomerController::class);
    Route::apiResource('suppliers', SupplierController::class);
    Route::apiResource('purchases', PurchaseController::class);
    Route::get('reports/daily', [ReportsController::class, 'daily']);
    Route::get('reports/monthly', [ReportsController::class, 'monthly']);
    Route::get('reports/station-summary', [ReportsController::class, 'stationSummary']);
    Route::get('accounting/balance', [AccountingController::class, 'balance']);
});
