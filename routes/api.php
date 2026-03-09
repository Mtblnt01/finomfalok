<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DishController;

Route::get('api/dishes', [DishController::class, 'index']);
Route::get('api/dishes/search/{query}', [DishController::class, 'show']);
Route::post('api/dishes', [DishController::class, 'store']);
Route::put('api/dishes/{id}', [DishController::class, 'update']);
Route::delete('api/dishes/{id}', [DishController::class, 'destroy']);
