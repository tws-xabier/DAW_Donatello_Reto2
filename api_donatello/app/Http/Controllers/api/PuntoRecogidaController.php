<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PuntoRecogida;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class PuntoRecogidaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $puntos = PuntoRecogida::with('campania:id,nombre')->get();

        return response()->json($puntos, 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $datos = $request->validate([
            'campania_id' => 'nullable|exists:Campania,id',
            'nombre' => 'required|string|max:150',
            'direccion' => 'required|string|max:255',
            'latitud' => 'required|numeric|between:-90,90',
            'longitud' => 'required|numeric|between:-180,180',
            'horario' => 'required|string|max:255'
        ]);

        $punto = PuntoRecogida::create($datos);

        return response()->json([
            'mensaje' => 'Punto de recogida registrado correctamente',
            'punto' => $punto
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $punto = PuntoRecogida::with('campania:id,nombre')->find($id);

        if ($punto == null) {
            return response()->json([
                'mensaje' => 'Punto de recogida no encontrado'
            ], 404);
        }

        return response()->json($punto, 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $punto = PuntoRecogida::find($id);

        if ($punto == null) {
            return response()->json([
                'mensaje' => 'Punto de recogida no encontrado'
            ], 404);
        }

        $datos = $request->validate([
            'campania_id' => 'nullable|exists:Campania,id',
            'nombre' => 'required|string|max:150',
            'direccion' => 'required|string|max:255',
            'latitud' => 'required|numeric|between:-90,90',
            'longitud' => 'required|numeric|between:-180,180',
            'horario' => 'required|string|max:255'
        ]);

        $punto->update($datos);

        return response()->json([
            'mensaje' => 'Punto de recogida modificado correctamente',
            'punto' => $punto
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $punto = PuntoRecogida::find($id);

        if ($punto == null) {
            return response()->json([
                'mensaje' => 'Punto de recogida no encontrado'
            ], 404);
        }

        try {
            $punto->delete();
        } catch (QueryException $e) {
            return response()->json([
                'mensaje' => 'No se puede eliminar el punto de recogida porque tiene datos asociados'
            ], 409);
        }

        return response()->json([
            'mensaje' => 'Punto de recogida eliminado correctamente'
        ], 200);
    }
}
