<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Turno;

class TurnoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $turnos = Turno::all();

        return response()->json($turnos, 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $datos = $request->validate([
            'punto_recogida_id' => 'required|exists:PuntoRecogida,id',
            'fecha' => 'required|date',
            'hora_inicio' => 'required|date_format:H:i',
            'hora_fin' => 'required|date_format:H:i|after:hora_inicio',
            'tarea' => 'required|in:reparto,recogida,almacen',
            'plazas' => 'required|integer|min:1'
        ]);

        $turno = Turno::create($datos);

        return response()->json([
            'mensaje' => 'Turno creado correctamente',
            'turno' => $turno
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $turno = Turno::find($id);

        if ($turno == null) {
            return response()->json([
                'mensaje' => 'Turno no encontrado'
            ], 404);
        }

        return response()->json($turno, 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $turno = Turno::find($id);

        if ($turno == null) {
            return response()->json([
                'mensaje' => 'Turno no encontrado'
            ], 404);
        }

        $datos = $request->validate([
            'punto_recogida_id' => 'sometimes|required|exists:PuntoRecogida,id',
            'fecha' => 'sometimes|required|date',
            'hora_inicio' => 'sometimes|required|date_format:H:i',
            'hora_fin' => 'sometimes|required|date_format:H:i|after:hora_inicio',
            'tarea' => 'required|in:reparto,recogida,almacen',
            'plazas' => 'sometimes|required|integer|min:1'
        ]);

        $turno->update($datos);

        return response()->json([
            'mensaje' => 'Turno actualizado correctamente',
            'turno' => $turno
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $turno = Turno::find($id);

        if ($turno == null) {
            return response()->json([
                'mensaje' => 'Turno no encontrado'
            ], 404);
        }

        $turno->delete();

        return response()->json([
            'mensaje' => 'Turno eliminado correctamente'
        ], 200);
    }
}
