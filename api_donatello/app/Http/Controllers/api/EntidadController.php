<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Entidad;

class EntidadController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $entidades = Entidad::all();

        return response()->json($entidades, 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $entidad = Entidad::create([
            'nombre' => $request->input('nombre'),
            'cif' => $request->input('cif'),
            'tipo' => $request->input('tipo'),
            'direccion' => $request->input('direccion'),
            'telefono' => $request->input('telefono'),
            'persona_contacto' => $request->input('persona_contacto'),
            'familias_atendidas' => $request->input('familias_atendidas')
        ]);

        return response()->json([
            'mensaje' => 'Entidad creada correctamente',
            'entidad' => $entidad
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $entidad = Entidad::find($id);

        if ($entidad == null) {
            return response()->json([
                'mensaje' => 'Entidad no encontrada'
            ], 404);
        }

        return response()->json($entidad, 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $entidad = Entidad::find($id);

        if ($entidad == null) {
            return response()->json([
                'mensaje' => 'Entidad no encontrada'
            ], 404);
        }

        $entidad->update([
            'nombre' => $request->input('nombre'),
            'cif' => $request->input('cif'),
            'tipo' => $request->input('tipo'),
            'direccion' => $request->input('direccion'),
            'telefono' => $request->input('telefono'),
            'persona_contacto' => $request->input('persona_contacto'),
            'familias_atendidas' => $request->input('familias_atendidas')
        ]);

        return response()->json([
            'mensaje' => 'Entidad actualizada correctamente',
            'entidad' => $entidad
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $entidad = Entidad::find($id);

        if ($entidad == null) {
            return response()->json([
                'mensaje' => 'Entidad no encontrada'
            ], 404);
        }

        $entidad->delete();

        return response()->json([
            'mensaje' => 'Entidad eliminada correctamente'
        ], 200);
    }
}
