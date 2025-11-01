<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MagazijnController;
use App\Http\Controllers\LeveringController;
use App\Http\Controllers\AllergenenController;
use App\Http\Controllers\ProductController;

Route::get('/', [MagazijnController::class, 'index'])->name('magazijn.index');
Route::get('/leveringen/{product}', [LeveringController::class, 'show'])->name('leveringen.show');
Route::get('/allergenen/{product}', [AllergenenController::class, 'show'])->name('allergenen.show');

Route::resource('products', ProductController::class);