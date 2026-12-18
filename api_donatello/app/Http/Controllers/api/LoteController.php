<?php

namespace App\Http\Controllers\api;

use App\Enums\EstadoLote;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Lote;
use Illuminate\Validation\Rule;

class LoteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $lote = Lote::all();
        return response()->json($lote, 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $datos = $request->validate([
            'entidad_id' => 'required|integer|exists:entidad,id',
            'usuario_id' => 'required|integer|exists:usuario,id',
            'fecha_entrega' => 'required|date',
            'estado' => ['required', Rule::enum(EstadoLote::class)],
        ]);

        $lote = Lote::create($datos);

        return response()->json([
            'mensaje' => 'Lote registrado correctamente',
            'lote' => $lote
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $lote = Lote::find($id);
        if($lote == null ) {
            return response()->json([
                'mensaje' => 'Lote no encontrado'
            ], 404);
        }

        return response()->json($lote, 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $lote = Lote::find($id);
        if($lote == null ){
            return response()->json([
                'mensaje' => 'Lote no encontrado'
            ],404);
        }

        $datos = $request->validate([
            'entidad_id' => 'required|integer|exists:entidad,id',
            'usuario_id' => 'required|integer|exists:usuario,id',
            'fecha_entrega' => 'required|date',
            'estado' => ['required', Rule::enum(EstadoLote::class)],
        ]);

        $lote->update($datos);
         
        return response()->json([
            'mensaje' => 'Lote modificado correctamente',
            'lote' => $lote
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $lote = Lote::find($id);
        if($lote == null) {
            return response()->json([
                'mensaje' => 'Lote no encontrado'
            ], 404);
        }

        $lote->delete();
        return response()->json([
            'mensaje' => 'Lote eliminado correctamente'
        ], 200);
    }
}
