<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Entidad;
use Illuminate\Validation\Rule;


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
        $datos = $request->validate([
            'nombre' => 'required|string|max:150',
            'cif' => 'required|string|max:20|unique:Entidad,cif',
            'tipo' => 'required|in:parroquia,asociacion,servicios_sociales,otra',
            'direccion' => 'required|string|max:255',
            'telefono' => 'nullable|string|max:20',
            'persona_contacto' => 'required|string|max:150',
            'familias_atendidas' => 'required|integer|min:0'
        ]);

        $entidad = Entidad::create($datos);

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

        $datos = $request->validate([
            'nombre' => 'sometimes|required|string|max:150',
            'cif' => [
                'sometimes',
                'required',
                'string',
                'max:20',
                Rule::unique('Entidad', 'cif')->ignore($entidad->id)
            ],
            'tipo' => 'sometimes|required|in:parroquia,asociacion,servicios_sociales,otra',
            'direccion' => 'sometimes|required|string|max:255',
            'telefono' => 'sometimes|nullable|string|max:20',
            'persona_contacto' => 'sometimes|required|string|max:150',
            'familias_atendidas' => 'sometimes|required|integer|min:0'
        ]);

        $entidad->update($datos);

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
