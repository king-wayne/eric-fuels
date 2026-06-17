<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\StationController;
use App\Http\Controllers\Web\FuelController;
use App\Http\Controllers\Web\SaleController;
use App\Http\Controllers\Web\EmployeeController;
use App\Http\Controllers\Web\CustomerController;
use App\Http\Controllers\Web\SupplierController;
use App\Http\Controllers\Web\PurchaseController;
use App\Http\Controllers\Web\ReportController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::get('login', function () {
    return redirect()->route('dashboard');
})->name('login');

Route::get('register', function () {
    return redirect()->route('dashboard');
})->name('register');

Route::resource('stations', StationController::class)->except(['show']);
Route::resource('fuels', FuelController::class)->except(['show']);
Route::resource('sales', SaleController::class)->only(['index', 'create', 'store']);
Route::resource('employees', EmployeeController::class)->except(['show']);
Route::resource('customers', CustomerController::class)->except(['show']);
Route::resource('suppliers', SupplierController::class)->except(['show']);
Route::resource('purchases', PurchaseController::class)->except(['show']);
Route::resource('reports', ReportController::class)->only(['index']);
