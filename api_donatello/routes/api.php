<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\api\CategoriaController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


//rutas de CATEGORIA
Route::get('/categorias', [CategoriaController::class, 'index']);
Route::get('/categoria/{id}', [CategoriaController::class, 'show']);