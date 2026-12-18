<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Inscripcion;

class InscripcionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $inscripciones = Inscripcion::all();

        return response()->json($inscripciones, 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $datos = $request->validate([
            'turno_id' => 'required|exists:Turno,id',
            'usuario_id' => 'required|exists:Usuario,id',
            'estado' => 'required|in:inscrito,ausente,asistio',
        ]);

        $inscripcion = Inscripcion::create($datos);

        return response()->json([
            'mensaje' => 'Inscripción creada correctamente',
            'inscripcion' => $inscripcion
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $inscripcion = Inscripcion::find($id);

        if ($inscripcion == null) {
            return response()->json([
                'mensaje' => 'Inscripción no encontrada'
            ], 404);
        }

        return response()->json($inscripcion, 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $inscripcion = Inscripcion::find($id);

        if ($inscripcion == null) {
            return response()->json([
                'mensaje' => 'Inscripción no encontrada'
            ], 404);
        }

        $datos = $request->validate([
            'turno_id' => 'sometimes|required|exists:Turno,id',
            'usuario_id' => 'sometimes|required|exists:Usuario,id',
            'estado' => 'sometimes|required|in:inscrito,ausente,asistio'
        ]);

        $inscripcion->update($datos);

        return response()->json([
            'mensaje' => 'Inscripción actualizada correctamente',
            'inscripcion' => $inscripcion
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $inscripcion = Inscripcion::find($id);

        if ($inscripcion == null) {
            return response()->json([
                'mensaje' => 'Inscripción no encontrada'
            ], 404);
        }

        $inscripcion->delete();

        return response()->json([
            'mensaje' => 'Inscripción eliminada correctamente'
        ], 200);
    }
}
