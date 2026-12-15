<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LineaDonacion;
use Illuminate\Http\Request;

class LineaDonacionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $consulta = LineaDonacion::with('producto:id,nombre,unidad');

        if ($request->filled('donacion_id')) {
            $consulta->where('donacion_id', $request->donacion_id);
        }

        return response()->json($consulta->get(), 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $datos = $request->validate([
            'donacion_id' => 'required|exists:Donacion,id',
            'producto_id' => 'required|exists:Producto,id',
            'cantidad' => 'required|numeric|gt:0',
            'fecha_caducidad' => 'nullable|date|after_or_equal:today'
        ]);

        $linea = LineaDonacion::create($datos);

        return response()->json([
            'mensaje' => 'Línea de donación registrada correctamente',
            'linea' => $linea
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $linea = LineaDonacion::with('producto:id,nombre,unidad')->find($id);

        if ($linea == null) {
            return response()->json([
                'mensaje' => 'Línea de donación no encontrada'
            ], 404);
        }

        return response()->json($linea, 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $linea = LineaDonacion::find($id);

        if ($linea == null) {
            return response()->json([
                'mensaje' => 'Línea de donación no encontrada'
            ], 404);
        }

        $datos = $request->validate([
            'donacion_id' => 'required|exists:Donacion,id',
            'producto_id' => 'required|exists:Producto,id',
            'cantidad' => 'required|numeric|gt:0',
            'fecha_caducidad' => 'nullable|date|after_or_equal:today'
        ]);

        $linea->update($datos);

        return response()->json([
            'mensaje' => 'Línea de donación modificada correctamente',
            'linea' => $linea
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $linea = LineaDonacion::find($id);

        if ($linea == null) {
            return response()->json([
                'mensaje' => 'Línea de donación no encontrada'
            ], 404);
        }

        $linea->delete();

        return response()->json([
            'mensaje' => 'Línea de donación eliminada correctamente'
        ], 200);
    }
}
