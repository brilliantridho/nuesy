<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\FoodController;
use App\Http\Controllers\NutrientController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/foods', [FoodController::class, 'index'])->name('foods.index');
Route::get('/foods/create', [FoodController::class, 'create'])->name('foods.create');
Route::post('/foods', [FoodController::class, 'store'])->name('foods.store');
Route::get('/foods/filter', [FoodController::class, 'filterByNutrient'])->name('foods.filter');
Route::get('/foods/{id}', [FoodController::class, 'show'])->name('foods.show');

Route::get('/nutrients', [NutrientController::class, 'index'])->name('nutrients.index');
Route::get('/nutrients/{id}', [NutrientController::class, 'show'])->name('nutrients.show');
