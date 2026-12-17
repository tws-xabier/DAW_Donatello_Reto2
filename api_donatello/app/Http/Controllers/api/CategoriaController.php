<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Categoria;
use Illuminate\Http\Client\ResponseSequence;

class CategoriaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categoria = Categoria::all();
        return response()->json($categoria, 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre' => 'required|string|max:150'
        ]);

        $categoria = Categoria::create($datos);

        return response()->json([
            'mensaje' => 'Categoria registrada correctamente',
            'categoria' => $categoria
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $categoria = Categoria::find($id);
        if($categoria == null) {
            return response()->json([
                'mensaje' => 'Categoria no encontrada'
            ], 404);
        }

        return response()->json($categoria, 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $categoria = Categoria::find($id);
        if ($categoria == null) {
            return response()->json([
                'mensaje' => 'Categoria no encontrada'
            ], 404);
        }

        $datos = $request->validate([
            'nombre' => 'required|string|max:150'
        ]);

        $categoria->update($datos);

        return response()->json([
            'mensaje' => 'Categoria modificada correctamente',
            'categoria' => $categoria
        ]);
    }

   
    public function destroy(string $id)
    {
        $categoria = Categoria::find($id);
        if($categoria == null) {
            return response()->json([
                'mensaje' => 'Categoria no encontrada'
            ], 404);
        }

        $categoria->delete();
        return response()->json([
            'mensaje' => 'Categoria eliminada correctamente'
        ], 200);
    }
}
