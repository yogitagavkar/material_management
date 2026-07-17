<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\ManageMaterialController;


Route::get('/', function () {
    return redirect()->route('categories.index');
});

Route::resource('categories', CategoryController::class);

Route::resource('materials', MaterialController::class);

Route::get(
    '/materials-by-category/{id}',
    [MaterialController::class,'getByCategory']
)->name('materials.by.category');

Route::get(
    'transactions/create',
    [TransactionController::class, 'create']
)->name('transactions.create');

Route::post(
    'transactions',
    [TransactionController::class, 'store']
)->name('transactions.store');

Route::get('/manage-materials', [ManageMaterialController::class, 'index'])
    ->name('manage-materials.index');