<?php

use App\Http\Controllers\AdminProductController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CareerController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\InterviewController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PositionController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SizeController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\VacancyController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ProductController::class, 'home'])->name('home');
Route::get('/produk', [ProductController::class, 'index'])->name('products.index');
Route::get('/produk/{product}', [ProductController::class, 'show'])->name('products.show');

Route::get('/karier', [CareerController::class, 'index'])->name('careers');
Route::post('/karier', [CareerController::class, 'store'])->middleware('throttle:5,1')->name('careers.apply');

Route::view('/login', 'auth.login')->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Every account is an admin, so "auth" is enough
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/', fn () => redirect()->route('admin.products.index'))->name('home');

    Route::resource('products', AdminProductController::class)->except('show');
    Route::resource('categories', CategoryController::class)->except('show');
    Route::resource('sizes', SizeController::class)->except('show');
    Route::resource('suppliers', SupplierController::class)->except('show');
    Route::resource('employees', EmployeeController::class)->except('show');
    Route::resource('positions', PositionController::class)->except('show');
    Route::resource('vacancies', VacancyController::class)->except('show');

    Route::get('applications/{application}/cv', [ApplicationController::class, 'cv'])->name('applications.cv');
    Route::resource('applications', ApplicationController::class)->only(['index', 'update', 'destroy']);

    Route::put('interviews/{interview}/result', [InterviewController::class, 'result'])->name('interviews.result');
    Route::resource('interviews', InterviewController::class)->except('show');

    Route::get('notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::put('notifications', [NotificationController::class, 'readAll'])->name('notifications.readAll');
    Route::put('notifications/{notification}', [NotificationController::class, 'read'])->name('notifications.read');
    Route::delete('notifications/{notification}', [NotificationController::class, 'destroy'])->name('notifications.destroy');
});
