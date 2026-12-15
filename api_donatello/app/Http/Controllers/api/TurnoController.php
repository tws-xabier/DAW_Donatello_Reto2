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
        $turno = Turno::create([
            'punto_recogida_id' => $request->input('punto_recogida_id'),
            'fecha' => $request->input('fecha'),
            'hora_inicio' => $request->input('hora_inicio'),
            'hora_fin' => $request->input('hora_fin'),
            'tarea' => $request->input('tarea'),
            'plazas' => $request->input('plazas')
        ]);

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

        $turno->update([
            'punto_recogida_id' => $request->input('punto_recogida_id'),
            'fecha' => $request->input('fecha'),
            'hora_inicio' => $request->input('hora_inicio'),
            'hora_fin' => $request->input('hora_fin'),
            'tarea' => $request->input('tarea'),
            'plazas' => $request->input('plazas')
        ]);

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
