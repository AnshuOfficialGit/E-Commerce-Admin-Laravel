<?php

use App\Http\Controllers\admin\brand\BrandController;
use App\Http\Controllers\admin\category\CategoryController;
use App\Http\Controllers\admin\coupon\CouponController;
use App\Http\Controllers\admin\dashboard\DashboardController;
use App\Http\Controllers\admin\invoice\InvoiceController;
use App\Http\Controllers\admin\order\OrderController;
use App\Http\Controllers\admin\product\ProductController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;


Route::group(['middleware' => ['auth'], 'prefix' => 'admin'], function () {
    /**
     * Dashboard Routes
     */
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    /**
     * Category Routes
     */
    Route::group(['middleware' => ['auth'], 'prefix' => 'category'], function () {
        Route::get('/', [CategoryController::class, 'index'])->name('category.list');
        Route::get('/create', [CategoryController::class, 'create'])->name('category.create');
        Route::post('/store', [CategoryController::class, 'store'])->name('category.store');
        Route::get('/edit/{id}', [CategoryController::class, 'edit'])->name('category.edit');
        Route::post('/update', [CategoryController::class, 'update'])->name('category.update');
        Route::get('/details/{id}', [CategoryController::class, 'show'])->name('category.show');
        Route::get('/destroy/{id}', [CategoryController::class, 'destroy'])->name('category.destroy');
    });

    /**
     * Category Routes
     */
    Route::group(['middleware' => ['auth'], 'prefix' => 'brand'], function () {
        Route::get('/', [BrandController::class, 'index'])->name('brand.list');
        Route::get('/create', [BrandController::class, 'create'])->name('brand.create');
        Route::post('/store', [BrandController::class, 'store'])->name('brand.store');
        Route::get('/edit/{id}', [BrandController::class, 'edit'])->name('brand.edit');
        Route::post('/update', [BrandController::class, 'update'])->name('brand.update');
        Route::get('/details/{id}', [BrandController::class, 'show'])->name('brand.show');
        Route::get('/destroy/{id}', [BrandController::class, 'destroy'])->name('brand.destroy');
    });
    /**
     * Invoice Routes
     */
    Route::group(['middleware' => ['auth'], 'prefix' => 'invoice'], function () {
        Route::get('/', [InvoiceController::class, 'index'])->name('invoice.list');
        Route::get('/create', [InvoiceController::class, 'create'])->name('invoice.create');
        Route::post('/store', [InvoiceController::class, 'store'])->name('invoice.store');
        Route::get('/edit/{id}', [InvoiceController::class, 'edit'])->name('invoice.edit');
        Route::post('/update', [InvoiceController::class, 'update'])->name('invoice.update');
        Route::get('/details/{id}', [InvoiceController::class, 'show'])->name('invoice.show');
        Route::get('/destroy/{id}', [InvoiceController::class, 'destroy'])->name('invoice.destroy');
    });

    /**
     * Order Routes
     */
    Route::group(['middleware' => ['auth'], 'prefix' => 'order'], function () {
        Route::get('/', [OrderController::class, 'index'])->name('order.list');
        Route::get('/details/{id}', [OrderController::class, 'show'])->name('order.show');
    });

    /**
     * Product Routes
     */
    Route::group(['middleware' => ['auth'], 'prefix' => 'product'], function () {
        Route::get('/', [ProductController::class, 'index'])->name('product.list');
        Route::get('/create', [ProductController::class, 'create'])->name('product.create');
        Route::post('/store', [ProductController::class, 'store'])->name('product.store');
        Route::get('/edit/{id}', [ProductController::class, 'edit'])->name('product.edit');
        Route::post('/update', [ProductController::class, 'update'])->name('product.update');
        Route::get('/details/{id}', [ProductController::class, 'show'])->name('product.show');
        Route::get('/destroy/{id}', [ProductController::class, 'destroy'])->name('product.destroy');
    });

    /**
     * Coupon Routes
     */
    Route::group(['middleware' => ['auth'], 'prefix' => 'coupon'], function () {
        Route::get('/', [CouponController::class, 'index'])->name('coupon.list');
        Route::get('/create', [CouponController::class, 'create'])->name('coupon.create');
        Route::post('/store', [CouponController::class, 'store'])->name('coupon.store');
        Route::get('/edit/{id}', [CouponController::class, 'edit'])->name('coupon.edit');
        Route::post('/update', [CouponController::class, 'update'])->name('coupon.update');
        Route::get('/details/{id}', [CouponController::class, 'show'])->name('coupon.show');
        Route::get('/destroy/{id}', [CouponController::class, 'destroy'])->name('coupon.destroy');
    });
});



require __DIR__ . '/auth.php';
