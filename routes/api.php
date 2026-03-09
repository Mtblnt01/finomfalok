<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DishController;

Route::get('/dishes', [DishController::class, 'index']);
Route::get('/dishes/search/{query}', [DishController::class, 'search']);
Route::post('/dishes', [DishController::class, 'store']);
Route::put('/dishes/{id}', [DishController::class, 'update']);
Route::delete('/dishes/{id}', [DishController::class, 'destroy']);
