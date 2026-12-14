<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Donante;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class DonanteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $donantes = Donante::all();

        return response()->json($donantes, 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $datos = $request->validate([
            'donante' => 'required|string|max:150',
            'tipo' => 'required|in:particular,comercio,empresa,institucion',
            'email' => 'nullable|email:255',
            'telefono' => 'nullable|string|max:20',
        ]);

        $donante = Donante::create($datos);

        return response()->json([
            'mensaje' => 'Donante registrada correctamente',
            'donante' => $donante
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $donante = Donante::find($id);

        if ($donante == null) {
            return response()->json([
                'mensaje' => 'Donante no encontrado'
            ], 404);
        }

        return response()->json($donante, 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $donante = Donante::find($id);

        if ($donante == null) {
            return response()->json([
                'mensaje' => 'Donante no encontrado'
            ], 404);
        }

        $datos = $request->validate([
            'nombre' => 'required|string:max:150',
            'tipo' => 'required|in:particular,comercio,empresa,institucion',
            'email' => 'nullable|email|max:255',
            'telefono' => 'nullable|string|max:20'
        ]);

        $donante->update($datos);

        return response()->json([
            'mensaje' => 'Donante modificado correctamente',
            'donante' => $donante
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $donante = Donante::find($id);

        if ($donante == null) {
            return response()->json([
                'mensaje' => 'Donante no encontrado'
            ], 404);
        }

        try {
            $donante->delete();
        } catch (QueryException $e) {
            return response()->json([
                'mensaje' => 'No se puede eliminar el donante porque tiene donaciones asociadas'
            ], 409);
        }

        return response()->json([
            'mensaje' => 'Donante eliminado correctamente'
        ], 200);
    }
}
