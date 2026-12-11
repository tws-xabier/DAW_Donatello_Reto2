<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\api\UsuarioController;
use App\Http\Controllers\api\TurnoController;
use App\Http\Controllers\api\InscripcionController;
use App\Http\Controllers\api\EntidadController;

Route::get('/usuarios', [UsuarioController::class, 'index']);
Route::get('/usuarios/{id}', [UsuarioController::class, 'show']);
Route::post('/usuarios', [UsuarioController::class, 'store']);
Route::put('/usuarios/{id}', [UsuarioController::class, 'update']);
Route::delete('/usuarios/{id}', [UsuarioController::class, 'destroy']);

Route::get('/entidades', [EntidadController::class, 'index']);
Route::get('/entidades/{id}', [EntidadController::class, 'show']);
Route::post('/entidades', [EntidadController::class, 'store']);
Route::put('/entidades/{id}', [EntidadController::class, 'update']);
Route::delete('/entidades/{id}', [EntidadController::class, 'destroy']);

Route::get('/turnos', [TurnoController::class, 'index']);
Route::get('/turnos/{id}', [TurnoController::class, 'show']);
Route::post('/turnos', [TurnoController::class, 'store']);
Route::put('/turnos/{id}', [TurnoController::class, 'update']);
Route::delete('/turnos/{id}', [TurnoController::class, 'destroy']);

Route::get('/inscripciones', [InscripcionController::class, 'index']);
Route::get('/inscripciones/{id}', [InscripcionController::class, 'show']);
Route::post('/inscripciones', [InscripcionController::class, 'store']);
Route::put('/inscripciones/{id}', [InscripcionController::class, 'update']);
Route::delete('/inscripciones/{id}', [InscripcionController::class, 'destroy']);
