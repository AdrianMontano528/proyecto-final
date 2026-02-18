<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WSProductoController;

Route::get('/productos', [WSProductoController::class, 'index']);
Route::get('/productos/{id}', [WSProductoController::class, 'show']);
Route::post('/productos', [WSProductoController::class, 'store']);
Route::put('/productos/{id}', [WSProductoController::class, 'update']);
Route::delete('/productos/{id}', [WSProductoController::class, 'destroy']);
