<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CategoriaController;
use App\Http\Controllers\Api\ProductoController;

// Rutas de Categoría
Route::get('/todas-categorias', [CategoriaController::class, 'index']);
Route::post('/guardar-categoria', [CategoriaController::class, 'store']);
Route::get('/categoria/{id}', [CategoriaController::class, 'show']);
Route::put('/categoria/{id}', [CategoriaController::class, 'update']);
Route::delete('/categoria/{categoria}', [CategoriaController::class, 'destroy']);

// Rutas de Producto
Route::get('/consultar-todos-productos', [ProductoController::class, 'index']);
Route::post('/guardar-productos', [ProductoController::class, 'store']);
Route::get('/consultar-un-productos/{producto}', [ProductoController::class, 'show']);
Route::put('/actualizar-productos/{producto}', [ProductoController::class, 'update']);
Route::delete('/eliminar-productos/{producto}', [ProductoController::class, 'destroy']);