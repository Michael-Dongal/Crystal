<?php

use App\Http\Controllers\AdminProductController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CareerController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SupplierController;
use App\Http\Middleware\AdminOnly;
use Illuminate\Support\Facades\Route;

Route::get('/', [ProductController::class, 'home'])->name('home');
Route::get('/produk', [ProductController::class, 'index'])->name('products.index');
Route::get('/produk/{product}', [ProductController::class, 'show'])->name('products.show');

Route::get('/karier', [CareerController::class, 'index'])->name('careers');
Route::post('/karier', [CareerController::class, 'store'])->middleware('throttle:5,1')->name('careers.apply');

Route::view('/login', 'auth.login')->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::prefix('admin')->name('admin.')->middleware(['auth', AdminOnly::class])->group(function () {
    Route::get('/', fn () => redirect()->route('admin.products.index'))->name('home');
    Route::resource('products', AdminProductController::class)->except('show');
    Route::resource('suppliers', SupplierController::class)->except('show');
    Route::resource('employees', EmployeeController::class)->except('show');
    Route::get('applications/{application}/cv', [ApplicationController::class, 'cv'])->name('applications.cv');
    Route::resource('applications', ApplicationController::class)->only(['index', 'update', 'destroy']);
});
