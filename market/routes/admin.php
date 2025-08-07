<?php


use App\Http\Controllers\Admin\DashboardController;
use App\Http\Middleware\isAdminMiddleware;
use Illuminate\Support\Facades\Route;
use \App\Http\Controllers\Admin\ProductController;
use \App\Http\Controllers\Admin\ProductParentController;
use \App\Http\Controllers\Admin\ParamController;
use \App\Http\Controllers\Admin\CategoryController;

Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard')->prefix('admin')->middleware(['auth', isAdminMiddleware::class]);

Route::prefix('admin')->name('admin.')->middleware(['auth', isAdminMiddleware::class])->group( function () {

    Route::resource('products', ProductController::class);
    Route::resource('params', ParamController::class);
    Route::resource('categories', CategoryController::class);
    Route::resource('product-parents', ProductParentController::class)->parameters(['product-parents'=> 'productParent']);


   
});