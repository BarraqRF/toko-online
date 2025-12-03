<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ItemController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;


Route::get('/', [ItemController::class, 'home'])->name('home');
Route::get('/products/{product_id}', [ItemController::class, 'productDetail'])->name('product.detail');

// Ganti PW
Route::prefix('/UbahPassword')->name('UbahPassword.')->group(function() {
    Route::get('/edit/{id}', [PelangganController::class, 'edit'])->name('edit');
    Route::put('/update/{id}', [PelangganController::class, 'update'])->name('update');
});

Route::middleware('isUser')->prefix('orders')->name('orders.')->group(function () {
    Route::get('/', [OrderController::class, 'index'])->name('index');
    Route::post('/store', [OrderController::class, 'store'])->name('store');
});;

Route::get('/signup', function () {
    return view('signup');
})->name('signup')->middleware('isGuest');

Route::get('/login', function () {
    return view('login');
})->name('login')->middleware('isGuest');

Route::post('/signup', [UserController::class, 'store'])->name('signup.store')->middleware('isGuest');
Route::post('/login', [UserController::class, 'login'])->name('login.auth')->middleware('isGuest');
Route::get('/logout', [UserController::class, 'logout'])->name('logout');

Route::middleware('IsAdmin')->prefix('/admin')->name('admin.')->group(function() {
    Route::get('/product-data', [DashboardController::class, 'chartData'])->name('product.chart');
    Route::get('/dashboard', [DashboardController::class, 'chartData'])->name('dashboard');
    //Product
    Route::prefix('/products')->name('products.')->group(function() {
       Route::get('/', [ProductController::class, 'index'])->name('index');
       Route::get('/create', [ProductController::class, 'create'])->name('create');
       Route::post('/store', [ProductController::class, 'store'])->name('store');
       Route::get('/edit/{id}', [ProductController::class, 'edit'])->name('edit');
       Route::put('/update/{id}', [ProductController::class, 'update' ])->name('update');
       Route::delete('/delete/{id}', [ProductController::class, 'destroy'])->name('delete');
       Route::get('/export', [ProductController::class, 'exportProduct'])->name('export');
       Route::get('/trash', [ProductController::class, 'trash'])->name('trash');
       Route::patch('/restore/{id}', [ProductController::class, 'restore'])->name('restore');
       Route::delete('/delete-permanent/{id}', [ProductController::class, 'deletePermanent'])->name('delete_permanent');
    });
    //Petugas
    Route::prefix('/staff')->name('staff.')->group(function() {
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::get('/create', [UserController::class, 'create'])->name('create');
        Route::post('/store', [UserController::class, 'storeUser'])->name('store');
        Route::get('/edit/{id}', [UserController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [UserController::class, 'update' ])->name('update');
        Route::delete('/delete/{id}', [UserController::class, 'destroy'])->name('delete');
        Route::get('/export', [UserController::class, 'exportUser'])->name('export');
        Route::get('/trash', [UserController::class, 'trash'])->name('trash');
        Route::patch('/restore/{id}', [UserController::class, 'restore'])->name('restore');
        Route::delete('/delete-permanent/{id}', [UserController::class, 'deletePermanent'])->name('delete_permanent');
    });
    //Pelanggan
    Route::prefix('/pelanggan')->name('pelanggan.')->group(function() {
        Route::get('/', [PelangganController::class, 'index'])->name('index');
        Route::get('/create', [PelangganController::class, 'create'])->name('create');
        Route::post('/store', [PelangganController::class, 'store'])->name('store');
        Route::delete('/delete/{id}', [PelangganController::class, 'destroy'])->name('delete');
        Route::get('/export', [PelangganController::class, 'exportPelanggan'])->name('export');
        Route::get('/trash', [PelangganController::class, 'trash'])->name('trash');
        Route::patch('/restore/{id}', [PelangganController::class, 'restore'])->name('restore');
        Route::delete('/delete-permanent/{id}', [PelangganController::class, 'deletePermanent'])->name('delete_permanent');
    });
    // Ketgori
    Route::prefix('/categories')->name('categories.')->group(function() {
        Route::get('/', [CategoryController::class, 'index'])->name('index');
        Route::get('/create', [CategoryController::class, 'create'])->name('create');
        Route::post('/store', [CategoryController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [CategoryController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [CategoryController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [CategoryController::class, 'destroy'])->name('delete');
    });

});
