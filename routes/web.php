<?php

use App\Http\Controllers\BrandController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\SessionController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function (): void {
    Route::view('/', 'login')->name('login');
    Route::view('/login', 'login');
    Route::post('/login', [SessionController::class, 'store'])->middleware('throttle:8,1')->name('login.store');
});
Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [SessionController::class, 'destroy'])->name('logout');
    Route::get('/dashboard', [ReportController::class, 'dashboard'])->name('dashboard');
    Route::resource('sales', SaleController::class)->except('show');
    Route::resource('brands', BrandController::class)->except('show');
    Route::get('/graphs', [ReportController::class, 'graphs'])->name('graphs');
});
