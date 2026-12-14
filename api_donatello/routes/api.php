<?php

use App\Http\Controllers\Api\CampaniaController;
use App\Http\Controllers\Api\DonacionController;
use App\Http\Controllers\Api\DonanteController;
use App\Http\Controllers\Api\LineaDonacionController;
use App\Http\Controllers\Api\PuntoRecogidaController;
use Illuminate\Support\Facades\Route;

Route::apiResource('campanias', CampaniaController::class)->parameters(['campanias' => 'id']);
Route::apiResource('donantes', DonanteController::class)->parameters(['donantes' => 'id']);
Route::apiResource('puntos-recogida', PuntoRecogidaController::class)->parameters(['puntos-recogida' => 'id']);
Route::apiResource('donaciones', DonacionController::class)->parameters(['donaciones' => 'id']);
Route::apiResource('lineas-donacion', LineaDonacionController::class)->parameters(['lineas-donacion' => 'id']);