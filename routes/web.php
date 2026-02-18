<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\InicioController;
use App\Http\Controllers\UserController;

Route::get('/', [InicioController::class, 'index']);

Route::get('/login', [UsuarioController::class, 'login'])->name('login');
Route::post('/login', [UsuarioController::class, 'verificarLogin'])->name('login.verificar');
Route::get('/logout', [UsuarioController::class, 'logout'])->name('logout');

Route::get('/verificar', [UsuarioController::class, 'verificador'])->middleware('verify');
Route::get('/dashboard', [UsuarioController::class, 'dashboard'])->middleware('verify')->name('dashboard');

Route::get('/users', [UserController::class, 'index'])->middleware('verify')->name('users.index');
Route::get('/users/create', [UserController::class, 'create'])->middleware('verify')->name('users.create');
Route::post('/users', [UserController::class, 'store'])->middleware('verify')->name('users.store');
Route::get('/users/{user}', [UserController::class, 'show'])->middleware('verify')->name('users.show');
Route::get('/users/{user}/edit', [UserController::class, 'edit'])->middleware('verify')->name('users.edit');
Route::put('/users/{user}', [UserController::class, 'update'])->middleware('verify')->name('users.update');
Route::delete('/users/{user}', [UserController::class, 'destroy'])->middleware('verify')->name('users.destroy');
