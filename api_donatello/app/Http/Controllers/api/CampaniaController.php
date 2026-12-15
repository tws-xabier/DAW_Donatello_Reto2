<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Campania;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class CampaniaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $campanias = Campania::all();

        return response()->json($campanias, 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre' => 'required|string|max:150',
            'descripcion' => 'required|string',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
            'objetivo_kg' => 'required|numeric|min:0',
            'imagen' => 'nullable|string|max:255',
            'publicada' => 'boolean'
        ]);

        $campania = Campania::create($datos);

        return response()->json([
            'mensaje' => 'Campaña registrada correctamente',
            'campania' => $campania
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
          $campania = Campania::with('puntosRecogida')->find($id);

        if ($campania == null) {
            return response()->json([
                'mensaje' => 'Campaña no encontrada'
            ], 404);
        }

        return response()->json($campania, 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $campania = Campania::find($id);

        if ($campania == null) {
            return response()->json([
                'mensaje' => 'Campaña no encontrada'
            ], 404);
        }

        $datos = $request->validate([
            'nombre' => 'required|string|max:150',
            'descripcion' => 'required|string',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
            'objetivo_kg' => 'required|numeric|min:0',
            'imagen' => 'nullable|string|max:255',
            'publicada' => 'boolean'
        ]);

        $campania->update($datos);

        return response()->json([
            'mensaje' => 'Campaña modificada correctamente',
            'campania' => $campania
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
          $campania = Campania::find($id);

        if ($campania == null) {
            return response()->json([
                'mensaje' => 'Campaña no encontrada'
            ], 404);
        }

        try {
            $campania->delete();
        } catch (QueryException $e) {
            return response()->json([
                'mensaje' => 'No se puede eliminar la campaña porque tiene datos asociados'
            ], 409);
        }

        return response()->json([
            'mensaje' => 'Campaña eliminada correctamente'
        ], 200);
    }
}
