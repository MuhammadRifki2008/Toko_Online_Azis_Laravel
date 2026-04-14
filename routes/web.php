<?php

// use App\Http\Controllers\HomeController;

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductsController;
use Illuminate\Support\Facades\Route;
Route::get('/', function () {
    return view('home');
});

Route::get('/',[HomeController::class, 'index'])->name('home');

// Route::get('/',[HomeController::class, 'about']);
// Route::get('/',[HomeController::class, 'contact']);

Route::get('/admin',[AdminController::class, 'index'])->name('admin.dashboard');

Route::get('/category',[CategoryController::class, 'index'])->name('admin.category.index');

Route::get('/category/create',[CategoryController::class, 'create'])->name('admin.category.create');

Route::post('/category/store',[CategoryController::class, 'store'])->name('admin.category.store');

Route::delete('/category/{id}',[CategoryController::class, 'destroy'])->name('admin.category.destroy');

Route::put('/category/{id}',[CategoryController::class, 'update'])->name('admin.category.update');

Route::get('/category/{id}/edit',[CategoryController::class, 'edit'])->name('admin.category.edit');



Route::get('/products',[ProductsController::class, 'index'])->name('admin.products.index');

Route::get('/products/create',[ProductsController::class, 'create'])->name('admin.products.create');

Route::post('/products/store', [ProductsController::class, 'store'])->name('admin.products.store');

Route::delete('/products/{id}',[ProductsController::class, 'destroy'])->name('admin.products.destroy');

Route::get('/products/{id}/edit',[ProductsController::class, 'edit'])->name('admin.products.edit');

Route::put('/products/{id}',[ProductsController::class, 'update'])->name('admin.products.update');
