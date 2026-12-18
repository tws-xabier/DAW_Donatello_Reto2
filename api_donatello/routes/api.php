<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\api\UsuarioController;
use App\Http\Controllers\api\TurnoController;
use App\Http\Controllers\api\InscripcionController;
use App\Http\Controllers\api\EntidadController;
use App\Http\Controllers\api\CampaniaController;
use App\Http\Controllers\api\DonacionController;
use App\Http\Controllers\api\DonanteController;
use App\Http\Controllers\api\LineaDonacionController;
use App\Http\Controllers\api\PuntoRecogidaController;
use App\Http\Controllers\api\CategoriaController;
use App\Http\Controllers\api\LineaLoteController;
use App\Http\Controllers\api\LoteController;
use App\Http\Controllers\api\ProductoController;

Route::apiResource('categorias', CategoriaController::class)->parameters(['categorias' => 'id']);

Route::apiResource('LineaLote', LineaLoteController::class)->parameters(['LineaLote' => 'id']);

Route::apiResource('productos', ProductoController::class)->parameters(['productos' => 'id']);

Route::apiResource('lotes', LoteController::class)->parameters(['lotes' => 'id']);

Route::apiResource('usuarios', UsuarioController::class)->parameters(['usuarios' => 'id']);

Route::apiResource('entidades', EntidadController::class)->parameters(['entidades' => 'id']);

Route::apiResource('turnos', TurnoController::class)->parameters(['turnos' => 'id']);

Route::apiResource('inscripciones', InscripcionController::class)->parameters(['inscripciones' => 'id']);

Route::apiResource('campanias', CampaniaController::class)->parameters(['campanias' => 'id']);

Route::apiResource('donantes', DonanteController::class)->parameters(['donantes' => 'id']);

Route::apiResource('PuntoRecogida', PuntoRecogidaController::class)->parameters(['PuntoRecogida' => 'id']);

Route::apiResource('donaciones', DonacionController::class)->parameters(['donaciones' => 'id']);

Route::apiResource('LineaDonacion', LineaDonacionController::class)->parameters(['LineaDonacion' => 'id']);
