<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerController;

Route::get('/', function() {
    return view('customer.index');
});

Route::get('/customer', [CustomerController::class, 'index'])->name('customer.index');
Route::get('/customer/create', [CustomerController::class, 'create'])->name('customer.create');
Route::post('/customer/create', [CustomerController::class, 'store'])->name('customer.store');
Route::get('/customer/{customer}/edit', [CustomerController::class, 'edit'])->name('customer.edit');

Route::put('/customer/{customer}/update', [CustomerController::class, 'update'])->name('customer.update');
Route::delete('/customer/{customer}/delete', [CustomerController::class, 'delete'])->name('customer.delete');


