<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Dashboard\ProductController;
use App\Http\Controllers\Dashboard\ProfileController;
use App\Http\Controllers\Dashboard\CategoriesController;




Route::resource('categories',CategoriesController::class)->middleware('auth');
Route::resource('products',ProductController::class)->middleware('auth');

Route::get('profile/edit',[ProfileController::class, 'edit'])->middleware('auth')->name('profile.edit');
Route::patch('profile/update',[ProfileController::class, 'update'])->middleware('auth')->name('profile.upate');

