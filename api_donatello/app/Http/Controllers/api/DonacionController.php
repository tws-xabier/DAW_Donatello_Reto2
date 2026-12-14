<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Campania;
use App\Models\Donacion;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class DonacionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $donaciones = Donacion::with(['donante:id,nombre', 'campania:id,nombre'])
            ->orderByDesc('fecha')
            ->get();

        return response()->json($donaciones, 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $datos = $request->validate([
            'donante_id' => 'required|exists:Donante,id',
            'campania_id' => 'nullable|exists:Campania,id',
            'punto_recogida_id' => 'nullable|exists:Punto_recogida,id',
            'usuario_id' => 'required|exists:Usuario,id',
            'fecha' => 'required|date'
        ]);

        $donacion = Donacion::create($datos);

        return response()->json([
            'mensaje' => 'Donación registrada correctamente',
            'donacion' => $donacion
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $donacion = Donacion::witch([
            'donante',
            'campania:id,nombre',
            'puntoRecogida:id,nombre',
            'usuario:id,nombre,apellidos',
            'linea.producto:id,nombre,unidad'
        ])->find($id);

        if($donacion == null){
            return response()->json([
                'mensaje' => 'Donación no encontrada'
            ], 404);
        }
        return response()->json($donacion, 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $donacion = Donacion::find($id);

        if ($donacion == null) {
            return response()->json([
                'mensaje' => 'Donación no encontrada'
            ], 404);
        }

        $datos = $request -> validate([
            'donante_id' => 'required|exists:Donante,id',
            'campania_id' => 'nullable|exists:Campania,id',
            'punto_recogida_id' => 'nullable|exists:Punto_recogida,id',
            'usuario_id' => 'required|exists:Usuario,id',
            'fecha' => 'required|date'
        ]);

        $donacion -> update($datos);

        return response()->json([
            'mensaje' => 'Donación modificada correctamente',
            'donación' => $donacion
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $donacion = Donacion::find($id);

        if ($donacion == null) {
            return response()->json([
                'mensaje' => 'Donación no encontrada'
            ], 404);
        }

        try {
            $donacion->delete();
        } catch (QueryException $e) {
            return response()->json([
                'mensaje' => 'No se puede eliminar la donación porque tiene datos asociados'
            ], 409);
        }

        return response()->json([
            'mensaje' => 'Donación eliminada correctamente'
        ], 200);
    }
}
