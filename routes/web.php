<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\InvoiceController;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/', [CategoryController::class, 'create'])->name('categories.create');
Route::post('/store', [CategoryController::class, 'store'])->name('categories.store');
Route::get('/index', [CategoryController::class, 'index'])->name('categories.index');
Route::get('/edit/{id}', [CategoryController::class, 'edit'])->name('categories.edit');
Route::put('/update/{id}', [CategoryController::class, 'update'])->name('categories.update');
Route::delete('/destroy/{id}', [CategoryController::class, 'destroy'])->name('categories.destroy');


Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
Route::post('/products/store', [ProductController::class, 'store'])->name('products.store');
Route::get('/products/index', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/edit/{id}', [ProductController::class, 'edit'])->name('products.edit');
Route::put('/products/update/{id}', [ProductController::class, 'update'])->name('products.update');
Route::delete('/products/destroy/{id}', [ProductController::class, 'destroy'])->name('products.destroy');

Route::get('/invoices/create', [InvoiceController::class, 'create'])->name('invoices.create');
Route::post('/invoices/store', [InvoiceController::class, 'store'])->name('invoices.store');
Route::get('/invoices/index', [InvoiceController::class, 'index'])->name('invoices.index');
Route::get('/invoices/show/{id}', [InvoiceController::class, 'show'])->name('invoices.show');
Route::get('/invoices/edit/{id}', [InvoiceController::class, 'edit'])->name('invoices.edit');
Route::put('/invoices/update/{id}', [InvoiceController::class, 'update'])->name('invoices.update');
Route::delete('/invoices/destroy/{id}', [InvoiceController::class, 'destroy'])->name('invoices.destroy');
Route::get('/invoices/{invoice}/pdf', [InvoiceController::class, 'pdf'])->name('invoices.pdf');

