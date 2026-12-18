<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LineaLote;
use SebastianBergmann\Diff\Line;

class LineaLoteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $lineaLote = LineaLote::all();
        return response()->json($lineaLote, 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $datos = $request->validate([
            'cantidad' => 'required|numeric|min:0',
            'lote_id' => 'required|integer|exists:lote,id',
            'producto_id' => 'required|integer|exists:producto,id'
        ]);

        $lineaLote = LineaLote::create($datos);

        return response()->json([
            'mensaje' => 'Cantidad registrada correctamente',
            'LineaLote' => $lineaLote
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $lineaLote = LineaLote::find($id);
        if($lineaLote == null) {
            return response()->json([
                'mensaje' => 'Linea lote no econtrada'
            ], 404);
        }

        return response()->json($lineaLote, 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $lineaLote = LineaLote::find($id);
        if($lineaLote == null) {
            return response()->json([
                'mensaje' => 'Linea de lote no encontrada'
            ], 404);
        }

        $datos = $request->validate([
            'cantidad' => 'required|numeric|min:0',
            'lote_id' => 'required|integer|exists:lote,id',
            'producto_id' => 'required|integer|exists:producto,id'
        ]);

        $lineaLote->update($datos);

        return response()->json([
            'mensaje' => 'Cantidad modificada correctamente',
            'lineaLote' => $lineaLote
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $lineaLote = LineaLote::find($id);
        if($lineaLote == null) {
            return response()->json([
                'mensaje' => 'Linea de lote no encontrada'
            ], 404);
        }

        $lineaLote->delete();
        return response()->json([
            'mensaje' => 'Linea de lote eliminada correctamente'
        ], 200);
    }
}
